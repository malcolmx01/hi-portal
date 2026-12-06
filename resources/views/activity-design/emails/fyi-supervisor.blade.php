@component('mail::message')
Hi {{ $first_name }},

Please be informed that the Activity Design submitted by {{ $activitydesign->full_name }}, as endorsed by {{ $activitydesign->sups_full_name }}, is now forwarded to the Budget Approver for approval. The total budget amount is ₱{{ getFormattedNumber($activitydesign->budget) }}.

@component('mail::table')
    |    Activity Code  |     Activity Title     |
    | ----------------- |:----------------------:|
    |{{$activitydesign->activity_code}}|<div style="width:320px">{{$activitydesign->activity_title}}</div>|
@endcomponent

@if($activitydesign->status!='active')
Please click the button below to view the PDF version of the activity design:
@component('mail::button', ['url' => $url['showUrl']])
View Activity Design PDF version
@endcomponent

If you have any questions or concerns regarding this request, please contact {{ $activitydesign->sups_full_name }}.

@endif


Thanks,<br>
HI MEAL Team
@component('mail::subcopy')
    <i>This is an automated message. Please note that this message is being sent automatically and cannot receive replies. If you have any questions or concerns, please contact the MEAL team through the appropriate channels.</i>
@endcomponent

@endcomponent
