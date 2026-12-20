<?php

namespace App\Services\Microsoft;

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

    /** @return array{url: string, state: string, verifier: string} */
    public function start(): array
    {
        $state = Str::random(40);
        $verifier = Str::random(64);
        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');

        $url = $this->authority().'/authorize?'.http_build_query([
            'client_id' => config('services.microsoft.client_id'),
            'response_type' => 'code',
            'redirect_uri' => config('services.microsoft.redirect'),
            'response_mode' => 'query',
            'scope' => 'openid profile email User.Read',
            'state' => $state,
            'code_challenge' => $challenge,
            'code_challenge_method' => 'S256',
            'prompt' => 'select_account',
        ]);

        return ['url' => $url, 'state' => $state, 'verifier' => $verifier];
    }

    /**
     * Swap the code for tokens and return who signed in.
     *
     * @return array{oid: string, email: string, name: string}
     */
    public function finish(string $code, string $verifier): array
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

        // The ID token comes straight from Microsoft's token endpoint over TLS, so its claims can be read directly.
        $claims = $this->decodeIdToken($tokens['id_token'] ?? '');

        if (($claims['tid'] ?? null) !== config('services.microsoft.tenant_id')) {
            throw new RuntimeException('That account is not in The Smith Collaborative\'s Microsoft tenant.');
        }

        $me = Http::withToken($tokens['access_token'])
            ->get('https://graph.microsoft.com/v1.0/me', ['$select' => 'id,displayName,mail,userPrincipalName'])
            ->throw()->json();

        return [
            'oid' => $claims['oid'] ?? $me['id'],
            'email' => strtolower($me['mail'] ?: $me['userPrincipalName']),
            'name' => $me['displayName'] ?: ($claims['name'] ?? ''),
        ];
    }

    private function authority(): string
    {
        return 'https://login.microsoftonline.com/'.config('services.microsoft.tenant_id').'/oauth2/v2.0';
    }

    /** @return array<string, mixed> */
    private function decodeIdToken(string $jwt): array
    {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) {
            throw new RuntimeException('Microsoft did not return a valid sign-in token.');
        }

        return json_decode(base64_decode(strtr($parts[1], '-_', '+/')), true) ?: [];
    }
}
