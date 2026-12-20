@extends('layouts.app')

@section('title', 'Internship program')
@section('description', 'A hybrid, part-time internship for students, recent graduates, and career changers who want to learn by building real businesses.')
@section('body_class', 'page-internship')

@section('content')

    <section class="intern-hero" aria-labelledby="intern-title">
        <div class="wrap">
            <p class="eyebrow section-eyebrow">Internship program</p>
            <h1 id="intern-title" class="display">Learn by building <span class="accent">real businesses.</span></h1>
            <p class="lede">We hire interns because we believe real-world experience is the fastest way to grow a founder. You&rsquo;ll work alongside our team on live projects, not busywork.</p>
            <a class="btn btn-primary btn-lg" href="#connect">Connect With Us</a>
        </div>
    </section>

    <section class="section" aria-labelledby="pillars-title">
        <div class="wrap">
            <div class="pillars-head">
                <p class="eyebrow section-eyebrow">What you&rsquo;ll do</p>
                <h2 id="pillars-title" class="h2">Real work, real companies, your own ambitions.</h2>
            </div>
            <div class="pillars">
                <article class="pillar">
                    <p class="pillar-num" aria-hidden="true">01</p>
                    <h3 class="h4">Work on live projects</h3>
                    <p>Join our team on client work that ships: custom apps, procedures, and systems for small businesses and startups.</p>
                </article>
                <article class="pillar">
                    <p class="pillar-num" aria-hidden="true">02</p>
                    <h3 class="h4">See a family of companies up close</h3>
                    <p>Our ventures span brand and creative work, data and apps, real estate, and STEAM education, so you learn how different businesses really run.</p>
                </article>
                <article class="pillar">
                    <p class="pillar-num" aria-hidden="true">03</p>
                    <h3 class="h4">Build toward your own idea</h3>
                    <p>Got a big idea? We actively encourage interns to go build their own companies. Some of the ventures we hold today started with exactly that kind of ambition.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section details-band" aria-labelledby="details-title">
        <div class="wrap details-grid">
            <div>
                <p class="eyebrow section-eyebrow">Program details</p>
                <h2 id="details-title" class="h2">The essentials.</h2>
            </div>
            <dl class="detail-list">
                <div><dt class="label-caps">Format</dt><dd>Part-time</dd></div>
                <div><dt class="label-caps">Compensation</dt><dd>Based on available funding</dd></div>
                <div><dt class="label-caps">Location</dt><dd>Hybrid, with in-person time at 2211 Dicken Rd, Suite 300H, Richmond, VA</dd></div>
                <div><dt class="label-caps">Schedule</dt><dd>About 15 hours per week</dd></div>
                <div><dt class="label-caps">Who can apply</dt><dd>Students, recent graduates, and career changers</dd></div>
            </dl>
        </div>
    </section>

    <section class="section" id="connect" aria-labelledby="connect-title">
        <div class="wrap connect-grid">
            <div class="connect-aside">
                <p class="eyebrow section-eyebrow">Connect with us</p>
                <h2 id="connect-title" class="h3">Interested? Let&rsquo;s talk.</h2>
                <p>Tell us who you are, what you want to learn, and any idea you&rsquo;re itching to build. You don&rsquo;t need a finished r&eacute;sum&eacute; to reach out.</p>
                <p>Prefer to call? <a href="tel:+18044139193" style="color: var(--color-deep-red, #B8232F); font-weight: 700">804-413-9193</a></p>
            </div>

            @isset($program)
                <p><strong>Program / project:</strong> {{ $program->name }}</p>
            @endisset
            <form class="intern-form raised-card" id="intern-form" method="POST" action="{{ isset($program) ? route('program.internship.store', ['program' => $program->slug]) : route('internship.store') }}" aria-label="Internship interest form">
                @if (session('status'))
                    <p class="form-success" role="status">{{ session('status') }}</p>
                @endif
                @if ($errors->any())
                    <p class="form-alert" role="alert">Please fix the highlighted fields and send it again.</p>
                @endif
                @csrf
                <div class="hp" aria-hidden="true">
                    <label for="i-website">Leave this field empty</label>
                    <input id="i-website" name="website" type="text" tabindex="-1" autocomplete="off">
                </div>
                <div class="field-row">
                    <div class="field">
                        <label for="i-name">Your name</label>
                        <input id="i-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required @error('name') aria-invalid="true" aria-describedby="i-name-error" @enderror>
                        @error('name')<p class="field-error" id="i-name-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="field">
                        <label for="i-email">Email</label>
                        <input id="i-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required @error('email') aria-invalid="true" aria-describedby="i-email-error" @enderror>
                        @error('email')<p class="field-error" id="i-email-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label for="i-school">School or program <span class="hint">(optional)</span></label>
                        <input id="i-school" name="school" type="text" value="{{ old('school') }}" @error('school') aria-invalid="true" aria-describedby="i-school-error" @enderror>
                        @error('school')<p class="field-error" id="i-school-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="field">
                        <label for="i-link">Portfolio or LinkedIn <span class="hint">(optional)</span></label>
                        <input id="i-link" name="link" type="url" value="{{ old('link') }}" placeholder="https://" @error('link') aria-invalid="true" aria-describedby="i-link-error" @enderror>
                        @error('link')<p class="field-error" id="i-link-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <fieldset class="choice-group">
                    <legend>What are you interested in? <span class="hint">(choose any)</span></legend>
                    <div class="choices">
                        @foreach (config('site.internship.areas') as $option)
                            <label class="choice"><input type="checkbox" name="areas[]" id="i-area-{{ $loop->iteration }}" value="{{ $option }}" @checked(in_array($option, old('areas', []), true))><span>{{ $option }}</span></label>
                        @endforeach
                    </div>
                    @error('areas')<p class="field-error">{{ $message }}</p>@enderror
                </fieldset>
                <fieldset class="choice-group">
                    <legend>When are you available?</legend>
                    <div class="choices">
                        @foreach (config('site.internship.availability') as $option)
                            <label class="choice"><input type="radio" name="availability" id="i-avail-{{ $loop->iteration }}" value="{{ $option }}" @checked(old('availability') === $option)><span>{{ $option }}</span></label>
                        @endforeach
                    </div>
                    @error('availability')<p class="field-error">{{ $message }}</p>@enderror
                </fieldset>
                <div class="field">
                    <label for="i-about">Tell us about yourself <span class="hint">(and any idea you want to build)</span></label>
                    <textarea id="i-about" name="about" required @error('about') aria-invalid="true" aria-describedby="i-about-error" @enderror>{{ old('about') }}</textarea>
                    @error('about')<p class="field-error" id="i-about-error">{{ $message }}</p>@enderror
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary btn-lg" type="submit">Send my interest</button>
                </div>
            </form>
        </div>
    </section>
@endsection
