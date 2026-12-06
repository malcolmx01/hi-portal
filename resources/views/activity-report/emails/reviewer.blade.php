@component('mail::message')
Hi {{ $full_name }},

@if($activityreport->status!='active')
The Activity Report has been submitted by {{ $activityreport->full_name }} to you for review and comments.
@else
The Activity Report has been recalled by the requester - {{ $activityreport->full_name }}. No further action is required at this point.
@endif

@component('mail::table')
    |    Activity Code  |     Activity Title     |
    | ----------------- |:----------------------:|
    |{{$activityreport->activity_code}}|<div style="width:320px">{{$activityreport->activity_title}}</div>|
@endcomponent

@if($activityreport->status!='active')
Please login to the portal to share your comments and endorse the activity report for approval.
@component('mail::button', ['url' => $url['approvalURl']])
Login to HI Portal
@endcomponent

Please click the button below to view the PDF version of the activity report:
@component('mail::button', ['url' => $url['showUrl']])
View Activity Report
@endcomponent

If you have any questions or concerns regarding this request, please contact the {{ $activityreport->full_name }}.

@endif


Thanks,<br>
HI MEAL Team
@component('mail::subcopy')
    <i>This is an automated message. Please note that this message is being sent automatically and cannot receive replies. If you have any questions or concerns, please contact the MEAL team through the appropriate channels.</i>
@endcomponent

@endcomponent
