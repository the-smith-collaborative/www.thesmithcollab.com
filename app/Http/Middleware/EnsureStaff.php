<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Checks the signed-in account is still on the allowlist on every request,
 * so removing someone from ADMIN_ALLOWED_EMAILS takes effect right away.
 */
class EnsureStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! in_array(strtolower($user->email), config('admin.allowed_emails'), true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->with('error', 'That account is not approved for the staff area.');
        }

        return $next($request);
    }
}
