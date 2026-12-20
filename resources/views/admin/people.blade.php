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
                <label for="people-program" class="visually-hidden">Program or project</label>
                <select name="program" id="people-program" class="ad-select" data-autosubmit>
                    <option value="">All programs</option>
                    @foreach ($programs as $choice)
                        <option value="{{ $choice->slug }}" @selected($program?->id === $choice->id)>{{ $choice->name }}</option>
                    @endforeach
                </select>
                <noscript><button type="submit" class="ad-btn quiet">Filter</button></noscript>
                <label class="ad-search">
                    <span class="visually-hidden">Search people</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search by name, email or organization">
                </label>
            </form>
            @if (auth()->user()->isAdministrator())
            <a class="ad-btn quiet" href="{{ route('admin.people.export', array_filter(['kind' => $kind, 'q' => $search ?: null, 'program' => $program?->slug])) }}">Export CSV</a>
            @endif
        </div>
    </div>

    <nav class="ad-tabs" aria-label="Filter people">
        <a class="ad-tab" href="{{ route('admin.people', array_filter(['q' => $search ?: null, 'program' => $program?->slug])) }}" @if (! $kind) aria-current="page" @endif>All ({{ $allCount }})</a>
        <a class="ad-tab" href="{{ route('admin.people', array_filter(['kind' => 'customer', 'q' => $search ?: null, 'program' => $program?->slug])) }}" @if ($kind === 'customer') aria-current="page" @endif>Customers ({{ $counts['customer'] ?? 0 }})</a>
        <a class="ad-tab" href="{{ route('admin.people', array_filter(['kind' => 'intern', 'q' => $search ?: null, 'program' => $program?->slug])) }}" @if ($kind === 'intern') aria-current="page" @endif>Interns ({{ $counts['intern'] ?? 0 }})</a>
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
                                <div class="sub">{{ $p->email }} &middot; {{ $p->program->name }}</div>
                            </td>
                            <td class="sub">{{ $p->organization ?: '—' }}</td>
                            <td>{{ $p->roles->pluck('kind')->map(fn ($value) => ucfirst($value))->join(', ') }}</td>
                            <td>
                                @foreach ($p->roles as $role)
                                    <form method="POST" action="{{ route('admin.people.update', $p) }}" style="margin-bottom:6px">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="kind" value="{{ $role->kind }}">
                                        <label class="ad-hint" for="status-{{ $p->id }}-{{ $role->kind }}">{{ ucfirst($role->kind) }}</label>
                                        <select id="status-{{ $p->id }}-{{ $role->kind }}" name="status" class="ad-select" data-autosubmit>
                                            @foreach (config("admin.person_statuses.{$role->kind}", []) as $key => $label)
                                                <option value="{{ $key }}" @selected($role->status === $key)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <noscript><button class="ad-btn quiet" type="submit">Save</button></noscript>
                                    </form>
                                @endforeach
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
