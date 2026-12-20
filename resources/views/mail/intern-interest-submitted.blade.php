<x-mail::message>
# New internship interest

@if (($interest->program_id ?? 1) !== 1)
**Program/project:** { $interest->program->name }

A new submission has been saved. Review the information and reply from the private staff inbox.
@else

**Name:** {{ $interest->name }}
**Email:** {{ $interest->email }}
**School or program:** {{ $interest->school ?: 'Not given' }}
**Portfolio or LinkedIn:** {{ $interest->link ?: 'Not given' }}
**Interested in:** {{ $interest->areas ? implode(', ', $interest->areas) : 'Not given' }}
**Availability:** {{ $interest->availability ?: 'Not given' }}

**About them:**

{{ $interest->about }}

Reply to this email to answer {{ $interest->name }} directly.
@endif

@if ($interest->conversation)
<x-mail::button :url="route('admin.conversations.show', $interest->conversation)">
Open staff conversation
</x-mail::button>
@endif
</x-mail::message>
