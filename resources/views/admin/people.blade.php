@extends('admin.layouts.app')

@section('title', 'People')

@section('content')
    <div class="ad-head">
        <div>
            <h1>People</h1>
            <p>Customers and interns the team has saved from the inbox.</p>
        </div>
        <div class="ad-btn-row" style="align-items:center">
            <form method="GET" action="{{ route('admin.people') }}" role="search">
                @if ($kind) <input type="hidden" name="kind" value="{{ $kind }}"> @endif
                <label class="ad-search">
                    <span class="visually-hidden">Search people</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search by name, email or organization">
                </label>
            </form>
            <a class="ad-btn quiet" href="{{ route('admin.people.export', array_filter(['kind' => $kind, 'q' => $search ?: null])) }}">Export CSV</a>
        </div>
    </div>

    <nav class="ad-tabs" aria-label="Filter people">
        <a class="ad-tab" href="{{ route('admin.people', array_filter(['q' => $search ?: null])) }}" @if (! $kind) aria-current="page" @endif>All ({{ $counts->sum() }})</a>
        <a class="ad-tab" href="{{ route('admin.people', array_filter(['kind' => 'customer', 'q' => $search ?: null])) }}" @if ($kind === 'customer') aria-current="page" @endif>Customers ({{ $counts['customer'] ?? 0 }})</a>
        <a class="ad-tab" href="{{ route('admin.people', array_filter(['kind' => 'intern', 'q' => $search ?: null])) }}" @if ($kind === 'intern') aria-current="page" @endif>Interns ({{ $counts['intern'] ?? 0 }})</a>
    </nav>

    <div class="ad-table-wrap">
        @if ($people->isEmpty())
            <p class="ad-empty">{{ $search !== '' ? 'No one matches that search.' : 'No one saved yet. Open a message in the inbox and choose Save to People.' }}</p>
        @else
            <table class="ad-table">
                <thead>
                    <tr><th scope="col">Name</th><th scope="col">Organization or school</th><th scope="col">Kind</th><th scope="col">Status</th><th scope="col">Came from</th><th scope="col">Saved</th><th scope="col">Actions</th></tr>
                </thead>
                <tbody>
                    @foreach ($people as $p)
                        <tr>
                            <td>
                                @if ($p->latestConversation)
                                    <a class="name" href="{{ route('admin.conversations.show', $p->latestConversation) }}">{{ $p->name }}</a>
                                @else
                                    <span class="name">{{ $p->name }}</span>
                                @endif
                                <div class="sub">{{ $p->email }}</div>
                            </td>
                            <td class="sub">{{ $p->organization ?: '—' }}</td>
                            <td>{{ ucfirst($p->kind) }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.people.update', $p) }}">
                                    @csrf
                                    @method('PATCH')
                                    <label class="visually-hidden" for="status-{{ $p->id }}">Status for {{ $p->name }}</label>
                                    <select id="status-{{ $p->id }}" name="status" class="ad-select" data-autosubmit>
                                        @foreach (config("admin.person_statuses.{$p->kind}", []) as $key => $label)
                                            <option value="{{ $key }}" @selected($p->status === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <noscript><button class="ad-btn quiet" type="submit">Save</button></noscript>
                                </form>
                            </td>
                            <td class="sub">{{ $p->source === 'internship_form' ? 'Internship form' : ($p->source === 'contact_form' ? 'Contact form' : '—') }}</td>
                            <td class="sub">{{ $p->saved_at?->format('M j, Y') }}</td>
                            <td><a class="ad-btn quiet" href="{{ route('admin.people.compose', $p) }}" aria-label="Email {{ $p->name }}">Email</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    {{ $people->links('admin.partials.pager') }}
@endsection
