@extends('layouts.app')

@section('title', 'Capacity')
@section('description', 'Consulting funds ventures. Ventures create opportunity. Opportunity trains the next founder. See how the loop works.')
@section('body_class', 'page-capacity')

@section('content')

    <section class="cap-hero" aria-labelledby="cap-title">
        <div class="wrap">
            <div>
                <p class="eyebrow section-eyebrow">Built to create capacity</p>
                <h1 id="cap-title" class="display">We don&rsquo;t just consult. <span class="accent">We build people.</span></h1>
                <p class="lede">Consulting and company-building aren&rsquo;t separate at Smith Collaborative. They feed each other. We built it this way on purpose: every part of what we do is meant to create more capacity, for our clients and for our team.</p>
            </div>
            <svg class="loop-diagram" viewBox="0 0 400 400" role="img" aria-labelledby="loop-svg-title">
                <title id="loop-svg-title">The capacity loop: consulting leads to ventures, ventures lead to opportunity, and opportunity leads back to consulting.</title>
                <defs>
                    <marker id="arrow" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse"><path d="M0 0 L10 5 L0 10 z" fill="#E4384B"/></marker>
                </defs>
                <circle class="ring" cx="200" cy="200" r="168" fill="none" stroke="#C4C1BC" stroke-width="1.5" stroke-dasharray="2 10"/>
                <g fill="none" stroke="#E4384B" stroke-width="3" stroke-linecap="round" marker-end="url(#arrow)">
                    <path d="M252.4 70.2 A140 140 0 0 1 338.6 219.5"/>
                    <path d="M286.2 310.3 A140 140 0 0 1 113.8 310.3"/>
                    <path d="M61.4 219.5 A140 140 0 0 1 147.6 70.2"/>
                </g>
                <g font-family="'Open Sans', sans-serif" text-anchor="middle">
                    <g transform="translate(200 60)"><circle r="50" fill="#FFFFFF" stroke="#1A1A1A" stroke-width="2"/><text y="-8" font-size="11" font-weight="800" fill="#B8232F" letter-spacing="1.5">01</text><text y="12" font-size="14" font-weight="700" fill="#1A1A1A">Consulting</text></g>
                    <g transform="translate(321.2 270)"><circle r="50" fill="#FFFFFF" stroke="#1A1A1A" stroke-width="2"/><text y="-8" font-size="11" font-weight="800" fill="#B8232F" letter-spacing="1.5">02</text><text y="12" font-size="14" font-weight="700" fill="#1A1A1A">Ventures</text></g>
                    <g transform="translate(78.8 270)"><circle r="50" fill="#FFFFFF" stroke="#1A1A1A" stroke-width="2"/><text y="-8" font-size="11" font-weight="800" fill="#B8232F" letter-spacing="1.5">03</text><text y="12" font-size="13" font-weight="700" fill="#1A1A1A">Opportunity</text></g>
                    <text x="200" y="196" font-size="12" font-weight="700" fill="#5B5854" letter-spacing="2">BUILDING</text>
                    <text x="200" y="222" font-size="24" font-weight="800" fill="#E4384B">Capacity</text>
                </g>
            </svg>
        </div>
    </section>

    <section class="stage" id="consulting" aria-labelledby="consulting-title">
        <div class="wrap stage-grid">
            <div class="stage-side">
                <p class="stage-num" aria-hidden="true">01</p>
                <h2 id="consulting-title" class="h3">Consulting</h2>
            </div>
            <div class="stage-body">
                <p class="stage-statement">Consulting <span class="accent">funds ventures.</span></p>
                    <p>We build custom procedures and apps for small businesses and startups, and we price that work so budget isn&rsquo;t the barrier: sliding-scale rates, project-based pricing, and community-funded options. Our specialty is workforce development and relocation firms, though we work across industries.</p>
                    <p>The income from that work is what lets us invest in new companies. And a consulting engagement can do more than pay the bills: it might reveal a gap in the market worth building a company around.</p>
                <ul class="stage-points">
                    <li><span><strong>For clients:</strong> custom apps and systems that bigger companies take for granted.</span></li>
                    <li><span><strong>For the company:</strong> fee income that funds the next venture.</span></li>
                    <li><span><strong>For the market:</strong> a front-row view of the problems worth solving.</span></li>
                </ul>
                <a class="text-link" href="{{ route('pricing') }}">Explore our pricing approach &rarr;</a>
            </div>
        </div>
    </section>

    <section class="stage" id="ventures" aria-labelledby="ventures-title">
        <div class="wrap stage-grid">
            <div class="stage-side">
                <p class="stage-num" aria-hidden="true">02</p>
                <h2 id="ventures-title" class="h3">Ventures</h2>
            </div>
            <div class="stage-body">
                <p class="stage-statement">Ventures <span class="accent">create opportunity.</span></p>
                    <p>Smith Collaborative holds a majority stake in a growing family of companies: Ras&rsquo;tani Creatives, Montego Analytics, and Joyce Realty, alongside the SMITH Foundation. Each keeps its own brand and identity, but shares the same mission: build real capacity for people who&rsquo;ve been priced out.</p>
                    <p>Our companies feed each other, too. A company we hold might become the case study that brings in the next consulting client, and every venture opens new projects for our team and our interns to learn from.</p>
                <ul class="stage-points">
                    <li><span><strong>Ras&rsquo;tani Creatives:</strong> brand and creative development.</span></li>
                    <li><span><strong>Montego Analytics:</strong> data strategy, dashboards, and custom apps.</span></li>
                    <li><span><strong>Joyce Realty:</strong> real estate flips, affordable housing, and construction-based training programs.</span></li>
                    <li><span><strong>SMITH Foundation:</strong> a nonprofit focused on STEAM education.</span></li>
                </ul>
                <a class="text-link" href="{{ route('about') }}#companies">Meet our companies &rarr;</a>
            </div>
        </div>
    </section>

    <section class="stage" id="opportunity" aria-labelledby="opportunity-title">
        <div class="wrap stage-grid">
            <div class="stage-side">
                <p class="stage-num" aria-hidden="true">03</p>
                <h2 id="opportunity-title" class="h3">Opportunity</h2>
            </div>
            <div class="stage-body">
                <p class="stage-statement">Opportunity <span class="accent">trains the next founder.</span></p>
                    <p>We hire interns because we believe real-world experience is the fastest way to grow a founder. Our interns work alongside our team on live projects, not busywork, across consulting and the companies we hold.</p>
                    <p>We actively encourage the ones with big ideas to go build their own companies. Some of the ventures we hold today started with exactly that kind of ambition.</p>
                <ul class="stage-points">
                    <li><span><strong>Live projects:</strong> real client work and real ventures, not busywork.</span></li>
                    <li><span><strong>Open to many paths:</strong> students, recent graduates, and career changers.</span></li>
                    <li><span><strong>Room to build:</strong> support for interns who want to start something of their own.</span></li>
                </ul>
                <a class="text-link" href="{{ route('internship') }}">Learn about our internship program &rarr;</a>
            </div>
        </div>
    </section>

    <section class="section loop-close" aria-labelledby="close-title">
        <div class="wrap">
            <p class="eyebrow section-eyebrow">The loop</p>
            <h2 id="close-title" class="h2">Then it starts again.</h2>
            <p>Consulting funds ventures. Ventures create opportunity. Opportunity trains the next founder, and some of those founders go on to build companies of their own. That&rsquo;s the loop we&rsquo;re building.</p>
            <div class="cta-row">
                <a class="btn btn-primary btn-lg" href="{{ route('contact') }}">Start the Conversation</a>
                <a class="btn-ghost-light" href="{{ route('internship') }}">Become an Intern</a>
            </div>
        </div>
    </section>
@endsection
