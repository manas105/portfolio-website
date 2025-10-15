@component('mail::layout')
{{-- Header --}}
@slot('header')
@component('mail::header', ['url' => config('app.url')])
{{ config('app.name') }}
@endcomponent
@endslot

# New Contact Form Submission

**Name:** {{ $message->name }}

**Email:** {{ $message->email }}

**Subject:** {{ $message->subject }}

**Message:**
{{ $message->message }}

---

This email was sent from the contact form on your portfolio website.

{{-- Footer --}}
@slot('footer')
@component('mail::footer')
© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
@endcomponent
@endslot
@endcomponent
