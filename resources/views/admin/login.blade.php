<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin.partials.head')
</head>
<body>
<main class="ad-login">
    <div class="ad-login-card">
        <a href="{{ route('home') }}" class="ad-brand" style="padding:0;color:#1A1A1A"><span class="ad-mark" style="color:#fff" aria-hidden="true">S</span> The Smith Collaborative</a>
        <div>
            <h1>Staff sign-in</h1>
            <p style="margin-top:10px">Sign in with your thesmithcollab.com Microsoft account to read and answer messages from the website.</p>
        </div>

        @if (session('status'))
            <p class="ad-flash ok" role="status" style="margin:0">{{ session('status') }}</p>
        @endif
        @if (session('error'))
            <p class="ad-flash err" role="alert" style="margin:0">{{ session('error') }}</p>
        @endif

        @if ($configured)
            <a class="ad-ms" href="{{ route('admin.auth.redirect') }}">
                <svg width="20" height="20" viewBox="0 0 21 21" aria-hidden="true"><rect width="10" height="10" fill="#F25022"/><rect x="11" width="10" height="10" fill="#7FBA00"/><rect y="11" width="10" height="10" fill="#00A4EF"/><rect x="11" y="11" width="10" height="10" fill="#FFB900"/></svg>
                Sign in with Microsoft
            </a>
        @else
            <p class="ad-lock">Microsoft sign-in isn't set up on this server yet. Add the MICROSOFT_ settings to .env (see the README).</p>
        @endif

        <p class="ad-lock"><span aria-hidden="true">&#128274;</span><span>Only approved team members can sign in. Anyone else is turned away, even with a thesmithcollab.com account.</span></p>

        @if ($devLogin)
            <form method="POST" action="{{ route('admin.dev-login') }}" class="ad-dev">
                @csrf
                <strong>Local testing only</strong>
                <label for="dev-email">Sign in as</label>
                <select id="dev-email" name="email" class="ad-select">
                    @foreach (config('admin.allowed_emails') as $email)
                        <option value="{{ $email }}">{{ $email }}</option>
                    @endforeach
                </select>
                <button type="submit" class="ad-btn quiet">Sign in without Microsoft</button>
            </form>
        @endif
    </div>
</main>
</body>
</html>
