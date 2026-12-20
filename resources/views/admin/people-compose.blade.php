@extends('admin.layouts.app')

@section('title', 'New email')

@section('content')
    <a class="ad-back" href="{{ route('admin.people') }}">&larr; Back to People</a>
    <div class="ad-head" style="margin-top:12px">
        <div><h1>New email</h1><p>Start a new conversation with {{ $person->name }}.</p></div>
    </div>

    <form method="POST" action="{{ route('admin.people.send-email', $person) }}" class="ad-card ad-email-form" data-send-form>
        @csrf
        <input type="hidden" name="send_token" value="{{ \Illuminate\Support\Str::uuid() }}">
        <dl class="ad-dl">
            <dt>From</dt><dd>{{ config('services.microsoft.mailbox') }}</dd>
            <dt>Program</dt><dd>{{ $person->program->name }}</dd>
            <dt>To</dt><dd>{{ $person->name }} &lt;{{ $person->email }}&gt;</dd>
        </dl>

        @if ($logOnly)
            <p class="ad-flash ok" role="status">Local test mode: this email will be logged, not delivered.</p>
        @endif

        <label for="email-subject">Subject</label>
        <input class="ad-select" id="email-subject" name="subject" type="text" maxlength="200" value="{{ old('subject') }}" required @error('subject') aria-invalid="true" aria-describedby="subject-error" @enderror>
        @error('subject')<p id="subject-error" class="ad-field-error">{{ $message }}</p>@enderror

        <label for="email-body">Message</label>
        <textarea id="email-body" name="body" class="ad-select" rows="10" required maxlength="10000" @error('body') aria-invalid="true" aria-describedby="body-error" @enderror>{{ old('body') }}</textarea>
        @error('body')<p id="body-error" class="ad-field-error">{{ $message }}</p>@enderror

        <div class="ad-btn-row">
            <button type="submit" class="ad-btn primary" data-confirm="Send this email to {{ $person->email }}?">Send email</button>
            <a href="{{ route('admin.people') }}" class="ad-btn quiet">Cancel</a>
        </div>
    </form>
@endsection
