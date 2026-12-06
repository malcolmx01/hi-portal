@extends('layouts.main')

@section('title', "Activity Designs")

@section('stylesheets')

  {!! Html::style('css/dataTables.bootstrap4.min.css') !!}
  {!! Html::style('css/select2.min.css') !!}
  {!! Html::style('css/select2-bootstrap4.min.css') !!}
  <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css" rel="stylesheet">
  <style type="text/css">

  </style>
@endsection

@section('content')
  <div class="row">
    <div class="col"><br>
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Activity Designs</li>
        </ol>
      </nav>
      <!-- Card -->
      <div class="card">
        <h5 class="card-header">
          Activity Designs
          @if(auth()->user()->hasPermission('create-activity-design|all-access'))
            <a class="btn btn-success btn-sm float-right mr-1" href="{{ route('activity-design.create') }}" role="button"><i class="fas fa-plus"></i> Create Activity Design</a>
          @endif
        </h5>
        <div class="card-body">
          <div class="overlay" id="loader">
            <div class="m-loader mr-4">
              <svg class="m-circular" viewBox="25 25 50 50">
                <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="4" stroke-miterlimit="10"/>
              </svg>
            </div>
            <h3 class="l-text">Loading...</h3>
          </div>
          <br>
          <table id="data_table" class="table table-striped table-bordered" style="width:100%">
            <thead>
              <tr>
                <th>Activity Code</th>
                <th>Activity Title</th>
                <th>Date/s</th>
                <th>Project</th>
                <th>Activity Manager</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
          </table>
        </div> <!-- end of card-body -->
      </div> <!-- end of card -->
    </div><!-- end of col-md-10 -->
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
  {!! Html::script('js/custom.js') !!}

  <script type="text/javascript">

    $(document).ready(function() {

      var table = $('#data_table').DataTable({
        processing: true,
        serverSide: true,
        paging: true,
        autoWidth: true,
        ajax: '{{ route('activity-design.index') }}',
        "columnDefs": [
          { "width": "100px", "targets": ':last-child' }
        ],
        "order": [],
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
            data: 'activity_code',
            name: 'activity_code'
          },
          {
            data: 'activity_title',
            name: 'activity_title'
          },
          {
            data: 'dates',
            name: 'dates'
          },
          { 
            data: 'project',
            name: 'project'
          },
          { 
            data: 'full_name',
            name: 'full_name'
          },
          { 
            data: 'status',
            name: 'status',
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