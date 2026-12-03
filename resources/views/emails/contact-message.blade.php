<x-mail::message>
# Hello Kiki, you have a new message from your portfolio

Someone has sent you a message through the contact form on your portfolio website. Here are the details:

<x-mail::panel>
**From:** {{ $contactMessage->name }}

**Email address:** [{{ $contactMessage->email }}](mailto:{{ $contactMessage->email }})

**Subject:** {{ $contactMessage->subject }}

**Received:** {{ $contactMessage->created_at?->format('M j, Y, H:i') ?? now()->format('M j, Y, H:i') }}
</x-mail::panel>

### Message
{{ $contactMessage->message }}

<x-mail::button :url="'mailto:'.$contactMessage->email">
Reply to {{ $contactMessage->name }}
</x-mail::button>

You can also reply directly to this email.

Best,<br>
**Kikii Portfolio Notifications**
</x-mail::message>
