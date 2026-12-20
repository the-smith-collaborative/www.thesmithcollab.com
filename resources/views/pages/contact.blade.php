@extends('layouts.app')

@section('title', 'Contact')
@section('description', 'Tell us where you\'re starting. Visit us in Richmond, call 804-413-9193, or send a short note.')
@section('body_class', 'page-contact')

@section('content')

    <section class="contact-hero" aria-labelledby="contact-title">
        <div class="wrap">
            <div>
                <p class="eyebrow section-eyebrow">Contact</p>
                <h1 id="contact-title" class="display">Tell us where you&rsquo;re starting.</h1>
            </div>
            <div>
                <p class="lede">Whatever your budget, we&rsquo;ll meet you there. Share a few details and we&rsquo;ll follow up to talk through a path forward.</p>
                <a class="contact-call" href="tel:+18044139193">
                    <span class="label-caps">Prefer to talk? Call us</span>
                    <span class="number">804-413-9193</span>
                </a>
            </div>
        </div>
    </section>

    <section class="map-band" aria-label="Office location">
        <svg class="map-fallback" viewBox="0 0 1600 520" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
            <rect width="1600" height="520" fill="#ECEAE6"/>
            <g fill="#E1E3DA"><rect x="120" y="40" width="260" height="150" rx="6"/><rect x="1180" y="300" width="300" height="180" rx="6"/><rect x="560" y="330" width="180" height="120" rx="6"/></g>
            <path d="M-20 430 C 300 380, 520 470, 860 400 S 1350 300, 1640 360" fill="none" stroke="#DCDDE0" stroke-width="46"/>
            <g stroke="#FFFFFF" stroke-linecap="round" fill="none">
                <g stroke-width="7">
                    <path d="M0 100H1600"/><path d="M0 230H1600"/><path d="M0 330H1600"/><path d="M0 480H1600"/>
                    <path d="M90 0V520"/><path d="M450 0V520"/><path d="M640 0V520"/><path d="M980 0V520"/><path d="M1130 0V520"/><path d="M1520 0V520"/>
                </g>
                <g stroke-width="16"><path d="M0 170H1600"/><path d="M820 0V520"/><path d="M-40 520 L 700 -20"/><path d="M1000 520 L 1640 60"/></g>
            </g>
            <g stroke="#F7F6F3" stroke-width="3" fill="none"><path d="M270 0V520"/><path d="M1330 0V520"/><path d="M0 40H1600"/><path d="M0 280H1600"/><path d="M0 400H1600"/></g>
            <g transform="translate(820 170)">
                <circle r="34" fill="#E4384B" opacity=".16"><animate attributeName="r" values="18;46;18" dur="3s" repeatCount="indefinite"/><animate attributeName="opacity" values=".28;0;.28" dur="3s" repeatCount="indefinite"/></circle>
                <path d="M0 0 C -6 -14 -22 -24 -22 -42 A 22 22 0 1 1 22 -42 C 22 -24 6 -14 0 0 Z" fill="#E4384B" stroke="#FFFFFF" stroke-width="3"/>
                <circle cy="-42" r="8" fill="#FFFFFF"/>
            </g>
        </svg>
        <iframe title="Map showing The Smith Collaborative office at 2211 Dicken Rd, Suite 300H, Richmond, VA 23230" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=2211+Dicken+Rd+Suite+300H+Richmond+VA+23230&amp;output=embed"></iframe>
    </section>

    <section class="contact-main" aria-label="Contact details and form">
        <div class="wrap">
            <div>
            <div class="map-card raised-card">
                <p class="label-caps" style="margin:0">Our office</p>
                <address>2211 Dicken Rd, Suite 300H<br>Richmond, VA 23230</address>
                <a href="https://www.google.com/maps/dir/?api=1&amp;destination=2211+Dicken+Rd+Suite+300H+Richmond+VA+23230" target="_blank" rel="noopener">Get directions &rarr;</a>
            </div>
            <div class="contact-aside">
                <p class="eyebrow section-eyebrow">Reach us</p>
                <h2 class="h3">Start the conversation</h2>
                <p>Tell us a little about what you&rsquo;re building. There&rsquo;s no wrong place to start.</p>
                <dl class="detail-list">
                    <div><dt class="label-caps">Phone</dt><dd><a href="tel:+18044139193" style="color:inherit">804-413-9193</a></dd></div>
                    <div><dt class="label-caps">Email</dt><dd><a href="mailto:{{ config('site.emails.hello') }}" style="color:inherit">hello@thesmithcollab.com</a></dd></div>
                    <div><dt class="label-caps">Hours</dt><dd>Monday to Friday, 9 AM to 5 PM</dd></div>
                </dl>
            </div>
            </div>

            @isset($program)
                <p><strong>Program / project:</strong> {{ $program->name }}</p>
            @endisset
            <form class="contact-form raised-card" id="contact-form" method="POST" action="{{ isset($program) ? route('program.contact.store', ['program' => $program->slug]) : route('contact.store') }}" aria-label="Contact form">
                @if (session('status'))
                    <p class="form-success" role="status">{{ session('status') }}</p>
                @endif
                @if ($errors->any())
                    <p class="form-alert" role="alert">Please fix the highlighted fields and send it again.</p>
                @endif
                @csrf
                <div class="hp" aria-hidden="true">
                    <label for="c-website">Leave this field empty</label>
                    <input id="c-website" name="website" type="text" tabindex="-1" autocomplete="off">
                </div>
                <div class="field-row">
                    <div class="field">
                        <label for="c-name">Your name</label>
                        <input id="c-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required @error('name') aria-invalid="true" aria-describedby="c-name-error" @enderror>
                        @error('name')<p class="field-error" id="c-name-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="field">
                        <label for="c-email">Email</label>
                        <input id="c-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required @error('email') aria-invalid="true" aria-describedby="c-email-error" @enderror>
                        @error('email')<p class="field-error" id="c-email-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="field">
                    <label for="c-org">Organization <span class="hint">(optional)</span></label>
                    <input id="c-org" name="organization" type="text" value="{{ old('organization') }}" autocomplete="organization" @error('organization') aria-invalid="true" aria-describedby="c-org-error" @enderror>
                    @error('organization')<p class="field-error" id="c-org-error">{{ $message }}</p>@enderror
                </div>
                <fieldset class="choice-group">
                    <legend>Where are you starting?</legend>
                    <div class="choices">
                        @foreach (config('site.contact.stages') as $option)
                            <label class="choice"><input type="radio" name="stage" id="c-stage-{{ $loop->iteration }}" value="{{ $option }}" @checked(old('stage') === $option)><span>{{ $option }}</span></label>
                        @endforeach
                    </div>
                    @error('stage')<p class="field-error">{{ $message }}</p>@enderror
                </fieldset>
                <fieldset class="choice-group">
                    <legend>Budget</legend>
                    <div class="choices">
                        @foreach (config('site.contact.budgets') as $option)
                            <label class="choice"><input type="radio" name="budget" id="c-budget-{{ $loop->iteration }}" value="{{ $option }}" @checked(old('budget') === $option)><span>{{ $option }}</span></label>
                        @endforeach
                    </div>
                    @error('budget')<p class="field-error">{{ $message }}</p>@enderror
                </fieldset>
                <div class="field">
                    <label for="c-message">What would you like help with?</label>
                    <textarea id="c-message" name="message" required @error('message') aria-invalid="true" aria-describedby="c-message-error" @enderror>{{ old('message') }}</textarea>
                    @error('message')<p class="field-error" id="c-message-error">{{ $message }}</p>@enderror
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary btn-lg" type="submit">Send my details</button>
                </div>
            </form>
        </div>
    </section>
@endsection
