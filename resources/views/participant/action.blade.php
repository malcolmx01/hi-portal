<div class="btn-group btn-group-sm">
    @if($participant->project_id==auth()->user()->project_id || auth()->user()->hasRole('meal-manager|meal-officer|superadministrator'))
        <a class="btn btn-warning" href="{{ route('participant.edit', $participant->id) }}"><i class="fas fa-edit"></i></a>
    @endif
    @permission('delete-participant|all-access')
        @if($participant->activities->count()==0)
            <a href="{{ route('participant.destroy', $participant) }}" data-toggle="tooltip" data-placement="left" title="Remove" onclick="event.preventDefault();if(confirm('Are you sure you want to remove this participant?')){document.getElementById('participant-delform-{{ $participant->id }}').submit();}" class="btn btn-danger"><i class="fas fa-trash"></i></a>
           <form id="participant-delform-{{ $participant->id }}" action="{{ route('participant.destroy', $participant) }}" method="POST" style="display: none;"><input type="hidden" name="_method" value="delete" />@csrf</form>
        @endif
    @endpermission
</div>

