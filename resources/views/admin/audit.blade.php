@extends('admin.layouts.app')

@section('title', 'Audit log')

@section('content')
    <div class="ad-head"><div><h1>Audit log</h1><p>Administrative actions, recorded without conversation content or recipient addresses.</p></div></div>
    <div class="ad-table-wrap">
        @if ($audits->isEmpty())
            <p class="ad-empty">No administrative events recorded yet.</p>
        @else
            <table class="ad-table">
                <thead><tr><th scope="col">When</th><th scope="col">Actor</th><th scope="col">Action</th><th scope="col">Record</th><th scope="col">Program</th></tr></thead>
                <tbody>
                    @foreach ($audits as $audit)
                        <tr>
                            <td>{{ $audit->created_at->timezone('America/New_York')->format('M j, Y g:i A') }}</td>
                            <td>{{ $audit->actor?->name ?? 'Former staff' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $audit->event)) }}</td>
                            <td>{{ $audit->entity_type }} {{ $audit->entity_id ?? '—' }}</td>
                            <td>{{ $audit->program_id ?? 'All' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    {{ $audits->links('admin.partials.pager') }}
@endsection
