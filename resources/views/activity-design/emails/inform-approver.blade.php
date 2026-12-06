@component('mail::message')
Hi {{ $first_name }},

The Activity Design (AD) has been submitted by {{ $activitydesign->full_name }} to the assigned Reviewer(s).

Please feel free to review the AD and provide your comments.

This AD will be available for your <b>APPROVAL after 24 hours</b>, whether or not the assigned Reviewer(s) have completed their review.

@component('mail::table')
    |    Activity Code  |     Activity Title     |
    | ----------------- |:----------------------:|
    |{{$activitydesign->activity_code}}|<div style="width:320px">{{$activitydesign->activity_title}}</div>|
@endcomponent


Please log in to the portal or click the link below to view the AD:<br>
<small>(After 24 hours, you may Approve or Disapprove the AD.)</small>
@component('mail::button', ['url' => $url['approvalURl']])
Take me to the Activity Design
@endcomponent


Please click the button below to view the PDF version of the activity design:
@component('mail::button', ['url' => $url['showUrl']])
View Activity Design PDF version
@endcomponent

If you have any questions or concerns regarding this request, please contact {{ $activitydesign->full_name }}.


Thanks,<br>
HI MEAL Team
@component('mail::subcopy')
    <i>This is an automated message. Please note that this message is being sent automatically and cannot receive replies. If you have any questions or concerns, please contact the MEAL team through the appropriate channels.</i>
@endcomponent

@endcomponent
