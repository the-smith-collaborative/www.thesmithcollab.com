@extends('layouts.app')

@section('title', 'Sitemap')
@section('description', 'Every page on The Smith Collaborative\'s website, in one place.')
@section('body_class', 'page-sitemap')

@section('content')
    <section class="sm-hero" aria-labelledby="sm-title">
        <div class="wrap">
            <p class="eyebrow section-eyebrow">Sitemap</p>
            <h1 id="sm-title" class="display">Every page, in one place.</h1>
            <p>Find your way around The Smith Collaborative and our family of companies.</p>
        </div>
    </section>
    <section class="section" aria-label="All pages">
        <div class="wrap sm-grid">
                <section class="sm-group" aria-labelledby="sm-1">
                    <h2 id="sm-1" class="label-caps">The company</h2>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a><span>Who we are and what we build</span></li>
                        <li><a href="{{ route('about') }}">About us</a><span>Our story, how we work, and the companies we hold</span></li>
                        <li><a href="{{ route('leadership') }}">Leadership</a><span>Ralston Smith and Brooke Ford</span></li>
                        <li><a href="{{ route('capacity') }}">Capacity</a><span>How consulting, ventures, and opportunity feed each other</span></li>
                    </ul>
                </section>
                <section class="sm-group" aria-labelledby="sm-2">
                    <h2 id="sm-2" class="label-caps">Work with us</h2>
                    <ul>
                        <li><a href="{{ route('work') }}">Our work</a><span>Apps, dashboards, and trackers we&rsquo;ve built</span></li>
                        <li><a href="{{ route('pricing') }}">Pricing approach</a><span>Sliding-scale, project-based, and community-funded pricing</span></li>
                        <li><a href="{{ route('contact') }}">Contact</a><span>Start the conversation, or visit and call</span></li>
                        <li><a href="{{ route('internship') }}">Internship program</a><span>Learn by building real businesses</span></li>
                    </ul>
                </section>
                <section class="sm-group" aria-labelledby="sm-3">
                    <h2 id="sm-3" class="label-caps">Our companies</h2>
                    <ul>
                        <li><a href="https://rastanicreatives.com" target="_blank" rel="noopener">Ras&rsquo;tani Creatives <span aria-hidden="true">&#8599;</span><span class="visually-hidden"> (opens in a new tab)</span></a><span>Brand and creative development</span></li>
                        <li><a href="https://montegoanalytics.com" target="_blank" rel="noopener">Montego Analytics <span aria-hidden="true">&#8599;</span><span class="visually-hidden"> (opens in a new tab)</span></a><span>Data strategy, dashboards, and custom apps</span></li>
                        <li><a href="https://joycerealtyllc.com" target="_blank" rel="noopener">Joyce Realty <span aria-hidden="true">&#8599;</span><span class="visually-hidden"> (opens in a new tab)</span></a><span>Real estate, affordable housing, and training programs</span></li>
                        <li><a href="https://smithempowers.com" target="_blank" rel="noopener">SMITH Foundation <span aria-hidden="true">&#8599;</span><span class="visually-hidden"> (opens in a new tab)</span></a><span>A nonprofit focused on STEAM</span></li>
                    </ul>
                </section>
                <section class="sm-group" aria-labelledby="sm-4">
                    <h2 id="sm-4" class="label-caps">Legal</h2>
                    <ul>
                        <li><a href="{{ route('legal') }}">Legal information</a><span>All of our policies in one place</span></li>
                        <li><a href="{{ route('privacy') }}">Privacy Policy</a><span>How we handle your information</span></li>
                        <li><a href="{{ route('terms') }}">Terms of Use</a><span>The rules for using this site</span></li>
                        <li><a href="{{ route('accessibility') }}">Accessibility Statement</a><span>Our commitment and how to report a barrier</span></li>
                    </ul>
                </section>
        </div>
    </section>
@endsection
