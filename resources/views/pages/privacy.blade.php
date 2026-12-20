@extends('layouts.app')

@section('title', 'Privacy Policy')
@section('description', 'We don\'t sell your information, and we don\'t track you. Here\'s what we collect and how we use it.')
@section('body_class', 'page-privacy page-legal')

@section('content')
    <section class="legal-hero" aria-labelledby="doc-title">
        <div class="wrap">
            <p class="breadcrumb"><a href="{{ route('legal') }}">Legal</a> / Privacy Policy</p>
            <h1 id="doc-title" class="display">Privacy Policy</h1>
            <p class="lede">How we collect, use, and protect the information you share with us.</p>
            <p class="label-caps" style="margin: var(--space-5) 0 0">Last updated December 20, 2026</p>
        </div>
    </section>
    <div class="wrap legal-layout">
        <nav class="legal-nav" aria-label="Legal documents">
            <p class="label-caps" style="margin:0">Legal</p>
            <ul>
                    <li><a href="{{ route('privacy') }}" aria-current="page">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}">Terms of Use</a></li>
                    <li><a href="{{ route('accessibility') }}">Accessibility Statement</a></li>
            </ul>
        </nav>
        <article class="legal-body">
            <p class="draft-banner"><strong>Plain-language draft.</strong> Have an attorney review this page before the site launches.</p>
                <div class="legal-summary"><p><strong>The short version:</strong> we don&rsquo;t sell your information, and we don&rsquo;t track you.</p><p>We only collect what you choose to send us, we use it to reply and to work with you, and you can ask us to delete it at any time.</p></div>
                <h2 id="s1" class="h4">Information we collect</h2>
                <p>We only collect information you choose to give us:</p>
                <ul><li><strong>Contact form:</strong> your name, email, organization (optional), where you&rsquo;re starting, your budget range, and your message.</li><li><strong>Internship interest form:</strong> your name, email, school or program (optional), a portfolio or LinkedIn link (optional), your areas of interest, your availability, and what you tell us about yourself.</li><li><strong>Phone calls, emails, and visits:</strong> whatever you share with us directly.</li></ul>
                <p>We don&rsquo;t use analytics tools, advertising trackers, or tracking cookies, and we don&rsquo;t build profiles of visitors.</p>
                <h2 id="s2" class="h4">How we use your information</h2>
                <ul><li>To reply to you and talk through what you need.</li><li>To provide the services you ask us for.</li><li>To consider your interest in our internship program.</li><li>To keep basic records of our work together.</li></ul>
                <p>We won&rsquo;t send you marketing emails unless you ask us to.</p>
                <h2 id="s3" class="h4">How we share information</h2>
                <p><strong>We don&rsquo;t sell, rent, or trade your information.</strong> We only share it with the service providers that help us run this website and our business, such as our web host and email provider, and only so they can do that work for us. We may also share information if the law requires it.</p>
                <h2 id="s4" class="h4">Outside services on this site</h2>
                <p>This site uses two services from Google. They&rsquo;re covered by <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Google&rsquo;s privacy policy</a>, not ours:</p>
                <ul><li><strong>Google Fonts:</strong> your browser loads our typefaces from Google, which receives your IP address when it does.</li><li><strong>Google Maps:</strong> the map on our contact page comes from Google Maps, which may set its own cookies.</li></ul>
                <p>Links to our companies&rsquo; websites and to our social media pages lead to sites with their own privacy policies.</p>
                <h2 id="s5" class="h4">Cookies</h2>
                <p>This site doesn&rsquo;t set cookies to track you or to show you ads. The Google Maps embed on the contact page may set cookies of its own.</p>
                <h2 id="s6" class="h4">How long we keep information</h2>
                <p>We keep what you send us for as long as we need it to reply to you, to work with you, and to keep basic business records. After that, we delete it.</p>
                <h2 id="s7" class="h4">Your choices</h2>
                <p>You can ask us to show you what we have about you, correct it, or delete it. To make a request, email us at <a href="mailto:privacy@thesmithcollab.com">privacy@thesmithcollab.com</a>, call us at <a href="tel:+18044139193">804-413-9193</a>, write to us at 2211 Dicken Rd, Suite 300H, Richmond, VA 23230, or use our <a href="{{ route('contact') }}">contact page</a>.</p>
                <h2 id="s8" class="h4">Children&rsquo;s privacy</h2>
                <p>This site isn&rsquo;t meant for children under 13, and we don&rsquo;t knowingly collect information from them.</p>
                <h2 id="s9" class="h4">Changes to this policy</h2>
                <p>If we change this policy, we&rsquo;ll post the new version here and update the date at the top.</p>
                <h2 id="s10" class="h4">Contact us about privacy</h2>
                <p>Questions about your privacy? Email us at <a href="mailto:privacy@thesmithcollab.com">privacy@thesmithcollab.com</a>, call us at <a href="tel:+18044139193">804-413-9193</a>, write to us at 2211 Dicken Rd, Suite 300H, Richmond, VA 23230, or use our <a href="{{ route('contact') }}">contact page</a>.</p>
        </article>
    </div>
@endsection
