<x-mail::message>
# New Message

You received a new message from **{{ $senderName }}**.

<x-mail::panel>
{{ $bodyText }}
</x-mail::panel>

**From:** {{ $senderEmail }}  
**To:** {{ $receiverEmail }}  
**Subject:** {{ $subjectText }}

Thanks,  
{{ config('app.name') }}
</x-mail::message>
