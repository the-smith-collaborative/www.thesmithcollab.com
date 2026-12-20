@extends('admin.layouts.app')

@php
    $person = $conversation->person;
    $form = $conversation->submission;
    $stageKeys = ['new', 'reviewing', 'interview', 'offer', 'hired'];
    $stageIndex = array_search($conversation->stage, $stageKeys, true);
@endphp

@section('title', $person->name)

@section('content')
    <a class="ad-back" href="{{ route('admin.inbox', $conversation->isActive() ? [] : ['filter' => $conversation->disposition]) }}">&larr; Back to {{ $conversation->isActive() ? 'inbox' : $conversation->dispositionLabel() }}</a>

    @unless ($conversation->isActive())
        <div class="ad-flash err" role="status">This conversation is in {{ $conversation->dispositionLabel() }}. Restore it before replying, changing its status or saving a person. Mail in Outlook is unchanged.</div>
    @endunless

    <div class="ad-head" style="margin-top:12px">
        <div>
            <h1>{{ $person->name }}</h1>
            <p>
                {{ $conversation->type === 'email' ? 'Email conversation' : ($conversation->isInternship() ? 'Internship application' : 'Contact message') }}
                &middot; {{ $conversation->program->name }} &middot; {{ $person->email }}
                @if ($person->organization) &middot; {{ $person->organization }} @endif
            </p>
        </div>
        @if ($conversation->isActive())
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
        @else
            <span class="pill">{{ $conversation->statusLabel() }} &middot; {{ $conversation->dispositionLabel() }}</span>
        @endif
    </div>

    @if ($conversation->isActive() && $conversation->isInternship())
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

            @if ($conversation->isActive())
            <form method="POST" action="{{ route('admin.conversations.reply', $conversation) }}" class="ad-compose" data-send-form>
                @csrf
                <input type="hidden" name="send_token" value="{{ \Illuminate\Support\Str::uuid() }}">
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
            @endif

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
                        <dt>In People</dt><dd><span class="pill pill-{{ $person->status }}">{{ $person->roles->map(fn ($role) => ucfirst($role->kind).' · '.$role->statusLabel())->join('; ') }}</span></dd>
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

            @if ($conversation->isActive())
            <section class="ad-card">
                <h2>Save to People</h2>
                @if ($person->roles->isNotEmpty())
                    <p class="ad-hint" style="margin-bottom:12px">Saved as {{ $person->roles->pluck('kind')->join(' and ') }}. Change statuses on the People page.</p>
                    <a class="ad-btn quiet" href="{{ route('admin.people', ['q' => $person->email, 'program' => $conversation->program->slug]) }}">Open in People</a>
                @else
                    <p class="ad-hint" style="margin-bottom:12px">Keep {{ $person->firstName() }} in the directory so the team can find them later.</p>
                @endif
                @if ($person->roles->count() < 2)
                    <form method="POST" action="{{ route('admin.conversations.save-person', $conversation) }}" class="ad-btn-row" style="margin-top:8px">
                        @csrf
                        @foreach (['customer', 'intern'] as $kind)
                            @unless ($person->roles->contains('kind', $kind))
                                <button type="submit" name="kind" value="{{ $kind }}" class="ad-btn quiet">Save as {{ $kind }}</button>
                            @endunless
                        @endforeach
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
            @endif

            @if ($conversation->notification && auth()->user()->isAdministrator())
                <section class="ad-card">
                    <h2>Intake notification</h2>
                    <p class="ad-hint">Status: {{ ucfirst($conversation->notification->state) }}.</p>
                    @if ($conversation->isActive() && in_array($conversation->notification->state, ['uncertain', 'blocked'], true))
                        <p class="ad-hint">Check the shared mailbox before scheduling another notification.</p>
                        <form method="POST" action="{{ route('admin.conversations.notification-review', $conversation) }}" style="display:grid;gap:8px">
                            @csrf
                            <label><input type="checkbox" name="confirmed" value="1" required> I checked the shared mailbox and verified delivery status.</label>
                            <div class="ad-btn-row">
                                <button class="ad-btn quiet" name="resolution" value="sent">Mark delivered</button>
                                <button class="ad-btn quiet" name="resolution" value="pending">Retry notification</button>
                            </div>
                        </form>
                    @endif
                </section>
            @endif

            <section class="ad-card">
                <h2>Manage conversation</h2>
                @if ($conversation->isActive())
                    <p class="ad-hint" style="margin-bottom:12px">Remove unwanted messages from the active inbox without deleting any history or affecting Outlook.</p>
                    <form method="POST" action="{{ route('admin.conversations.disposition', $conversation) }}" class="ad-btn-row">
                        @csrf
                        @method('PATCH')
                        <button type="submit" name="disposition" value="spam" class="ad-btn quiet" data-confirm="Mark this conversation as spam? You can restore it later.">Mark as spam</button>
                        <button type="submit" name="disposition" value="trash" class="ad-btn quiet" data-confirm="Move this conversation to Trash? You can restore it later.">Move to trash</button>
                    </form>
                @else
                    <p class="ad-hint" style="margin-bottom:12px">All messages, notes and original submissions are preserved. Nothing has been permanently deleted.</p>
                    <form method="POST" action="{{ route('admin.conversations.disposition', $conversation) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" name="disposition" value="active" class="ad-btn primary">Restore to inbox</button>
                    </form>
                    @if ($conversation->disposition === 'trash' && auth()->user()->isAdministrator())
                        <form method="POST" action="{{ route('admin.conversations.destroy', $conversation) }}" style="margin-top:18px;border-top:1px solid #E6E3DE;padding-top:16px">
                            @csrf
                            @method('DELETE')
                            <label for="delete-confirm" class="ad-hint">Type DELETE to permanently remove this conversation, original form, messages and notes. The person, Outlook mailbox and minimal audit record remain.</label>
                            <input id="delete-confirm" class="ad-select" type="text" name="confirmation" required autocomplete="off" pattern="DELETE" placeholder="DELETE" style="width:100%;margin:8px 0">
                            <button type="submit" class="ad-btn primary" data-confirm="Permanently delete this conversation and its original submission? This cannot be undone in the dashboard.">Delete permanently</button>
                        </form>
                    @endif
                @endif
                @if ($conversation->events->isNotEmpty())
                    <h3 style="font-size:13px;margin:18px 0 6px">Activity</h3>
                    <ul style="font-size:13px;line-height:1.5;margin:0;padding-left:18px">
                        @foreach ($conversation->events as $event)
                            <li>{{ $event->actor?->name ?? 'Staff' }}: {{ ucfirst(str_replace('_changed', '', $event->event)) }}: {{ $event->previous_value ? ucfirst(str_replace('_', ' ', $event->previous_value)) : '—' }} &rarr; {{ ucfirst(str_replace('_', ' ', $event->new_value)) }} &middot; {{ $event->created_at->timezone('America/New_York')->format('M j, g:i A') }}</li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </aside>
    </div>
@endsection
