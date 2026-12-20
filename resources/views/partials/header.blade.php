<header class="site-header">
    <div class="wrap">
        <a href="{{ route('home') }}" aria-label="{{ config('site.name') }} home">
            <img src="{{ asset('img/smith_collaborative_llc_logo.png') }}" alt="">
            <span class="site-name">{{ config('site.name') }}</span>
        </a>
        <nav class="site-nav" aria-label="Main">
            <a href="{{ route('home') }}#what-we-do">What we do</a>
            <a href="{{ route('home') }}#companies">Our companies</a>
            <a href="{{ route('capacity') }}" @if (request()->routeIs('capacity')) class="nav-current" aria-current="page" @endif>Capacity</a>
            <a href="{{ route('contact') }}" @if (request()->routeIs('contact')) class="nav-current" aria-current="page" @endif>Contact</a>
        </nav>
    </div>
</header>
