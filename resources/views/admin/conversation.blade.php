@extends('admin.layouts.app')

@php
    $person = $conversation->person;
    $form = $conversation->submission;
    $stageKeys = ['new', 'reviewing', 'interview', 'offer', 'hired'];
    $stageIndex = array_search($conversation->stage, $stageKeys, true);
@endphp

@section('title', $person->name)

@section('content')
    <a class="ad-back" href="{{ route('admin.inbox') }}">&larr; Back to inbox</a>

    <div class="ad-head" style="margin-top:12px">
        <div>
            <h1>{{ $person->name }}</h1>
            <p>
                {{ $conversation->type === 'email' ? 'Email conversation' : ($conversation->isInternship() ? 'Internship application' : 'Contact message') }}
                &middot; {{ $person->email }}
                @if ($person->organization) &middot; {{ $person->organization }} @endif
            </p>
        </div>
        <form method="POST" action="{{ route('admin.conversations.update', $conversation) }}" class="ad-inline">
            @csrf
            @method('PATCH')
            <label for="status">Status</label>
            <select id="status" name="status" class="ad-select" data-autosubmit>
                @foreach (config('admin.statuses') as $key => $label)
                    <option value="{{ $key }}" @selected($conversation->status === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <noscript><button class="ad-btn quiet" type="submit">Save</button></noscript>
        </form>
    </div>

    @if ($conversation->isInternship())
        <form method="POST" action="{{ route('admin.conversations.update', $conversation) }}">
            @csrf
            @method('PATCH')
            <ol class="ad-stages" aria-label="Application stage">
                @foreach ($stageKeys as $i => $key)
                    @php $state = $stageIndex === false ? '' : ($i < $stageIndex ? 'done' : ($i === $stageIndex ? 'current' : '')); @endphp
                    <li>
                        <button type="submit" name="stage" value="{{ $key }}" class="ad-stage {{ $state }}" @if ($state === 'current') aria-current="step" disabled @endif>
                            <span>STEP {{ $i + 1 }}</span><b>{{ config("admin.stages.$key") }}</b>
                        </button>
                    </li>
                @endforeach
            </ol>
            @if ($conversation->stage === 'not_now')
                <p class="ad-hint" style="margin:-12px 0 20px">This application is marked <strong>Not right now</strong>. Pick a step above to reopen it.</p>
            @endif
        </form>
    @endif

    <div class="ad-cols">
        <section class="ad-thread" aria-label="Conversation">
            @if ($conversation->type === 'email')
                <h2 style="margin:0;font-size:18px">{{ $conversation->subject }}</h2>
            @endif
            @foreach ($conversation->messages as $message)
                <article class="ad-msg {{ $message->isOutbound() ? 'out' : '' }}">
                    <div class="ad-msg-meta">
                        <span>
                            <strong>{{ $message->isOutbound() ? ($message->sender?->name ?? $message->from_name) : ($message->from_name ?: $person->name) }}</strong>
                            @if ($message->isOutbound())
                                from {{ $message->from_email }}
                            @elseif ($message->channel === 'form')
                                via the website {{ $conversation->isInternship() ? 'internship' : 'contact' }} form
                            @else
                                by email
                            @endif
                        </span>
                        <time datetime="{{ $message->sent_at?->toIso8601String() }}">{{ $message->sent_at?->timezone('America/New_York')->format('M j, Y \a\t g:i A') }}</time>
                    </div>
                    <div class="ad-msg-body">{{ $message->body }}</div>

                    @if ($loop->first && $form)
                        <div class="ad-chips">
                            @if ($conversation->isInternship())
                                @if ($form->availability) <span>Availability: {{ $form->availability }}</span> @endif
                                @if ($form->link) <span>Portfolio: <a href="{{ $form->link }}" target="_blank" rel="noopener noreferrer">{{ \Illuminate\Support\Str::limit(preg_replace('#^https?://#', '', $form->link), 40) }}</a></span> @endif
                            @else
                                @if ($form->stage) <span>Stage: {{ $form->stage }}</span> @endif
                                @if ($form->budget) <span>Budget: {{ $form->budget }}</span> @endif
                            @endif
                        </div>
                    @endif
                </article>
            @endforeach

            @foreach ($conversation->notes as $note)
                <aside class="ad-note">
                    <h3>Internal note &middot; {{ $note->author?->name }} &middot; {{ $note->created_at->timezone('America/New_York')->format('M j, g:i A') }}</h3>
                    <p>{{ $note->body }}</p>
                </aside>
            @endforeach

            <form method="POST" action="{{ route('admin.conversations.reply', $conversation) }}" class="ad-compose">
                @csrf
                <div class="ad-compose-top">
                    <label class="big" for="reply-body">Reply to {{ $person->firstName() }}</label>
                    <span class="ad-inline">
                        <label for="template" class="visually-hidden">Use a template</label>
                        <select id="template" class="ad-select" data-template-select="reply-body" data-templates='@json($templates)'>
                            <option value="">Use a template&hellip;</option>
                            @foreach ($templates as $name => $body)
                                <option value="{{ $name }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </span>
                </div>
                <textarea id="reply-body" name="body" required maxlength="10000">{{ old('body') }}</textarea>
                <div class="ad-compose-foot">
                    <span class="ad-hint">Sends from {{ config('services.microsoft.mailbox') }} to {{ $person->email }}. Their reply comes back here.</span>
                    <button type="submit" class="ad-btn primary" data-confirm="Send this reply to {{ $person->email }}?">Send reply</button>
                </div>
            </form>

            <form method="POST" action="{{ route('admin.conversations.note', $conversation) }}" class="ad-card" style="display:flex;flex-direction:column;gap:10px">
                @csrf
                <label for="note-body" style="font-weight:700">Add an internal note <span class="ad-hint" style="font-weight:400">(staff only, never sent)</span></label>
                <textarea id="note-body" name="body" rows="3" required maxlength="5000" class="ad-select" style="padding:10px 12px;min-height:80px"></textarea>
                <div><button type="submit" class="ad-btn quiet">Save note</button></div>
            </form>
        </section>

        <aside class="ad-aside" aria-label="About {{ $person->name }}">
            <section class="ad-card">
                <h2>{{ $conversation->isInternship() ? 'Applicant' : 'Contact' }}</h2>
                <dl class="ad-dl">
                    <dt>Email</dt><dd><a href="mailto:{{ $person->email }}">{{ $person->email }}</a></dd>
                    @if ($person->organization)
                        <dt>{{ $conversation->isInternship() ? 'School' : 'Organization' }}</dt><dd>{{ $person->organization }}</dd>
                    @endif
                    <dt>{{ $conversation->type === 'email' ? 'Started' : 'First wrote' }}</dt><dd>{{ $conversation->created_at->timezone('America/New_York')->format('M j, Y') }}</dd>
                    <dt>Handled by</dt><dd>{{ $conversation->assignee?->name ?? 'No one yet' }}</dd>
                    @if ($person->kind)
                        <dt>In People</dt><dd><span class="pill pill-{{ $person->status }}">{{ ucfirst($person->kind) }} &middot; {{ $person->statusLabel() }}</span></dd>
                    @endif
                </dl>
            </section>

            @if ($conversation->isInternship() && $form && ! empty($form->areas))
                <section class="ad-card">
                    <h2>Interested in</h2>
                    <div class="ad-interests">
                        @foreach ($form->areas as $area)
                            <span>{{ $area }}</span>
                        @endforeach
                    </div>
                </section>
            @endif

            <section class="ad-card">
                <h2>Save to People</h2>
                @if ($person->kind)
                    <p class="ad-hint" style="margin-bottom:12px">{{ $person->firstName() }} is saved as {{ $person->kind === 'intern' ? 'an intern' : 'a customer' }}. Change their status on the People page.</p>
                    <a class="ad-btn quiet" href="{{ route('admin.people', ['q' => $person->email]) }}">Open in People</a>
                @else
                    <p class="ad-hint" style="margin-bottom:12px">Keep {{ $person->firstName() }} in the directory so the team can find them later.</p>
                    <form method="POST" action="{{ route('admin.conversations.save-person', $conversation) }}" class="ad-btn-row">
                        @csrf
                        <button type="submit" name="kind" value="{{ $conversation->isInternship() ? 'intern' : 'customer' }}" class="ad-btn dark">Save as {{ $conversation->isInternship() ? 'intern' : 'customer' }}</button>
                        <button type="submit" name="kind" value="{{ $conversation->isInternship() ? 'customer' : 'intern' }}" class="ad-btn quiet" style="width:100%">Save as {{ $conversation->isInternship() ? 'customer' : 'intern' }} instead</button>
                    </form>
                @endif
            </section>

            @if ($conversation->isInternship() && $conversation->stage !== 'not_now')
                <form method="POST" action="{{ route('admin.conversations.update', $conversation) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" name="stage" value="not_now" class="ad-btn quiet" style="width:100%">Mark as not right now</button>
                </form>
            @endif
        </aside>
    </div>
@endsection
