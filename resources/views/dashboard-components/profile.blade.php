<!-- Profile Image -->
<div class="card card-primary card-outline">
  <div class="card-body box-profile">
    <div class="text-center">
       @if(auth()->user()->image)
        <img class="profile-user-img img-fluid img-circle" src="{{ url('/storage/admin_photos/'.auth()->user()->image) }}" height="150" width="150" />
      @else
        <img class="profile-user-img img-fluid img-circle" src="{{ url('/assets/default.png') }}" height="150" width="150" />
      @endif
    </div>

    <h3 class="profile-username text-center">{{auth()->user()->fullname}}</h3>

    <p class="text-muted text-center">{{auth()->user()->position}}</p>

    <a href="{{ route('password.request') }}" class="btn btn-outline-primary btn-sm btn-block" target="_blank"><b>Change Password</b></a>
  </div>
  <!-- /.card-body -->
</div>
<!-- /.card -->

<!-- About Me Box -->
<div class="card card-primary card-outline">
  <div class="card-header">
    <h3 class="card-title">Staff Info</h3>
  </div>
  <!-- /.card-header -->
  <div class="card-body">
    <strong><i class="fas fa-envelope mr-1"></i> EMAIL</strong>

    <p class="text-muted">
      {{ auth()->user()->email }}
    </p>

    <hr>

    <strong><i class="fas fa-briefcase mr-1"></i> OFFICE/PROJECT </strong>

    <p class="text-muted">{{ auth()->user()->project->name }}</p>

    <hr>

  </div>
  <!-- /.card-body -->
</div>
<!-- /.card -->