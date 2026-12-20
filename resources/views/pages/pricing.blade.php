@extends('layouts.app')

@section('title', 'Pricing approach')
@section('description', 'Sliding-scale rates, project-based pricing, and community-funded pricing. Whatever your budget, we\'ll meet you there.')
@section('body_class', 'page-pricing')

@section('content')

    <section class="pricing-hero" aria-labelledby="pricing-title">
        <div class="wrap">
            <div>
                <p class="eyebrow section-eyebrow">Our pricing approach</p>
                <h1 id="pricing-title" class="display">Pricing that meets you <span class="accent">where you are.</span></h1>
            </div>
            <div>
                <p class="lede">Most consulting firms price out the people who need them most. We don&rsquo;t.</p>
                <p>We work with everyone from zero-budget startups to larger organizations. Instead of one rate card, we give you three ways to pay, and help you pick the one that fits.</p>
            </div>
        </div>
    </section>

    <section class="section paths" aria-labelledby="paths-title">
        <div class="wrap">
            <div class="paths-head">
                <p class="eyebrow section-eyebrow">Three ways to pay</p>
                <h2 id="paths-title" class="h2">Choose the path that fits your budget.</h2>
            </div>
            <div class="path-grid">
                <article class="path">
                    <p class="path-num" aria-hidden="true">01</p>
                    <h3 class="h4">Sliding-scale rates</h3>
                    <p>Our hourly rate flexes with your organization&rsquo;s size and budget, so early-stage founders aren&rsquo;t paying what a large company pays.</p>
                    <dl>
                        <div><dt class="label-caps">Billed</dt><dd>Hourly</dd></div>
                        <div><dt class="label-caps">Rate set by</dt><dd>Your stage and what you can afford</dd></div>
                        <div><dt class="label-caps">Best for</dt><dd>Ongoing or open-ended work</dd></div>
                    </dl>
                </article>
                <article class="path">
                    <p class="path-num" aria-hidden="true">02</p>
                    <h3 class="h4">Project-based pricing</h3>
                    <p>One price for a defined scope, agreed before work begins, so you know the full cost up front.</p>
                    <dl>
                        <div><dt class="label-caps">Billed</dt><dd>By project</dd></div>
                        <div><dt class="label-caps">Pricing</dt><dd>Quoted once we scope the work</dd></div>
                        <div><dt class="label-caps">Best for</dt><dd>A custom app, procedure, or system with a clear finish line</dd></div>
                    </dl>
                </article>
                <article class="path">
                    <p class="path-num" aria-hidden="true">03</p>
                    <h3 class="h4">Community-funded pricing</h3>
                    <p>Clients with larger budgets pay a little more, and that difference helps cover the cost for founders with less. Our whole client community keeps the door open.</p>
                    <dl>
                        <div><dt class="label-caps">Funded by</dt><dd>Clients with larger budgets</dd></div>
                        <div><dt class="label-caps">How</dt><dd>Larger engagements help underwrite smaller ones</dd></div>
                        <div><dt class="label-caps">Best for</dt><dd>Founders with little or no budget</dd></div>
                    </dl>
                </article>
            </div>
        </div>
    </section>

    <section class="section steps-band" aria-labelledby="steps-title">
        <div class="wrap">
            <p class="eyebrow section-eyebrow">How it works</p>
            <h2 id="steps-title" class="h2">From first conversation to a price you can plan around.</h2>
            <ol class="steps">
                <li><h3 class="h4">Tell us where you&rsquo;re starting</h3><p>Share your stage, your budget, and what you want to build. Zero is a valid budget.</p></li>
                <li><h3 class="h4">We recommend a path</h3><p>We match your goals to sliding-scale, project-based, or community-funded pricing, or any mix of them.</p></li>
                <li><h3 class="h4">We agree before we build</h3><p>You see the scope and the cost before any work starts. No surprises on the invoice.</p></li>
            </ol>
        </div>
    </section>

    <section class="section" aria-labelledby="faq-title">
        <div class="wrap faq-wrap">
            <div>
                <p class="eyebrow section-eyebrow">Questions</p>
                <h2 id="faq-title" class="h2">Pricing questions, answered.</h2>
            </div>
            <div class="faq">
                <details>
                    <summary>Do you really work with zero-budget startups?</summary>
                    <p>Yes. Our clients range from founders with no budget yet to larger organizations. Crowdfunding and sliding-scale rates exist so that budget isn&rsquo;t the reason a good idea waits.</p>
                </details>
                <details>
                    <summary>Do you bill hourly or by project?</summary>
                    <p>Both. Sliding-scale work is billed hourly. Project-based work has one agreed price for a defined scope.</p>
                </details>
                <details>
                    <summary>How is my sliding-scale rate set?</summary>
                    <p>It starts with your business stage: just an idea, an early-stage startup, an established business, or a nonprofit. You can also tell us what you can afford, and we&rsquo;ll settle the rate together in our first conversation.</p>
                </details>
                <details>
                    <summary>How does community-funded pricing work?</summary>
                    <p>Clients with bigger budgets pay a bit more than our standard rate. That difference goes toward work for founders with smaller budgets, so the people we serve help make room for the people coming after them.</p>
                </details>
                <details>
                    <summary>Can I combine pricing options?</summary>
                    <p>Yes, any mix. A project price can be partly covered by community funding, and ongoing work can stay on a sliding scale alongside it.</p>
                </details>
            </div>
        </div>
    </section>

    <section class="section pricing-cta" aria-labelledby="cta-title">
        <div class="wrap">
            <p class="eyebrow section-eyebrow">Let&rsquo;s talk</p>
            <h2 id="cta-title" class="h2">Whatever your budget, we&rsquo;ll meet you there.</h2>
            <p>Tell us where you&rsquo;re starting and we&rsquo;ll recommend the pricing path that fits.</p>
            <a class="btn btn-primary btn-lg" href="{{ route('contact') }}">Start the Conversation</a>
        </div>
    </section>
@endsection
