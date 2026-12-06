@extends('layouts.main')

@section('title', "User Management")

@section('stylesheets')

  {!! Html::style('css/dataTables.bootstrap4.min.css') !!}
  {!! Html::style('css/select2.min.css') !!}
  {!! Html::style('css/select2-bootstrap4.min.css') !!}
  <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css" rel="stylesheet">
  <style type="text/css">
    .dataTables_filter { display: none; }
  </style>
@endsection

@section('content')

  <div class="row">
    <div class="col"><br>
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('user.index') }}">User Management</a></li>
          <li class="breadcrumb-item active" aria-current="page">Search Result</li>
        </ol>
      </nav>
      <!-- Card -->
      <div class="card">
        <h5 class="card-header">
          User Management
          <a class="btn btn-primary btn-sm" href="{{ route('user.template.download') }}" role="button" style="float: right"><i class="fas fa-download"></i> Download Template</a>
          <a class="btn btn-warning btn-sm" href="{{ route('import.user') }}" role="button" style="float: right;margin-right:5px;"><i class="fas fa-upload"></i> Upload User Data</a>
          <a class="btn btn-success btn-sm" href="{{ route('user.create') }}" role="button" style="float: right; margin-right:5px;">+ Create User</a>
        </h5>
        <div class="card-body">
          <form method="post" action="{{ route('user.search') }}">
            @csrf
            <div class="form-group row mb-3">
              <div class="input-group input-group-md col-md-4">
                <input type="text" class="form-control" name="full_text_search_query" placeholder="Search Name or Email" value="{{session('search_query')}}">
                <span class="input-group-append">
                  <button type="submit" class="btn btn-outline-secondary">Search</button>
                </span>
              </div>
            </div>
          </form>
          <br>
          <!-- Table list of admin -->
          <table id="data_table" class="table table-striped table-bordered" style="width:100%">
            <thead>
              <tr>
                <th>Full Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created At</th>
                <th>Action</th>
              </tr>
            </thead>
            
          </table>
        </div> <!-- end of card-body -->
      </div> <!-- end of card -->
    </div> <!-- end of col-md-10 -->
  </div> <!-- end of row -->

@endsection

@section('scripts')

  {!! Html::script('js/jquery.dataTables.min.js') !!}
  {!! Html::script('js/dataTables.bootstrap4.min.js') !!}
  {!! Html::script('js/select2.full.min.js') !!}
  <script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js" defer></script>
  <script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js" defer></script>

  <script type="text/javascript">

    $(document).ready(function() {
        var table = $('#data_table').DataTable({
        processing: true,
        serverSide: true,
        paging: true,
        autoWidth: true,
        ajax: '{{ route('user.result') }}',
        "columnDefs": [
          { "width": "100px", "targets": ':last-child' }
        ],
        "order": [[ 4, "desc" ]],
        "lengthMenu": [ 10, 50, 100, 200, 300 ],
        dom: '<"top"Bf>rt<"bottom"lip><"clear">',
        "searching": true,
        buttons: [{
          extend: 'excel',
          text: 'Export to Excel',
          exportOptions: {
            columns: [0,1,2,3,4]
          }
        },{
          extend: 'pdf',
          text: 'Export to PDF',
          exportOptions: {
            columns: [0,1,2,3,4]
          }
        }],
         columns: [
          {
            data: 'full_name',
            name: 'full_name'
          },
          { 
            data: 'email',
            name: 'email'
          },
          { 
            data: 'roles',
            name: "roles"
          },
          { 
            data: 'created_at',
            name: "created_at"
          },
          { data: 'action',
            name: "action",
            orderable: false
          },
        ],
      });


    });

  </script>
@endsection