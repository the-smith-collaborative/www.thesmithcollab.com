@extends('layouts.app')

@section('title', 'Legal')
@section('description', 'The Smith Collaborative\'s privacy policy, terms of use, and accessibility statement.')
@section('body_class', 'page-legal page-legal')

@section('content')
    <section class="legal-hero" aria-labelledby="legal-title">
        <div class="wrap">
            <p class="eyebrow section-eyebrow">Legal</p>
            <h1 id="legal-title" class="display">Legal information</h1>
            <p class="lede">The policies that govern this site and how we handle your information.</p>
        </div>
    </section>
    <section class="section" aria-label="Legal documents">
        <div class="wrap">
            <ul class="legal-index">
                <li><a href="{{ route('privacy') }}">
                    <h2 class="h3">Privacy Policy</h2>
                    <p>How we collect, use, and protect the information you share with us, including what you send through our contact form.</p>
                    <span class="arrow" aria-hidden="true">&rarr;</span>
                </a></li>
                <li><a href="{{ route('terms') }}">
                    <h2 class="h3">Terms of Use</h2>
                    <p>The rules for using this website and the content on it.</p>
                    <span class="arrow" aria-hidden="true">&rarr;</span>
                </a></li>
                <li><a href="{{ route('accessibility') }}">
                    <h2 class="h3">Accessibility Statement</h2>
                    <p>Our commitment to making this site usable for everyone, the standard we work toward, and how to tell us about a barrier.</p>
                    <span class="arrow" aria-hidden="true">&rarr;</span>
                </a></li>
            </ul>
            <p class="legal-note">Questions about any of these? Email <a href="mailto:privacy@thesmithcollab.com" style="color: var(--color-deep-red, #B8232F)">privacy@thesmithcollab.com</a>, call us at <a href="tel:+18044139193" style="color: var(--color-deep-red, #B8232F)">804-413-9193</a> or use the <a href="{{ route('contact') }}" style="color: var(--color-deep-red, #B8232F)">contact page</a>.</p>
        </div>
    </section>
@endsection
