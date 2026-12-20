<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin.partials.head')
</head>
<body>
@php
    $needsReply = \App\Models\Conversation::accessibleTo(auth()->user())->needsReply()->count();
    $staff = auth()->user();
@endphp
<div class="ad-shell">
    <aside class="ad-side">
        <a class="ad-brand" href="{{ route('admin.inbox') }}"><span class="ad-mark" aria-hidden="true">S</span> Staff inbox</a>
        <nav aria-label="Staff">
            <a class="ad-nav-link" href="{{ route('admin.inbox') }}" @if (request()->routeIs('admin.inbox', 'admin.conversations.*')) aria-current="page" @endif>
                Inbox
                @if ($needsReply > 0)
                    <span class="ad-badge" aria-label="{{ $needsReply }} need a reply">{{ $needsReply }}</span>
                @endif
            </a>
            <a class="ad-nav-link" href="{{ route('admin.people') }}" @if (request()->routeIs('admin.people*')) aria-current="page" @endif>People</a>
            <a class="ad-nav-link" href="{{ route('admin.templates') }}" @if (request()->routeIs('admin.templates')) aria-current="page" @endif>Reply templates</a>
            @if ($staff->isAdministrator())
                <a class="ad-nav-link" href="{{ route('admin.programs') }}" @if (request()->routeIs('admin.programs*')) aria-current="page" @endif>Programs &amp; projects</a>
                <a class="ad-nav-link" href="{{ route('admin.audit') }}" @if (request()->routeIs('admin.audit')) aria-current="page" @endif>Audit log</a>
            @endif
            <a class="ad-nav-link" href="{{ route('home') }}">View the website</a>
        </nav>
        <div class="ad-user">
            <span class="ad-avatar" aria-hidden="true">{{ $staff->initials() }}</span>
            <span>{{ $staff->name }}<br><small>{{ $staff->email }}</small></span>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="ad-signout">Sign out</button>
        </form>
    </aside>
    <main class="ad-main" id="main">
        @if (session('status'))
            <p class="ad-flash ok" role="status">{{ session('status') }}</p>
        @endif
        @if (session('error'))
            <p class="ad-flash err" role="alert">{{ session('error') }}</p>
        @endif
        @if ($errors->any())
            <div class="ad-flash err" role="alert">{{ $errors->first() }}</div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
