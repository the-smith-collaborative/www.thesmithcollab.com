@extends('admin.layouts.app')

@section('title', 'Inbox')

@section('content')
    <div class="ad-head">
        <div>
            <h1>Inbox</h1>
            <p>Contact messages, internship applications and staff emails. Messages go out from {{ config('services.microsoft.mailbox') }}.</p>
        </div>
        <form method="GET" action="{{ route('admin.inbox') }}" role="search">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <label class="ad-search">
                <span class="visually-hidden">Search people and messages</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="search" name="q" value="{{ $search }}" placeholder="Search people and messages">
            </label>
        </form>
    </div>

    <div class="ad-stats">
        <div class="ad-stat" style="border-top-color:#E4384B"><p>New</p><strong>{{ $counts['new'] ?? 0 }}</strong></div>
        <div class="ad-stat" style="border-top-color:#C0702A"><p>Waiting on us</p><strong>{{ $counts['waiting_on_us'] ?? 0 }}</strong></div>
        <div class="ad-stat" style="border-top-color:#2E7A4F"><p>Replied</p><strong>{{ $counts['replied'] ?? 0 }}</strong></div>
        <div class="ad-stat"><p>Closed</p><strong>{{ $counts['closed'] ?? 0 }}</strong></div>
    </div>

    <nav class="ad-tabs" aria-label="Filter the inbox">
        @foreach (['all' => 'All', 'needs-reply' => 'Needs a reply', 'contact' => 'Contact', 'internship' => 'Internship', 'email' => 'Email'] as $key => $label)
            <a class="ad-tab" href="{{ route('admin.inbox', array_filter(['filter' => $key === 'all' ? null : $key, 'q' => $search ?: null])) }}" @if ($filter === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>

    <div class="ad-table-wrap">
        @if ($conversations->isEmpty())
            <p class="ad-empty">{{ $search !== '' ? 'Nothing matches that search.' : 'No messages here yet. Website submissions and staff emails will show up here.' }}</p>
        @else
            <table class="ad-table">
                <thead>
                    <tr><th scope="col">Person</th><th scope="col">Type</th><th scope="col">Message</th><th scope="col">Status</th><th scope="col">Last activity</th></tr>
                </thead>
                <tbody>
                    @foreach ($conversations as $c)
                        @php $first = $c->messages()->oldest('sent_at')->first(); @endphp
                        <tr>
                            <td>
                                <a class="name" href="{{ route('admin.conversations.show', $c) }}">{{ $c->person->name }}</a>
                                <div class="sub">{{ $c->person->organization ?: $c->person->email }}</div>
                            </td>
                            <td><span class="pill pill-type-{{ $c->type }}">{{ $c->type === 'email' ? 'Email' : ($c->isInternship() ? 'Internship' : 'Contact') }}</span></td>
                            <td class="sub" style="max-width:380px">
                                @if ($c->type === 'email') <strong>{{ $c->subject }}</strong><br> @endif
                                {{ \Illuminate\Support\Str::limit($first?->body, 110) }}</td>
                            <td>
                                <span class="pill pill-{{ $c->status }}">{{ $c->statusLabel() }}</span>
                                @if ($c->isInternship() && $c->stage)
                                    <div class="sub" style="margin-top:4px">{{ $c->stageLabel() }}</div>
                                @endif
                            </td>
                            <td class="sub"><time datetime="{{ $c->last_message_at?->toIso8601String() }}">{{ $c->last_message_at?->diffForHumans() }}</time></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    {{ $conversations->links('admin.partials.pager') }}
@endsection
