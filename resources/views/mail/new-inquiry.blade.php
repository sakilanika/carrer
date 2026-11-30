@php
    // Escape table separators so user input cannot break the markdown table.
    $cell = fn ($value) => str_replace('|', '\|', e($value ?: '—'));
@endphp
<x-mail::message>
# 📬 New project inquiry

**{{ $inquiry->name }}** just sent a message through your portfolio contact form.

<x-mail::table>
| | |
|:--|:--|
| **Name** | {!! $cell($inquiry->name) !!} |
| **Email** | {!! $cell($inquiry->email) !!} |
| **Project type** | {!! $cell($inquiry->project_type) !!} |
| **Budget** | {!! $cell($inquiry->budget) !!} |
| **Received** | {{ $inquiry->created_at->format('M j, Y · g:i A') }} |
</x-mail::table>

<x-mail::panel>
{!! nl2br(e($inquiry->message)) !!}
</x-mail::panel>

<x-mail::button :url="$replyUrl" color="success">
Reply to {{ $inquiry->name }}
</x-mail::button>

[Open this inquiry in your admin panel →]({{ $adminUrl }})

<small>Tip: just hit “Reply” in your email app, as replies go straight to {{ $inquiry->email }}.</small>
</x-mail::message>
