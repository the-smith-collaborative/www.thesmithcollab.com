@extends('layouts.app')

@section('title', 'Our work')
@section('description', 'Apps, dashboards, and trackers built by The Smith Collaborative for small businesses, workforce programs, and relocation services.')
@section('body_class', 'page-work')

@section('content')
    <section class="work-hero" aria-labelledby="work-title">
        <div class="wrap">
            <div>
                <p class="eyebrow section-eyebrow">Our work</p>
                <h1 id="work-title" class="display">Software that <span class="accent">gets used.</span></h1>
            </div>
            <p>Apps, dashboards, and trackers we&rsquo;ve built for small businesses, workforce programs, and relocation work. Each one started with a real problem.</p>
        </div>
    </section>
    <section class="section" style="padding-top: var(--space-4)" aria-label="Projects">
        <div class="wrap work-grid">
            <article class="project project--wide">
                <div class="project-inner">
                    <div class="project-visual v-dark project-visual--phone">
                        <img src="{{ asset('img/mock-check-app.png') }}" alt="Mockup of the check app: a customer lookup flagged Do Not Cash with two returned checks, and a list of recent lookups." width="440" height="860" loading="lazy">
                        <span class="shot-note">Design mockup &middot; sample data</span>
                    </div>
                    <div>
                        <ul class="tags" aria-label="Project type"><li>App</li><li>Records</li></ul>
                        <h2 class="h3">Check App</h2>
                        <p class="client">Mini Market</p>
                        <p class="desc">An app for a check-cashing store that keeps a record of people who have written bad checks, so staff can look someone up before cashing a check.</p>
                    </div>
                </div>
            </article>
            <article class="project">
                <div class="project-inner">
                    <div class="project-visual v-blush project-visual--desk">
                        <img src="{{ asset('img/mock-diamond-district.png') }}" alt="Mockup of the Diamond District dashboard: interest list, eligible residents, enrolled and completed counts, a monthly chart, and the newest sign-ups." width="1200" height="620" loading="lazy">
                        <span class="shot-note">Design mockup &middot; sample data</span>
                    </div>
                    <div>
                        <ul class="tags" aria-label="Project type"><li>Dashboard</li><li>Tracker</li></ul>
                        <h2 class="h3">Diamond District Training Dashboard &amp; Tracker</h2>
                        <p class="client">J&amp;G Workforce Development</p>
                        <p class="desc">A program page, interest form, and staff dashboard for the Diamond District Construction Training program, which offers City of Richmond residents access to paid training opportunities. Residents join the interest list online, and staff follow the program from the dashboard.</p>
                    </div>
                </div>
            </article>
            <article class="project">
                <div class="project-inner">
                    <div class="project-visual v-red project-visual--desk">
                        <img src="{{ asset('img/mock-work-wednesday.png') }}" alt="Mockup of the Work Wednesday job fair manager: event details, a list of employers with logos, and an automatically built flyer preview." width="1200" height="620" loading="lazy">
                        <span class="shot-note">Design mockup &middot; sample data</span>
                    </div>
                    <div>
                        <ul class="tags" aria-label="Project type"><li>Event system</li><li>Automation</li></ul>
                        <h2 class="h3">Work Wednesday</h2>
                        <p class="client">J&amp;G Workforce Development</p>
                        <p class="desc">The job fair manager behind J&amp;G&rsquo;s weekly Work Wednesday. Staff add each event&rsquo;s employers, and saving it as active does the rest: the flyer is built with employer logos, an event page goes live on the website, and the invitation emails itself to job seekers. Check-ins at the door feed the same system.</p>
                    </div>
                </div>
            </article>
            <article class="project">
                <div class="project-inner">
                    <div class="project-visual v-red project-visual--phone">
                        <img src="{{ asset('img/mock-delivery-app.png') }}" alt="Mockup of the delivery app: a map with the driver's route, an arrival estimate, the driver's details, and the order." width="440" height="860" loading="lazy">
                        <span class="shot-note">Design mockup &middot; sample data</span>
                    </div>
                    <div>
                        <ul class="tags" aria-label="Project type"><li>App</li><li>Free to use</li></ul>
                        <h2 class="h3">Delivery App</h2>
                        <p class="client">Freeware for new delivery businesses</p>
                        <p class="desc">A free, road-ready delivery app for anyone starting their own delivery service. It gives a new business the core of a gig-style delivery platform, from posting a delivery to tracking it from pickup to drop-off, without paying for software to get started.</p>
                    </div>
                </div>
            </article>
            <article class="project">
                <div class="project-inner">
                    <div class="project-visual v-blush project-visual--desk">
                        <img src="{{ asset('img/mock-relocation-tracker.png') }}" alt="Mockup of the relocation tracker: households by stage from interview to moved, a table of moves with containers and vendors, and a move form checklist." width="1200" height="620" loading="lazy">
                        <span class="shot-note">Design mockup &middot; sample data</span>
                    </div>
                    <div>
                        <ul class="tags" aria-label="Project type"><li>Tracker</li><li>Forms</li></ul>
                        <h2 class="h3">Relocation Tracker</h2>
                        <p class="client">Relocation services</p>
                        <p class="desc">Software and forms that track relocation activity from the first interview to the move.</p>
                    </div>
                </div>
            </article>
        </div>
    </section>
    <section class="section work-cta" aria-labelledby="cta-title">
        <div class="wrap">
            <p class="eyebrow section-eyebrow">Your project next</p>
            <h2 id="cta-title" class="h2">Have something you need built?</h2>
            <p>Tell us where you&rsquo;re starting. Whatever your budget, we&rsquo;ll meet you there.</p>
            <a class="btn btn-primary btn-lg" href="{{ route('contact') }}">Start the Conversation</a>
        </div>
    </section>
@endsection
