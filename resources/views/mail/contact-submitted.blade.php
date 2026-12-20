<x-mail::message>
# New contact form message

@if (($submission->program_id ?? 1) !== 1)
**Program/project:** { $submission->program->name }

A new submission has been saved. Review the information and reply from the private staff inbox.
@else

**Name:** {{ $submission->name }}
**Email:** {{ $submission->email }}
**Organization:** {{ $submission->organization ?: 'Not given' }}
**Where they're starting:** {{ $submission->stage ?: 'Not given' }}
**Budget:** {{ $submission->budget ?: 'Not given' }}

**What they'd like help with:**

{{ $submission->message }}

Reply to this email to answer {{ $submission->name }} directly.
@endif

@if ($submission->conversation)
<x-mail::button :url="route('admin.conversations.show', $submission->conversation)">
Open staff conversation
</x-mail::button>
@endif
</x-mail::message>
