<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Microsoft\MicrosoftLogin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    public function __construct(private MicrosoftLogin $microsoft) {}

    public function show(): View
    {
        return view('admin.login', [
            'configured' => $this->microsoft->isConfigured(),
            'devLogin' => $this->devLoginAllowed(),
        ]);
    }

    public function redirect(Request $request): RedirectResponse
    {
        if (! $this->microsoft->isConfigured()) {
            return back()->with('error', 'Microsoft sign-in is not set up yet. Add the MICROSOFT_ settings to .env.');
        }

        $start = $this->microsoft->start();
        $request->session()->put('admin.oauth', ['state' => $start['state'], 'verifier' => $start['verifier'], 'nonce' => $start['nonce']]);

        return redirect()->away($start['url']);
    }

    public function callback(Request $request): RedirectResponse
    {
        $saved = $request->session()->pull('admin.oauth');

        if ($request->filled('error')) {
            return redirect()->route('admin.login')->with('error', 'Sign-in was cancelled or refused by Microsoft.');
        }

        if (! $saved || ! hash_equals($saved['state'], (string) $request->query('state')) || ! $request->filled('code') || empty($saved['nonce'])) {
            return redirect()->route('admin.login')->with('error', 'That sign-in link expired. Please try again.');
        }

        try {
            $account = $this->microsoft->finish($request->query('code'), $saved['verifier'], $saved['nonce']);
        } catch (Throwable $e) {
            Log::warning('Microsoft staff sign-in validation failed', ['error_type' => get_class($e)]);

            return redirect()->route('admin.login')->with('error', 'We could not finish signing you in with Microsoft. Please try again.');
        }

        return $this->signIn($request, $account['email'], $account['name'], $account['oid']);
    }

    /** Local testing only: sign in as an approved account without Microsoft. */
    public function devLogin(Request $request): RedirectResponse
    {
        abort_unless($this->devLoginAllowed(), 404);

        $email = strtolower((string) $request->input('email'));

        return $this->signIn($request, $email, ucwords(str_replace(['.', '_'], ' ', strtok($email, '@'))), null);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'You are signed out.');
    }

    private function signIn(Request $request, string $email, string $name, ?string $oid): RedirectResponse
    {
        if (! in_array($email, config('admin.allowed_emails'), true)) {
            return redirect()->route('admin.login')->with('error', 'That account is not approved for the staff area.');
        }

        $user = User::firstOrNew(['email' => $email]);
        if ($oid && $user->microsoft_oid && $user->microsoft_oid !== $oid) {
            return redirect()->route('admin.login')->with('error', 'This Microsoft identity does not match the approved staff account.');
        }
        $user->name = $name ?: $user->name ?: $email;
        $user->microsoft_oid = $oid ?? $user->microsoft_oid;
        $user->save();

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.inbox'));
    }

    private function devLoginAllowed(): bool
    {
        return app()->environment('local') && config('admin.dev_login');
    }
}
