@foreach($user->roles as $role)
<p class="badge badge-primary">{{$role->display_name}}</p>
@endforeach