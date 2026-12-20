<?php

namespace App\Services\Microsoft;

use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Staff sign-in with Microsoft Entra ID (OpenID Connect, authorization code flow with PKCE).
 * Only accounts in our own tenant are accepted.
 */
class MicrosoftLogin
{
    public function isConfigured(): bool
    {
        return filled(config('services.microsoft.tenant_id'))
            && filled(config('services.microsoft.client_id'))
            && filled(config('services.microsoft.client_secret'));
    }

    /** @return array{url: string, state: string, verifier: string, nonce: string} */
    public function start(): array
    {
        $state = Str::random(40);
        $nonce = Str::random(64);
        $verifier = Str::random(64);
        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');

        $url = $this->authority().'/authorize?'.http_build_query([
            'client_id' => config('services.microsoft.client_id'),
            'response_type' => 'code',
            'redirect_uri' => config('services.microsoft.redirect'),
            'response_mode' => 'query',
            'scope' => 'openid profile email User.Read',
            'state' => $state,
            'nonce' => $nonce,
            'code_challenge' => $challenge,
            'code_challenge_method' => 'S256',
            'prompt' => 'select_account',
        ]);

        return ['url' => $url, 'state' => $state, 'verifier' => $verifier, 'nonce' => $nonce];
    }

    /**
     * Swap the code for tokens and return who signed in.
     *
     * @return array{oid: string, email: string, name: string}
     */
    public function finish(string $code, string $verifier, string $nonce): array
    {
        $tokens = Http::asForm()->post($this->authority().'/token', [
            'client_id' => config('services.microsoft.client_id'),
            'client_secret' => config('services.microsoft.client_secret'),
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => config('services.microsoft.redirect'),
            'code_verifier' => $verifier,
            'scope' => 'openid profile email User.Read',
        ])->throw()->json();

        $claims = $this->validateIdToken($tokens['id_token'] ?? '', $nonce);

        $me = Http::withToken($tokens['access_token'])
            ->get('https://graph.microsoft.com/v1.0/me', ['$select' => 'id,displayName,mail,userPrincipalName'])
            ->throw()->json();

        if (! is_string($claims['oid'] ?? null) || $claims['oid'] !== ($me['id'] ?? null)) {
            throw new RuntimeException('The returned Microsoft profile did not match the sign-in identity.');
        }

        return [
            'oid' => $claims['oid'],
            'email' => strtolower(($me['mail'] ?? null) ?: ($me['userPrincipalName'] ?? '')),
            'name' => $me['displayName'] ?: ($claims['name'] ?? ''),
        ];
    }

    private function authority(): string
    {
        return 'https://login.microsoftonline.com/'.config('services.microsoft.tenant_id').'/oauth2/v2.0';
    }

    /** Verify the signed ID token against the configured tenant and this sign-in attempt. */
    private function validateIdToken(string $jwt, string $nonce): array
    {
        $tenant = config('services.microsoft.tenant_id');
        $issuer = 'https://login.microsoftonline.com/'.$tenant.'/v2.0';
        $jwks = Http::timeout(10)->get('https://login.microsoftonline.com/'.$tenant.'/discovery/v2.0/keys')
            ->throw()->json();

        $keys = array_values(array_filter($jwks['keys'] ?? [], function ($key) use ($issuer, $tenant) {
            $keyIssuer = $key['issuer'] ?? $issuer;

            return ($key['kty'] ?? null) === 'RSA'
                && ($key['use'] ?? 'sig') === 'sig'
                && ($key['alg'] ?? 'RS256') === 'RS256'
                && str_replace('{tenantid}', $tenant, $keyIssuer) === $issuer;
        }));

        // The maintained JWT library verifies the RSA signature and token times.
        $claims = (array) JWT::decode($jwt, JWK::parseKeySet(['keys' => $keys], 'RS256'));

        if (($claims['iss'] ?? null) !== $issuer
            || ($claims['aud'] ?? null) !== config('services.microsoft.client_id')
            || ($claims['tid'] ?? null) !== $tenant
            || ! is_numeric($claims['iat'] ?? null) || ! is_numeric($claims['exp'] ?? null)
            || $nonce === '' || ! hash_equals($nonce, (string) ($claims['nonce'] ?? ''))) {
            throw new RuntimeException('Microsoft returned a token that did not match this sign-in.');
        }

        return $claims;
    }
}
