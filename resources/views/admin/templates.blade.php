@extends('admin.layouts.app')

@section('title', 'Reply templates')

@section('content')
    <div class="ad-head">
        <div>
            <h1>Reply templates</h1>
            <p>Pick one from the reply box on any message. {first_name} becomes the person's first name, and you can edit the text before sending. To change these, edit <code>config/admin.php</code>.</p>
        </div>
    </div>

    @foreach (['contact' => 'Contact messages', 'internship' => 'Internship applications'] as $type => $heading)
        <h2 style="font-size:18px;margin:28px 0 12px">{{ $heading }}</h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:14px">
            @foreach (config("admin.templates.$type") as $name => $body)
                <section class="ad-card">
                    <h3 style="margin:0 0 8px;font-size:15px">{{ $name }}</h3>
                    <p class="ad-msg-body" style="font-size:14px;color:#3F3D3A">{{ $body }}</p>
                </section>
            @endforeach
        </div>
    @endforeach
@endsection
