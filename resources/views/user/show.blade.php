@extends('layouts.main')

@section('title', "Managed Users")

@section('stylesheets')

  {!! Html::style('css/dataTables.bootstrap4.min.css') !!}

@endsection

@section('content')
  <div class="row">
    <div class="col"><br>
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="ManageUserAdmin">Admin User Management</a> </li>
          <li class="breadcrumb-item active" aria-current="page">Managed Users</li>
        </ol>
      </nav>
      <!-- Card -->
      <div class="card">
        <div class="card-body">
          <form>
            <h4>Juan dela Cruz</h4>
            <p>System Administrator</p>
            <hr>
            <h6>List of users managed by Juan dela Cruz</h6>
            <br>
          </form>
          <!-- Table list of admin -->
          <table id="data_table" class="table table-striped table-bordered" style="width:100%">
            <thead>
              <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Institution</th>
                <th>User Type</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Juan</td>
                <td>dela Cruz</td>
                <td>DepEd CO</td>
                <td>System Administrator</td>
              </tr>
              <tr>
                <td>John</td>
                <td>Doe</td>
                <td>DepEd CO</td>
                <td>Program Administrator</td>
              </tr>
              <tr>
                <td>Jane</td>
                <td>Doe</td>
                <td>DepEd CO</td>
                <td>Activity Manager</td>
              </tr>
            </tbody>
          </table>
          <br>
          <a class="btn btn-secondary" href="ManageUserAdmin">Cancel</a>
        </div> <!-- end of card-body -->
      </div> <!-- end of card -->
    </div> <!-- end of col-md-10 -->
  </div> <!-- end of row -->

@endsection

@section('scripts')

  {!! Html::script('js/jquery.dataTables.min.js') !!}
  {!! Html::script('js/dataTables.bootstrap4.min.js') !!}

  <script type="text/javascript">

    $(document).ready(function() {
          $('#data_table').DataTable();
      } );

  </script>
@endsection