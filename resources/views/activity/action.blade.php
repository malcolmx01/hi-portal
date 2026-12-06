<div class="btn-group btn-group-sm">
  @if($activity->user_id==auth()->user()->id || auth()->user()->hasPermission('all-access'))
    <a class="btn btn-warning" type="button" href="{{ route('activity.edit', Hashids::encode($activity->id)) }}"><i class="fas fa-edit"></i></span></a>
  @endif

  <a class="btn btn-info" href="{{route('activity.registration.index', Hashids::encode($activity->id))}}">
    <i class="fas fa-users"></i>
  </a>

  @if((auth()->user()->hasPermission('delete-activity') && $activity->participants->count()==0) || auth()->user()->hasPermission('all-access'))
    <a class="btn {{ $activity->participants->count()==0 ? 'btn-danger' : 'btn-warning' }}" href="{{ route('activity.destroy', $activity) }}" data-toggle="tooltip" data-placement="left" title="Remove" onclick="event.preventDefault();if(confirm('Are you sure you want to remove this activity?')){document.getElementById('activity-delform-{{ $activity->id }}').submit();}"><i class="fas fa-trash"></i></a>
    <form id="activity-delform-{{ $activity->id }}" action="{{ route('activity.destroy', $activity) }}" method="POST" style="display: none;"><input type="hidden" name="_method" value="delete" />@csrf</form>
  @endif
  
</div>