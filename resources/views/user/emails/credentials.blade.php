@component('mail::message')
Hi {{ $name }},

Welcome to HI Philippines Portal!

Your account information:

@component('mail::panel')
Username: {{$username}}

Temporary Password: {{$password}}
@endcomponent

We hope to see you soon on the portal.<br>
{{ config('app.url') }}

Thanks,<br>
HI MEAL Team
@component('mail::subcopy')
    <i>This is an automated message. Please note that this message is being sent automatically and cannot receive replies. If you have any questions or concerns, please contact the MEAL team through the appropriate channels.</i>
@endcomponent

@endcomponent
