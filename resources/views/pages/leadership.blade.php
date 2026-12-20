@extends('layouts.app')

@section('title', 'Leadership')
@section('description', 'Meet Ralston Smith, Founder and CEO, and Brooke Ford, Chief Operating Officer of The Smith Collaborative.')
@section('body_class', 'page-leadership')

@section('content')
    <section class="lead-hero" aria-labelledby="lead-title">
        <div class="wrap">
            <p class="eyebrow section-eyebrow">Leadership</p>
            <h1 id="lead-title" class="display">The people <span class="accent">behind the work.</span></h1>
            <p class="lede">The Smith Collaborative is led by a team focused on building businesses, creating economic opportunity, and serving the communities we&rsquo;re part of.</p>
        </div>
    </section>

    <section class="leader" aria-labelledby="ralston">
        <div class="wrap leader-grid">
            <div class="leader-portrait">
                <img src="{{ asset('img/leadership/ralston-smith.webp') }}" alt="Ralston Smith" width="1086" height="1358" loading="lazy" decoding="async">
            </div>
            <div class="leader-body">
                <p class="label-caps leader-title">Founder &amp; Chief Executive Officer</p>
                <h2 id="ralston" class="h2">Ralston Smith</h2>
                <div class="leader-bio">
                    <p>Ralston Smith is an entrepreneur, technology strategist, and multidisciplinary business leader committed to advancing innovation, economic empowerment, and organizational growth.</p>
                    <p>As the founder of The Smith Collaborative, LLC, he provides strategic direction for an enterprise focused on developing businesses, fostering partnerships, and delivering innovative solutions across multiple industries.</p>
                    <p>His professional experience spans information technology, software development, digital transformation, business management, workforce development, marketing, and project management. His approach combines technical expertise, entrepreneurial thinking, and operational leadership to address complex business and community challenges.</p>
                    <p>Ralston is passionate about emerging technologies, artificial intelligence, automation, entrepreneurship, and workforce advancement. He believes that integrating technology, education, and economic development can create sustainable opportunities for individuals, businesses, and communities.</p>
                    <p>Beyond his business endeavors, he is a dedicated father, lifelong learner, and advocate for mentorship, leadership development, and STEAM education.</p>
                    <p>His vision for The Smith Collaborative is to establish a diversified, forward-thinking enterprise that generates economic value while contributing to the advancement of the communities it serves.</p>
                    <p>His leadership is guided by integrity, accountability, collaboration, innovation, and a commitment to building a lasting legacy.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="leader leader--flip" aria-labelledby="brooke">
        <div class="wrap leader-grid">
            <div class="leader-portrait">
                <img src="{{ asset('img/leadership/brooke-ford.webp') }}" alt="Brooke Ford" width="1200" height="1500" loading="lazy" decoding="async">
            </div>
            <div class="leader-body">
                <p class="label-caps leader-title">Chief Operating Officer</p>
                <h2 id="brooke" class="h2">Brooke Ford</h2>
                <div class="leader-bio">
                    <p>Brooke Ford serves as Chief Operating Officer of The Smith Collaborative, where she plays an integral role in advancing the company&rsquo;s strategic vision, operational excellence, and sustainable growth.</p>
                    <p>As a member of the executive leadership team, Brooke focuses on aligning organizational priorities with business objectives, strengthening internal operations, fostering collaboration, and supporting the development of the company&rsquo;s expanding portfolio of businesses and initiatives.</p>
                    <p>Her leadership approach emphasizes integrity, accountability, adaptability, and the importance of building strong professional relationships. She believes that effective leadership begins with empowering people, cultivating a culture of excellence, and creating an environment where innovation and collaboration can thrive.</p>
                    <p>Working alongside the Chief Executive Officer, Brooke helps translate the company&rsquo;s strategic vision into actionable initiatives while promoting organizational efficiency, business continuity, and long-term sustainability.</p>
                    <p>She is committed to supporting an organizational culture that values people, encourages professional growth, and embraces continuous improvement.</p>
                    <p>Through her leadership, Brooke is dedicated to advancing The Smith Collaborative&rsquo;s mission of building meaningful partnerships, creating economic opportunities, and delivering lasting value to the businesses and communities it serves.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
