@extends('layouts.app')

@section('description', 'Smith Collaborative is a consulting and holding company that builds apps, systems, and ventures for startups and small businesses, with pricing that meets you where you are.')
@section('body_class', 'page-home')

@section('content')

    {{-- Hero --}}
    <section class="hero" aria-labelledby="hero-title">
        <div class="wrap hero-grid">
            <div>
                <p class="eyebrow">Smith Collaborative LLC</p>
                <h1 id="hero-title" class="display">We build the businesses that get told <span class="accent">&ldquo;not yet.&rdquo;</span></h1>
                <p class="lede">Smith Collaborative is a consulting and holding company that meets startups where they are, from zero-budget founders to established companies, and builds the apps, systems, and ventures that usually sit behind a paywall.</p>
                <div class="cta-row">
                    <a class="btn btn-primary btn-lg" href="{{ route('contact') }}">Get Started</a>
                    <a class="btn btn-secondary btn-lg" href="{{ route('work') }}">See Our Work</a>
                </div>
            </div>
            <div class="hero-collage" aria-hidden="true">
                <span class="tag">Design mockups &middot; sample data</span>
                <img class="desk" src="{{ asset('img/mock-diamond-district.png') }}" alt="" width="1200" height="620">
                <img class="phone" src="{{ asset('img/mock-delivery-app.png') }}" alt="" width="440" height="860">
            </div>
        </div>
    </section>

    {{-- What we do --}}
    <section id="what-we-do" class="section" aria-labelledby="what-title">
        <div class="wrap split">
            <div>
                <p class="eyebrow section-eyebrow">What we do</p>
                <h2 id="what-title" class="h2">Most consulting firms price out the people who need them most. We don&rsquo;t.</h2>
            </div>
            <div>
                <p class="what-lead">We build custom procedures and apps for small businesses and startups, with pricing that flexes to fit you.</p>
                <p class="what-body">Our specialty is workforce development and relocation firms, though we work across industries. You choose how to pay, or mix them:</p>
                <ul class="paths-mini">
                    <li><span class="n">01</span><span><b>Sliding-scale rates</b><span class="d">Hourly rates set by your stage and what you can afford.</span></span></li>
                    <li><span class="n">02</span><span><b>Project-based pricing</b><span class="d">One agreed price for a defined scope.</span></span></li>
                    <li><span class="n">03</span><span><b>Community-funded pricing</b><span class="d">Larger clients help cover the cost for founders with less.</span></span></li>
                </ul>
                <a class="text-link" href="{{ route('pricing') }}">Explore our pricing approach &rarr;</a>
            </div>
        </div>
    </section>

    {{-- Featured work --}}
    <section id="proof" class="section" style="padding-top: 0" aria-labelledby="proof-title">
        <div class="wrap">
            <div class="section-head">
                <div>
                    <p class="eyebrow section-eyebrow">Our work</p>
                    <h2 id="proof-title" class="h2">Software that gets used.</h2>
                </div>
                <a class="text-link" href="{{ route('work') }}">See all our work &rarr;</a>
            </div>
            <div class="feat-grid">
                <article class="feat">
                    <div class="feat-visual v-red desk"><img src="{{ asset('img/mock-work-wednesday.png') }}" alt="Mockup of the Work Wednesday job fair manager with employers and an automatically built flyer." width="1200" height="620" loading="lazy"></div>
                    <h3 class="h4"><a href="{{ route('work') }}">Work Wednesday</a></h3>
                    <p>A job fair manager that builds the flyer, the event page, and the invitation by itself.</p>
                </article>
                <article class="feat">
                    <div class="feat-visual v-dark phone"><img src="{{ asset('img/mock-check-app.png') }}" alt="Mockup of the check app flagging a customer with returned checks." width="440" height="860" loading="lazy"></div>
                    <h3 class="h4"><a href="{{ route('work') }}">Check App</a></h3>
                    <p>A check-cashing store&rsquo;s record of bad checks, one search away.</p>
                </article>
                <article class="feat">
                    <div class="feat-visual v-blush desk"><img src="{{ asset('img/mock-relocation-tracker.png') }}" alt="Mockup of the relocation tracker showing households by stage from interview to moved." width="1200" height="620" loading="lazy"></div>
                    <h3 class="h4"><a href="{{ route('work') }}">Relocation Tracker</a></h3>
                    <p>Relocation activity tracked from the first interview to the move.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- Our companies --}}
    <section id="companies" class="section companies-v2" aria-labelledby="companies-title">
        <div class="wrap co-grid">
            <div class="co-intro">
                <p class="eyebrow section-eyebrow">Our companies</p>
                <h2 id="companies-title" class="h2">A family of purpose-built ventures.</h2>
                <p>Each company keeps its own brand and identity, but shares one mission: build real capacity for people who&rsquo;ve been priced out.</p>
                <a class="text-link" href="{{ route('about') }}#companies">Meet the family of companies &rarr;</a>
            </div>
            <ul class="co-list">
                <li class="co-row">
                    <span class="co-logo"><img src="{{ asset('img/rastani-creatives-logo.png') }}" alt="" width="480" height="469" loading="lazy"></span>
                    <span class="co-text">
                        <a class="co-link" href="https://rastanicreatives.com" target="_blank" rel="noopener"><span class="co-name">Ras&rsquo;tani Creatives</span><span class="visually-hidden"> (opens in a new tab)</span></a>
                        <span class="co-desc">Brand and creative development.</span>
                    </span>
                    <span class="co-url" aria-hidden="true">rastanicreatives.com <span class="co-arrow">&#8599;</span></span>
                </li>
                <li class="co-row">
                    <span class="co-logo"><img src="{{ asset('img/montego-analytics-logo.png') }}" alt="" width="480" height="342" loading="lazy"></span>
                    <span class="co-text">
                        <a class="co-link" href="https://montegoanalytics.com" target="_blank" rel="noopener"><span class="co-name">Montego Analytics</span><span class="visually-hidden"> (opens in a new tab)</span></a>
                        <span class="co-desc">Data strategy, dashboards, and custom apps.</span>
                    </span>
                    <span class="co-url" aria-hidden="true">montegoanalytics.com <span class="co-arrow">&#8599;</span></span>
                </li>
                <li class="co-row">
                    <span class="co-logo"><img src="{{ asset('img/joyce-realty-lion.png') }}" alt="" width="435" height="480" loading="lazy"></span>
                    <span class="co-text">
                        <a class="co-link" href="https://joycerealtyllc.com" target="_blank" rel="noopener"><span class="co-name">Joyce Realty</span><span class="visually-hidden"> (opens in a new tab)</span></a>
                        <span class="co-desc">Real estate flips, affordable housing, and construction-based training programs.</span>
                    </span>
                    <span class="co-url" aria-hidden="true">joycerealtyllc.com <span class="co-arrow">&#8599;</span></span>
                </li>
                <li class="co-row">
                    <span class="co-logo"><img src="{{ asset('img/smith-foundation-logo.png') }}" alt="" width="188" height="240" loading="lazy"></span>
                    <span class="co-text">
                        <a class="co-link" href="https://smithempowers.com" target="_blank" rel="noopener"><span class="co-name">SMITH Foundation</span><span class="visually-hidden"> (opens in a new tab)</span></a>
                        <span class="co-desc">A nonprofit focused on STEAM: science, technology, engineering, arts, and math.</span>
                    </span>
                    <span class="co-url" aria-hidden="true">smithempowers.com <span class="co-arrow">&#8599;</span></span>
                </li>
            </ul>
        </div>
    </section>

    {{-- Capacity --}}
    <section id="capacity" class="section capacity-v2" aria-labelledby="capacity-title">
        <div class="wrap cap-grid">
            <div>
                <p class="eyebrow section-eyebrow">Built to create capacity</p>
                <h2 id="capacity-title" class="h2">We don&rsquo;t just consult. We build people.</h2>
                <p>Consulting funds ventures. Ventures create opportunity. Opportunity trains the next founder. That&rsquo;s the loop we&rsquo;re building.</p>
                <p>Our internship program gives real-world experience to the next generation of founders, many of whom go on to start their own businesses.</p>
                <div class="cta-row">
                    <a class="btn btn-primary btn-lg" href="{{ route('internship') }}">Learn About Our Internship Program</a>
                    <a class="light-link" href="{{ route('capacity') }}">How the loop works &rarr;</a>
                </div>
            </div>
            <svg class="loop-svg" viewBox="0 0 400 400" role="img" aria-labelledby="home-loop-title">
                <title id="home-loop-title">The capacity loop: consulting leads to ventures, ventures lead to opportunity, and opportunity leads back to consulting.</title>
                <defs><marker id="home-arrow" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse"><path d="M0 0 L10 5 L0 10 z" fill="#E4384B"/></marker></defs>
                <circle class="ring" cx="200" cy="200" r="168" fill="none" stroke="rgba(255,255,255,.3)" stroke-width="1.5" stroke-dasharray="2 10"/>
                <g fill="none" stroke="#E4384B" stroke-width="3" stroke-linecap="round" marker-end="url(#home-arrow)">
                    <path d="M252.4 70.2 A140 140 0 0 1 338.6 219.5"/><path d="M286.2 310.3 A140 140 0 0 1 113.8 310.3"/><path d="M61.4 219.5 A140 140 0 0 1 147.6 70.2"/>
                </g>
                <g font-family="'Open Sans', sans-serif" text-anchor="middle">
                    <g transform="translate(200 60)"><circle r="50" fill="#1A1A1A" stroke="#FFFFFF" stroke-width="2"/><text y="-8" font-size="11" font-weight="800" fill="#F6D9DC" letter-spacing="1.5">01</text><text y="12" font-size="14" font-weight="700" fill="#FFFFFF">Consulting</text></g>
                    <g transform="translate(321.2 270)"><circle r="50" fill="#1A1A1A" stroke="#FFFFFF" stroke-width="2"/><text y="-8" font-size="11" font-weight="800" fill="#F6D9DC" letter-spacing="1.5">02</text><text y="12" font-size="14" font-weight="700" fill="#FFFFFF">Ventures</text></g>
                    <g transform="translate(78.8 270)"><circle r="50" fill="#1A1A1A" stroke="#FFFFFF" stroke-width="2"/><text y="-8" font-size="11" font-weight="800" fill="#F6D9DC" letter-spacing="1.5">03</text><text y="12" font-size="13" font-weight="700" fill="#FFFFFF">Opportunity</text></g>
                    <text x="200" y="196" font-size="12" font-weight="700" fill="rgba(255,255,255,.65)" letter-spacing="2">BUILDING</text>
                    <text x="200" y="222" font-size="24" font-weight="800" fill="#E4384B">Capacity</text>
                </g>
            </svg>
        </div>
    </section>

    {{-- Closing CTA --}}
    <section id="contact" class="section closing-v2" aria-labelledby="closing-title">
        <div class="wrap">
            <p class="eyebrow section-eyebrow">Let&rsquo;s talk</p>
            <h2 id="closing-title" class="display">Whatever your budget, we&rsquo;ll meet you there.</h2>
            <p>Tell us where you&rsquo;re starting, and we&rsquo;ll build a path forward.</p>
            <a class="btn btn-primary btn-lg" href="{{ route('contact') }}">Start the Conversation</a>
            <p class="alt">Prefer to talk? Call <a href="tel:+18044139193">804-413-9193</a></p>
        </div>
    </section>
@endsection
