@extends('admin.layouts.app')

@section('title', 'Programs & projects')

@section('content')
    <div class="ad-head"><div><h1>Programs &amp; projects</h1><p>Manage intake links and staff access. Administrators can see every program; other staff can see General and assigned programs.</p></div></div>

    <div class="ad-cols">
        <section class="ad-thread" aria-label="Existing programs">
            @foreach ($programs as $program)
                <section class="ad-card">
                    <h2>{{ $program->name }} <span class="pill">{{ $program->is_active ? 'Active' : 'Archived' }}</span></h2>
                    @if ($program->slug === 'general')
                        <p class="ad-hint">Default intake, available to all approved staff. Existing website forms use General.</p>
                        <p><a href="{{ route('contact') }}">Contact form</a> &middot; <a href="{{ route('internship') }}">Internship form</a></p>
                    @else
                        @if ($program->is_active)
                            <div class="ad-btn-row" style="margin-bottom:12px">
                                @if ($program->contact_enabled)<a class="ad-btn quiet" href="{{ route('program.contact', ['program' => $program->slug]) }}" target="_blank" rel="noopener">Contact form</a>@endif
                                @if ($program->internship_enabled)<a class="ad-btn quiet" href="{{ route('program.internship', ['program' => $program->slug]) }}" target="_blank" rel="noopener">Internship form</a>@endif
                            </div>
                        @endif
                        <form method="POST" action="{{ route('admin.programs.update', $program) }}" style="display:grid;gap:10px">
                            @csrf
                            @method('PATCH')
                            <label>Name <input class="ad-select" name="name" value="{{ $program->name }}" required maxlength="120" style="width:100%"></label>
                            <label>Type <select class="ad-select" name="kind"><option value="program" @selected($program->kind === 'program')>Program</option><option value="project" @selected($program->kind === 'project')>Project</option></select></label>
                            <label><input type="checkbox" name="is_active" value="1" @checked($program->is_active)> Active (uncheck to archive intake; history is preserved)</label>
                            <label><input type="checkbox" name="contact_enabled" value="1" @checked($program->contact_enabled)> Enable contact form</label>
                            <label><input type="checkbox" name="internship_enabled" value="1" @checked($program->internship_enabled)> Enable internship form</label>
                            <fieldset style="border:1px solid #E6E3DE;padding:10px"><legend>Staff access</legend>
                                @foreach ($approvedStaff as $email)
                                    <label style="display:block"><input type="checkbox" name="staff[]" value="{{ $email }}" @checked(($assignments[$program->id] ?? collect())->contains('email', $email))> {{ $email }}</label>
                                @endforeach
                            </fieldset>
                            <div><button class="ad-btn quiet" type="submit">Save changes</button></div>
                        </form>
                    @endif
                </section>
            @endforeach
        </section>

        <aside class="ad-aside">
            <section class="ad-card">
                <h2>Create program or project</h2>
                <form method="POST" action="{{ route('admin.programs.store') }}" style="display:grid;gap:12px">
                    @csrf
                    <label>Name <input class="ad-select" name="name" required maxlength="120" value="{{ old('name') }}" style="width:100%"></label>
                    <label>URL slug <input class="ad-select" name="slug" required maxlength="120" value="{{ old('slug') }}" pattern="[a-z0-9]+(-[a-z0-9]+)*" placeholder="summer-program" style="width:100%"><span class="ad-hint">Lowercase letters, numbers and hyphens; cannot be changed after creation.</span></label>
                    <label>Type <select class="ad-select" name="kind"><option value="program">Program</option><option value="project">Project</option></select></label>
                    <label><input name="contact_enabled" type="checkbox" value="1" checked> Enable contact form</label>
                    <label><input name="internship_enabled" type="checkbox" value="1"> Enable internship form</label>
                    <fieldset style="border:1px solid #E6E3DE;padding:10px"><legend>Staff access</legend>
                        @foreach ($approvedStaff as $email)
                            <label style="display:block"><input name="staff[]" type="checkbox" value="{{ $email }}"> {{ $email }}</label>
                        @endforeach
                    </fieldset>
                    <button class="ad-btn primary" type="submit">Create</button>
                </form>
            </section>
        </aside>
    </div>
@endsection
