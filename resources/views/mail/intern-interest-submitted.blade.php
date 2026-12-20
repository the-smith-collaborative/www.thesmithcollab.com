<x-mail::message>
# New internship interest

**Name:** {{ $interest->name }}
**Email:** {{ $interest->email }}
**School or program:** {{ $interest->school ?: 'Not given' }}
**Portfolio or LinkedIn:** {{ $interest->link ?: 'Not given' }}
**Interested in:** {{ $interest->areas ? implode(', ', $interest->areas) : 'Not given' }}
**Availability:** {{ $interest->availability ?: 'Not given' }}

**About them:**

{{ $interest->about }}

Reply to this email to answer {{ $interest->name }} directly.
</x-mail::message>
