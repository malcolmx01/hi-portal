@component('mail::message')
Hi {{ $full_name }},

@if($activitydesign->status!='active')
The Activity Design has been submitted by {{ $activitydesign->full_name }}. You have been tagged as a contributor and can now add your input to the design.
@else
The Activity Design has been recalled by the requester - {{ $activitydesign->full_name }}. No further action is required at this point.
@endif

@component('mail::table')
    |    Activity Code  |     Activity Title     |
    | ----------------- |:----------------------:|
    |{{$activitydesign->activity_code}}|<div style="width:320px">{{$activitydesign->activity_title}}</div>|
@endcomponent

@if($activitydesign->status!='active')
Please log in to the portal to provide your input on the activity design.
@component('mail::button', ['url' => $url['approvalURl']])
Take me to the Activity Design
@endcomponent

Please click the button below to view the PDF version of the activity design:
@component('mail::button', ['url' => $url['showUrl']])
View Activity Design
@endcomponent

If you have any questions or concerns regarding this request, please contact {{ $activitydesign->full_name }}.

@endif


Thanks,<br>
HI MEAL Team
@component('mail::subcopy')
    <i>This is an automated message. Please note that this message is being sent automatically and cannot receive replies. If you have any questions or concerns, please contact the MEAL team through the appropriate channels.</i>
@endcomponent

@endcomponent
