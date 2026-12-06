@component('mail::message')
Hi {{ $first_name }},

The Activity Design has been submitted by {{ $activitydesign->full_name }} for approval. The total budget amount is ₱{{ getFormattedNumber($activitydesign->budget) }}.

@component('mail::table')
    |    Activity Code  |     Activity Title     |
    | ----------------- |:----------------------:|
    |{{$activitydesign->activity_code}}|<div style="width:320px">{{$activitydesign->activity_title}}</div>|
@endcomponent

Please login to the portal to approve or disapprove.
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
