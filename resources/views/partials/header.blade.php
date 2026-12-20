<header class="site-header">
    <div class="wrap">
        <a class="site-brand" href="{{ route('home') }}" aria-label="{{ config('site.name') }} home">
            <img src="{{ asset('img/smith_collaborative_llc_logo.png') }}" alt="">
            <span class="site-name">{{ config('site.name') }}</span>
        </a>

        {{-- Shown below 900px only. app.js wires it up; without JS the nav stays visible. --}}
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
            <span class="nav-toggle-icon" aria-hidden="true"><span></span></span>
            <span class="nav-toggle-label">Menu</span>
        </button>

        <nav class="site-nav" id="site-nav" aria-label="Main">
            <a href="{{ route('home') }}#what-we-do">What we do</a>
            <a href="{{ route('home') }}#companies">Our companies</a>
            <a href="{{ route('capacity') }}" @if (request()->routeIs('capacity')) class="nav-current" aria-current="page" @endif>Capacity</a>
            <a href="{{ route('contact') }}" @if (request()->routeIs('contact')) class="nav-current" aria-current="page" @endif>Contact</a>
        </nav>
    </div>
</header>
