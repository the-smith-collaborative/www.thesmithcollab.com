<x-mail::message>
# New contact form message

**Name:** {{ $submission->name }}
**Email:** {{ $submission->email }}
**Organization:** {{ $submission->organization ?: 'Not given' }}
**Where they're starting:** {{ $submission->stage ?: 'Not given' }}
**Budget:** {{ $submission->budget ?: 'Not given' }}

**What they'd like help with:**

{{ $submission->message }}

Reply to this email to answer {{ $submission->name }} directly.
</x-mail::message>
