@foreach($role->permissions as $permission)
 <p class="badge badge-primary">{{$permission->name}}</p>
@endforeach