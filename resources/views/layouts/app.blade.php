<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Lets CSS collapse the mobile nav before app.js loads, so it doesn't flash open. --}}
    <script>document.documentElement.classList.add('js');</script>
    @hasSection('title')
        <title>@yield('title') | {{ config('site.name') }}</title>
    @else
        <title>{{ config('site.name') }} | Consulting and company-building for founders</title>
    @endif
    <meta name="description" content="@yield('description')">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/png" href="{{ asset('img/smith_collaborative_llc_logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@600;700;800&family=Elms+Sans:wght@100..900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="@yield('body_class')">
    <a class="skip-link" href="#top">Skip to content</a>

    @include('partials.header')

    <main id="top">
@yield('content')
    </main>

    @include('partials.footer')
    @if (auth()->check() && in_array(strtolower(auth()->user()->email), config('admin.allowed_emails', []), true))
        <a class="staff-return" href="{{ route('admin.inbox') }}" aria-label="Back to staff inbox"><span aria-hidden="true">&larr;</span> <span><span class="staff-return-prefix">Back to </span>staff inbox</span></a>
    @endif
    @include('partials.back-to-top')
</body>
</html>
