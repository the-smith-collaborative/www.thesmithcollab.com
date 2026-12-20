@extends('layouts.app')

@section('title', 'Accessibility Statement')
@section('description', 'Our commitment to making this site usable for everyone, and how to tell us about a barrier.')
@section('body_class', 'page-accessibility page-legal')

@section('content')
    <section class="legal-hero" aria-labelledby="doc-title">
        <div class="wrap">
            <p class="breadcrumb"><a href="{{ route('legal') }}">Legal</a> / Accessibility Statement</p>
            <h1 id="doc-title" class="display">Accessibility Statement</h1>
            <p class="lede">Our commitment to making this site usable for everyone.</p>
            <p class="label-caps" style="margin: var(--space-5) 0 0">Last updated December 20, 2026</p>
        </div>
    </section>
    <div class="wrap legal-layout">
        <nav class="legal-nav" aria-label="Legal documents">
            <p class="label-caps" style="margin:0">Legal</p>
            <ul>
                    <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}">Terms of Use</a></li>
                    <li><a href="{{ route('accessibility') }}" aria-current="page">Accessibility Statement</a></li>
            </ul>
        </nav>
        <article class="legal-body">
            <p class="draft-banner"><strong>Plain-language draft.</strong> Have an attorney review this page before the site launches.</p>
                <div class="legal-summary"><p><strong>The short version:</strong> we want everyone to be able to use this site. If something gets in your way, tell us and we&rsquo;ll fix it.</p></div>
                <h2 id="s1" class="h4">Our commitment</h2>
                <p>The Smith Collaborative is built on the idea that good ideas shouldn&rsquo;t be locked out. That goes for our website too. We want it to work for everyone, including people who use screen readers, keyboards, magnification, or other assistive technology.</p>
                <h2 id="s2" class="h4">The standard we work toward</h2>
                <p>We aim to meet the Web Content Accessibility Guidelines (WCAG) 2.1 at Level AA.</p>
                <h2 id="s3" class="h4">What we&rsquo;ve done</h2>
                <ul><li><strong>Color contrast:</strong> text and buttons are chosen to meet AA contrast. For example, our main buttons use a deeper red because our brighter brand red is too light for small text.</li><li><strong>Keyboard access:</strong> every link, button, and form field can be reached and used with a keyboard, with a visible focus outline.</li><li><strong>Screen readers:</strong> pages use clear headings and landmarks, images have text descriptions, form fields have labels, and form messages are announced.</li><li><strong>Motion:</strong> moving backgrounds and animations stop if your device is set to reduce motion.</li><li><strong>Readable text:</strong> text resizes with your browser settings and stays readable when you zoom.</li></ul>
                <h2 id="s4" class="h4">Known limitations</h2>
                <ul><li>The map on our contact page comes from Google Maps, and we can&rsquo;t control how accessible it is. Our address and a &ldquo;Get directions&rdquo; link are always next to it.</li><li>The app images on our work page are design mockups. Each one has a text description of what it shows.</li></ul>
                <h2 id="s5" class="h4">Tell us about a barrier</h2>
                <p>If you have trouble using any part of this site, or need information in another format, email us at <a href="mailto:accessibility@thesmithcollab.com">accessibility@thesmithcollab.com</a>, call us at <a href="tel:+18044139193">804-413-9193</a>, write to us at 2211 Dicken Rd, Suite 300H, Richmond, VA 23230, or use our <a href="{{ route('contact') }}">contact page</a>. Tell us the page and what happened, and we&rsquo;ll respond as soon as we can.</p>
        </article>
    </div>
@endsection
