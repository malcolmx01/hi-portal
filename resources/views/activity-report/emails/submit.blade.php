@component('mail::message')
Hi {{ $full_name }},

{{ $status }}

@component('mail::table')
    |    Activity Code  |     Activity Title     |
    | ----------------- |:----------------------:|
    |{{$activityreport->activity_code}}|<div style="width:320px">{{$activityreport->activity_title}}</div>|
@endcomponent

{{ $activityreport->status=='active' ? "Click the button below to edit your activity report:" : "Click the button below to view the PDF version:" }}
@component('mail::button', ['url' => $url['url']])
{{ $activityreport->status=='active' ? "Edit Activity Report" : "View PDF" }}
@endcomponent

@if($activityreport->status=='pending')

Click the button below to recall your submitted activity report:
@component('mail::button', ['url' => $url['recall']])
Recall
@endcomponent

Please note that you can only recall your activity report if it has not yet been approved by the approver.

@endif

Thanks,<br>
HI MEAL Team
@component('mail::subcopy')
    <i>This is an automated message. Please note that this message is being sent automatically and cannot receive replies. If you have any questions or concerns, please contact the MEAL team through the appropriate channels.</i>
@endcomponent

@endcomponent
