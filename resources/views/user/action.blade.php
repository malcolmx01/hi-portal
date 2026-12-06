  <div class="btn-group btn-group-sm">

    @if($user->trashed())
      <a href="{{ route('user.restore', $user->id) }}" data-toggle="tooltip" data-placement="left" title="Restore" onclick="event.preventDefault();if(confirm('Are you sure you want to restore this user?')){document.getElementById('user-resform-{{ $user->id }}').submit();}" class="btn btn-warning"><i class="fas fa-undo"></i></a>
      <form id="user-resform-{{ $user->id }}" action="{{ route('user.restore', $user->id) }}" method="POST" style="display: none;">@csrf</form>
    @endif

    @if(!$user->trashed())
      <a class="btn btn-warning" href="{{ route('user.edit', Hashids::encode($user->id)) }}"><i class="fas fa-edit"></i></a>
    @endif

    <a href="{{ route('user.destroy', $user->id) }}" data-toggle="tooltip" data-placement="left" title="Delete" onclick="event.preventDefault();if(confirm('Are you sure you want to remove this user?')){document.getElementById('user-delform-{{ $user->id }}').submit();}" class="btn btn-danger"><i class="fas fa-trash"></i></a>
    <form id="user-delform-{{ $user->id }}" action="{{ route('user.destroy', $user->id) }}" method="POST" style="display: none;"><input type="hidden" name="_method" value="delete" />@csrf</form>

  </div>