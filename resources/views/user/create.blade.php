@extends('layouts.main')

@section('title', "Create New User")

@section('stylesheets')
  {!! Html::style('css/select2.min.css') !!}
  {!! Html::style('css/select2-bootstrap4.min.css') !!}
  {!! Html::style('css/icheck-bootstrap.min.css') !!}

@endsection
@section('content')

  <div class="row">
    <div class="col"><br>
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('user.index') }}">User Management</a></li>
          <li class="breadcrumb-item active" aria-current="page">Create User</li>
        </ol>
      </nav>
      <div class="card">
        <h5 class="card-header">
          Create User
        </h5>
        <div class="card-body">
          @if ($errors->any())
            <div class="alert alert-danger" role="alert">
              @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
              @endforeach
            </div>
          @endif
          <form class="form-register" method="post" action="{{ route('user.store') }}">
            @csrf
            <div class="row">
              <div class="col">
                <label for="firstname" class="reqMark">First name</label>
                <input type="text" class="form-control" id="firstname" name="first_name" value="{{old('first_name')}}"  placeholder="First name" required>
              </div>
              <div class="col">
                <label for="middlename">Middle name</label>
                <input type="text" class="form-control" id="middlename" name="middle_name" value="{{old('middle_name')}}" placeholder="Middle name" >
              </div>
              <div class="col">
                <label for="lastname" class="reqMark">Last name</label>
                <input type="text" class="form-control" id="lastname" name="last_name" value="{{old('last_name')}}" placeholder="Last name" required>
              </div>
              <div class="col-md-2">
                <label for="ext_name">Ext. name</label>
                <input type="text" class="form-control" id="ext_name" name="extension_name" value="{{old('extension_name')}}" placeholder="Sr., Jr., III">
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-md-4">
                <label for="email" class="reqMark">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" value="{{old('email')}}" placeholder="Email" required>
              </div> 
              <div class="col-md-4">
                  <label for="password" class="reqMark">Password</label>
                  <div class="input-group">
                  <input type="password" value="{{old('password')}}" class="form-control" id="password" name="password" placeholder="Password" data-toggle="password">
                  <div class="input-group-append">
                    <div class="input-group-text">
                      <span class="fa fa-eye"></span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <a type="button" id="generate" value="Generate" onClick="generatePass();" tabindex="2"><img src="{{ asset('assets/auto_pass_icon.png') }}" height="20px" style="margin-right: 5px;"></a>
                <small for="generate">Click button to auto-generate password</small>
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-md-4">
                <label for="project" class="reqMark">Project:</label>
                <select class="form-control"  id="project" name="project_id">
                  <option value="">Select project</option>
                  @foreach($projects as $project)
                  <option value="{{ $project->id }}">{{ $project->short_name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
               <label for="position" class="reqMark">Position</label>
                <input type="text" class="form-control" id="position" name="position" value="{{old('position')}}"  placeholder="Enter position title" required>
              </div>
              <div class="col-md-4">
                <label for="supervisor">Supervisor:</label>
                <select class="form-control"  id="supervisor" name="supervisor">
                  <option value="">Select supervisor</option>
                  @foreach($supervisors as $supervisor)
                  <option value="{{ $supervisor->id }}">{{ $supervisor->fullname }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="row mt-4">
              <div class="col-md-4">
                <label for="role" class="reqMark">User Type:</label>
                <select class="form-control"  id="role" name="role[]">
                  <option value="">Select role</option>
                  @foreach($roles as $role)
                  <option value="{{ $role->id }}">{{ $role->display_name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-2">
                <div class="form-group">
                  <div class="icheck-primary d-inline">
                    <input type="checkbox" id="checkboxPrimary0" name="issupervisor" value="1">
                    <label for="checkboxPrimary0">
                      Budget Holder
                    </label><br>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <div class="icheck-primary d-inline">
                    <input type="checkbox" id="checkboxPrimary1" name="notify_user" value="1" checked>
                    <label for="checkboxPrimary1">
                      Send Email Notification
                    </label><br>
                    <span class="bg-warning"><b>Important Note:</b> This will send an email notification containing the user credentials.</span>
                  </div>
                </div>
              </div>
            </div>
            <br>
            <button type="submit" class="btn btn-primary">Submit</button>
            <a type="button" class="btn btn-secondary" href="{{ route('user.index') }}">Cancel</a>
          </form>
        </div> <!-- Card Body -->
      </div>
    </div>
  </div> <!-- end of row -->

@endsection

@section('scripts')
  {!! Html::script('js/select2.full.min.js') !!}
  {!! Html::script('js/custom.js') !!}
  {!! Html::script('js/bootstrap-show-password.min.js') !!}

  <script>

    $(document).ready(function(){

      document.getElementById("password").value = randomPassword();
    });
   
    function generatePass() {
      
        document.getElementById("password").value = randomPassword(); 
    } 

    function randomPassword() { 
        var length = 8;
        var string1 = "abcdefghijklmnopqrstuvwxyz"; //to upper 
        var numeric = '0123456789';
        var punctuation = '!@#$%&';
        var password = "";
        var character = "";
        while( password.length<length ) {
            entity1 = Math.ceil(string1.length * Math.random()*Math.random());
            entity2 = Math.ceil(numeric.length * Math.random()*Math.random());
            entity3 = Math.ceil(punctuation.length * Math.random()*Math.random());
            hold = string1.charAt( entity1 );
            hold = (password.length%2==0)?(hold.toUpperCase()):(hold);
            character += hold;
            character += numeric.charAt( entity2 );
            character += punctuation.charAt( entity3 );
            character += string1.charAt( entity1 );
            password = character;
        }
        password=password.split('').sort(function(){return 0.5-Math.random()}).join('');
        return password.substr(0,length);
    }

    
  </script>

@endsection