
<div class="d-inline-block">
    <a class="btn btn-danger" href="#" data-toggle="tooltip" data-placement="left" title="Remove" onclick="event.preventDefault();if(confirm('Are you sure you want to remove this participant?')){document.getElementById('activity-delform-{{ $participant->id }}').submit();}"><i class="fas fa-trash"></i></a>
    <form id="activity-delform-{{ $participant->id }}" action="{{ route('activity.participant.delete') }}" method="POST" style="display: none;"><input type="hidden" name="id" value="{{ $participant->id.'_'.$activity->id }}" />@csrf</form>
</div>


