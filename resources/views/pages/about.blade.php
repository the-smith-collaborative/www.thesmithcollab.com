@extends('layouts.app')

@section('title', 'About us')
@section('description', 'Smith Collaborative is a consulting and holding company built on one belief: good ideas shouldn\'t need a big budget to get off the ground.')
@section('body_class', 'page-about')

@section('content')

    <section class="about-hero" aria-labelledby="about-title">
        <div class="wrap">
            <div>
                <p class="eyebrow section-eyebrow">About us</p>
                <h1 id="about-title" class="display">Good ideas shouldn&rsquo;t need <span class="accent">a big budget.</span></h1>
            </div>
            <div>
                <p class="lede">Smith Collaborative LLC is a consulting and holding company built on one belief: good ideas shouldn&rsquo;t need a big budget to get off the ground.</p>
                <p>We work with founders who&rsquo;ve been told &ldquo;come back when you have more funding,&rdquo; and we build them a path forward anyway. Through creative pricing, community-funded options, and hands-on consulting, we help small businesses and startups build the custom apps and systems that bigger companies take for granted.</p>
                <p>We also hold a majority stake in a growing family of companies across creative services, analytics, and real estate, each one built to solve a real problem for the people we serve.</p>
            </div>
        </div>
    </section>

    <section class="section loop-band" aria-labelledby="how-title">
        <div class="wrap">
            <div class="loop-intro">
                <div>
                    <p class="eyebrow section-eyebrow">How we work</p>
                    <h2 id="how-title" class="h2">Consulting and company-building feed each other.</h2>
                </div>
                <p>A consulting engagement might reveal a gap in the market worth building a company around. A company we hold might become the case study that brings in the next consulting client. We built it this way on purpose: every part of what we do is meant to create more capacity, for our clients and for our team.</p>
            </div>
            <ol class="loop" aria-label="The capacity loop">
                <li class="loop-step"><p class="label-caps" style="color: var(--color-crimson, #E4384B); margin-bottom: var(--space-2)">01</p><h3 class="h4">Consulting</h3><p>Consulting funds ventures.</p></li>
                <li class="loop-arrow" aria-hidden="true">&rarr;</li>
                <li class="loop-step"><p class="label-caps" style="color: var(--color-crimson, #E4384B); margin-bottom: var(--space-2)">02</p><h3 class="h4">Ventures</h3><p>Ventures create opportunity.</p></li>
                <li class="loop-arrow" aria-hidden="true">&rarr;</li>
                <li class="loop-step"><p class="label-caps" style="color: var(--color-crimson, #E4384B); margin-bottom: var(--space-2)">03</p><h3 class="h4">Opportunity</h3><p>Opportunity trains the next founder.</p></li>
            </ol>
            <p class="loop-close">That&rsquo;s the loop we&rsquo;re building.</p>
        </div>
    </section>

    <section class="section" aria-labelledby="next-title">
        <div class="wrap split">
            <div>
                <p class="eyebrow section-eyebrow">Our commitment</p>
                <h2 id="next-title" class="h2">Growing the next generation of founders.</h2>
            </div>
            <div>
                <p>We hire interns because we believe real-world experience is the fastest way to grow a founder. Our interns work alongside our team on live projects, not busywork, and we actively encourage the ones with big ideas to go build their own companies. Some of the ventures we hold today started with exactly that kind of ambition.</p>
                <a class="text-link" href="{{ route('internship') }}">Learn about our internship program &rarr;</a>
            </div>
        </div>
    </section>

    <section class="section tinted" aria-labelledby="lead-title">
        <div class="wrap">
            <div class="section-head">
                <div>
                    <p class="eyebrow section-eyebrow">Leadership</p>
                    <h2 id="lead-title" class="h2">The people behind the work.</h2>
                </div>
                <a class="text-link" href="{{ route('leadership') }}">Meet our leadership &rarr;</a>
            </div>
            <div class="leader-cards">
                <article class="leader-card">
                    <div class="mini-portrait" aria-hidden="true"><img src="{{ asset('img/leadership/ralston-smith-square.webp') }}" alt="" width="96" height="96" loading="lazy" decoding="async"></div>
                    <div>
                        <h3 class="h4"><a href="{{ route('leadership') }}#ralston">Ralston Smith</a></h3>
                        <p class="label-caps">Founder &amp; Chief Executive Officer</p>
                        <p class="more" aria-hidden="true">Read bio &rarr;</p>
                    </div>
                </article>
                <article class="leader-card">
                    <div class="mini-portrait" aria-hidden="true"><img src="{{ asset('img/leadership/brooke-ford-square.webp') }}" alt="" width="96" height="96" loading="lazy" decoding="async"></div>
                    <div>
                        <h3 class="h4"><a href="{{ route('leadership') }}#brooke">Brooke Ford</a></h3>
                        <p class="label-caps">Chief Operating Officer</p>
                        <p class="more" aria-hidden="true">Read bio &rarr;</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="section" id="companies" aria-labelledby="hold-title">
        <div class="wrap">
            <div class="split" style="margin-bottom: var(--space-8)">
                <div>
                    <p class="eyebrow section-eyebrow">Our companies</p>
                    <h2 id="hold-title" class="h2">The companies we hold.</h2>
                </div>
                <p>Smith Collaborative is majority owner of Ras&rsquo;tani Creatives, Montego Analytics, and Joyce Realty, and works alongside the SMITH Foundation. Each keeps its own brand and identity, but shares the same mission: build real capacity for people who&rsquo;ve been priced out.</p>
            </div>
            <div class="holdings">
                <article class="holding">
                    <div class="holding-logo"><img src="{{ asset('img/rastani-creatives-logo.png') }}" alt="" width="480" height="469" loading="lazy"></div>
                    <h3 class="h4"><a href="https://rastanicreatives.com" target="_blank" rel="noopener">Ras&rsquo;tani Creatives<span class="visually-hidden"> (opens in a new tab)</span></a></h3>
                    <p>Brand and creative development.</p>
                    <p class="url">rastanicreatives.com <span aria-hidden="true">&#8599;</span></p>
                </article>
                <article class="holding">
                    <div class="holding-logo"><img src="{{ asset('img/montego-analytics-logo.png') }}" alt="" width="480" height="342" loading="lazy"></div>
                    <h3 class="h4"><a href="https://montegoanalytics.com" target="_blank" rel="noopener">Montego Analytics<span class="visually-hidden"> (opens in a new tab)</span></a></h3>
                    <p>Data strategy, dashboards, and custom apps.</p>
                    <p class="url">montegoanalytics.com <span aria-hidden="true">&#8599;</span></p>
                </article>
                <article class="holding">
                    <div class="holding-logo"><img src="{{ asset('img/joyce-realty-lion.png') }}" alt="" width="435" height="480" loading="lazy"></div>
                    <h3 class="h4"><a href="https://joycerealtyllc.com" target="_blank" rel="noopener">Joyce Realty<span class="visually-hidden"> (opens in a new tab)</span></a></h3>
                    <p>Real estate flips, affordable housing, and construction-based training programs.</p>
                    <p class="url">joycerealtyllc.com <span aria-hidden="true">&#8599;</span></p>
                </article>
                <article class="holding">
                    <div class="holding-logo"><img src="{{ asset('img/smith-foundation-logo.png') }}" alt="" width="188" height="240" loading="lazy"></div>
                    <h3 class="h4"><a href="https://smithempowers.com" target="_blank" rel="noopener">SMITH Foundation<span class="visually-hidden"> (opens in a new tab)</span></a></h3>
                    <p>A nonprofit focused on STEAM: science, technology, engineering, arts, and math.</p>
                    <p class="url">smithempowers.com <span aria-hidden="true">&#8599;</span></p>
                </article>
            </div>
        </div>
    </section>

    <section class="section about-cta" aria-labelledby="cta-title">
        <div class="wrap">
            <p class="eyebrow section-eyebrow">Let&rsquo;s talk</p>
            <h2 id="cta-title" class="h2">Whatever your budget, we&rsquo;ll meet you there.</h2>
            <p>Tell us where you&rsquo;re starting, and we&rsquo;ll build a path forward.</p>
            <a class="btn btn-primary btn-lg" href="{{ route('contact') }}">Start the Conversation</a>
        </div>
    </section>
@endsection
