@component('mail::message')

{{ $commenter }}
<small>{{ date('F j, Y, g:i a', strtotime($date)) }} <i>(Additional comments)</i></small>

{!! $comments !!}


@component('mail::button', ['url' => $url])
Take me to the Activity Design
@endcomponent


@component('mail::subcopy')
    <i>This is an automated message. Please note that this message is being sent automatically and cannot receive replies. If you have any questions or concerns, please contact the MEAL team through the appropriate channels.</i>
@endcomponent

@endcomponent
