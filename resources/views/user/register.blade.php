@extends('layouts.main2')

@section('title', "Admin Registration")

@section('stylesheets')


@endsection

@section('content')

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        User Admin Registration Screen
      </div>
      <div class="card-body">
        <h5><b>WELCOME TO PDIS.</b></h5>
        <lead>Vivamus magna justo, lacinia eget consectetur sed, convallis at tellus. Nulla quis lorem ut libero malesuada feugiat. Curabitur arcu erat, accumsan id imperdiet et, porttitor at sem. Donec rutrum congue leo eget malesuada. Nulla quis lorem ut libero malesuada feugiat.</lead><br><br>
        <div style="color: #F00; font-size: 12px">* Required Fields</div>
        <hr>
        <form class="form-register">
          <!-- Admin-Registration -->
          <div class="row">
            <div class="col-md-4">
              <label for="email" class="reqMark">Email Address</label>
              <input type="email" class="form-control" id="email" placeholder="Email" required>
              <small>The email address will be the username for logging in to PDIS. Please be sure to use the <b>DepEd email</b>.</small>
            </div> 
          </div>
          <div class="row">
            <div class="col-md-4">
              <label for="password" class="reqMark">Password</label>
              <input type="password" class="form-control" id="password" placeholder="Password" required>
            </div>
            <div class="col-md-4">
              <label for="confirm_password" class="reqMark">Confirm Password</label>
              <input type="password" class="form-control" id="confirm_password" placeholder="Confirm Password" required>
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col">
              <label for="firstname" class="reqMark">First name</label>
              <input type="text" class="form-control" id="firstname" placeholder="First name" required>
            </div>
            <div class="col">
              <label for="middlename" class="reqMark">Middle name</label>
              <input type="text" class="form-control" id="middlename" placeholder="Middle name" required>
            </div>
            <div class="col">
              <label for="lastname" class="reqMark">Last name</label>
              <input type="text" class="form-control" id="lastname" placeholder="Last name" required>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4">
              <label for="sex" class="reqMark">Sex</label>
              <select class="form-control"  id="sex" required style="font-size: 90%;">
                <option value="">Please select...</option>
                <option>Male</option>
                <option>Female</option>
              </select>
            </div>
            <div class="col-md-4">
              <label for="dob" class="reqMark">Date of Birth</label>
              <input type="date" class="form-control" id="dob" max="3000-12-31" min="1000-01-01" required>
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col">
              <label for="mobile" class="reqMark">Mobile</label>
              <input type="text" class="form-control" id="mobile" placeholder="Mobile" required>
            </div>
            <div class="col">
              <label for="tin" class="reqMark">TIN</label>
              <input type="text" class="form-control" id="tin" placeholder="TIN Number" required>
            </div>
            <div class="col">
              <label for="deped_id">DepEd ID:</label>
              <input type="text" class="form-control" id="deped_id" placeholder="DepEd ID" required>
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col">
              <label for="institution" class="reqMark">Institution</label>
              <select class="form-control" id="institution" required style="font-size: 90%;">
                <option value="">Please select...</option>
                <option>DepEd CO</option>
                <option>ABC+ Project</option>
                <option>Deped Region 6 RO</option>
              </select>
            </div>
            <div class="col">
              <label for="position" class="reqMark">Position</label>
              <select class="form-control"  id="position" required style="font-size: 90%;">
                <option value="">Please select...</option>
                <option>Teacher I</option>
                <option>Teacher II</option>
                <option>Teacher III</option>
                <option>Master Teacher I</option>
                <option>Master Teacher II</option>
                <option>Principal I</option>
              </select>
            </div>
            <div class="col">
              <label for="designation" class="reqMark">Designation</label>
              <select class="form-control" id="designation" required style="font-size: 90%;">
                <option value="">Please select...</option>
                <option>School Head</option>
                <option>School Coordinator</option>
                <option>Classroom Teacher</option>
              </select>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4">
              <label for="user_type" class="reqMark">User Type</label>
              <select class="form-control"  id="user_type" required style="font-size: 90%;">
                <option value="">Please select...</option>
                <option>System Administrator</option>
                <option>Program Administrator</option>
                <option>Activity Manager</option>
              </select>
            </div>
          </div>
          <br>
          <button type="button" class="btn btn-primary">Submit</button>
          <a type="button" class="btn btn-secondary" href="ManageUserAdmin">Cancel</a>
        </form>
      </div> <!-- Card-body end -->
    </div> <!-- Card end -->
  </div> <!-- col-md-10 end -->
</div> <!-- row end -->


@endsection

@section('scripts')


@endsection