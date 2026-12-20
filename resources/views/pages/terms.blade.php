@extends('layouts.app')

@section('title', 'Terms of Use')
@section('description', 'The terms for using The Smith Collaborative\'s website.')
@section('body_class', 'page-terms page-legal')

@section('content')
    <section class="legal-hero" aria-labelledby="doc-title">
        <div class="wrap">
            <p class="breadcrumb"><a href="{{ route('legal') }}">Legal</a> / Terms of Use</p>
            <h1 id="doc-title" class="display">Terms of Use</h1>
            <p class="lede">The rules for using this website and the content on it.</p>
            <p class="label-caps" style="margin: var(--space-5) 0 0">Last updated December 20, 2026</p>
        </div>
    </section>
    <div class="wrap legal-layout">
        <nav class="legal-nav" aria-label="Legal documents">
            <p class="label-caps" style="margin:0">Legal</p>
            <ul>
                    <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" aria-current="page">Terms of Use</a></li>
                    <li><a href="{{ route('accessibility') }}">Accessibility Statement</a></li>
            </ul>
        </nav>
        <article class="legal-body">
            <p class="draft-banner"><strong>Plain-language draft.</strong> Have an attorney review this page before the site launches.</p>
                <div class="legal-summary"><p><strong>The short version:</strong> use this site to learn about us and get in touch. Our work together is covered by a separate written agreement, not by these terms.</p></div>
                <h2 id="s1" class="h4">Using this site</h2>
                <p>By using this website, you agree to these terms. Please use it lawfully, and don&rsquo;t try to disrupt it, break into it, or misuse the forms on it.</p>
                <h2 id="s2" class="h4">Our content</h2>
                <p>The text, logos, and images on this site belong to The Smith Collaborative, LLC or to the companies in our family, and you may not copy or reuse them without our permission. The app images on this site are design mockups with sample data, shown to illustrate our work.</p>
                <h2 id="s3" class="h4">Services and engagements</h2>
                <p>Nothing on this site is an offer or a quote. Our pricing pages describe our approach. The scope, price, and terms of any work we do together are set in a separate written agreement.</p>
                <h2 id="s4" class="h4">Information on this site</h2>
                <p>We work to keep this site accurate, but it&rsquo;s provided as is, and details may change without notice.</p>
                <h2 id="s5" class="h4">Links to other sites</h2>
                <p>This site links to our companies&rsquo; websites, our social media pages, and other services. We&rsquo;re not responsible for the content or policies of sites we don&rsquo;t run.</p>
                <h2 id="s6" class="h4">Limitation of liability</h2>
                <p>To the extent the law allows, The Smith Collaborative, LLC isn&rsquo;t liable for any indirect or consequential damages that come from using this website.</p>
                <h2 id="s7" class="h4">Governing law</h2>
                <p>These terms are governed by the laws of the Commonwealth of Virginia.</p>
                <h2 id="s8" class="h4">Changes to these terms</h2>
                <p>If we change these terms, we&rsquo;ll post the new version here and update the date at the top.</p>
                <h2 id="s9" class="h4">Contact us</h2>
                <p>Questions about these terms? Email us at <a href="mailto:privacy@thesmithcollab.com">privacy@thesmithcollab.com</a>, call us at <a href="tel:+18044139193">804-413-9193</a>, write to us at 2211 Dicken Rd, Suite 300H, Richmond, VA 23230, or use our <a href="{{ route('contact') }}">contact page</a>.</p>
        </article>
    </div>
@endsection
