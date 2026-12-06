@extends('layouts.main')

@section('title', "Activity Management")

@section('stylesheets')

  {!! Html::style('css/dataTables.bootstrap4.min.css') !!}
  {!! Html::style('css/select2.min.css') !!}
  {!! Html::style('css/select2-bootstrap4.min.css') !!}
  <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css" rel="stylesheet">

@endsection

@section('content')

  <div class="row">
    <div class="col"><br>
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Activity Management</li>
        </ol>
      </nav>
      <!-- Card -->
      <div class="card">
        <h5 class="card-header">
          Activity Management
          @permission('create-activity|all-access')
            <a class="btn btn-success btn-sm float-right" href="{{ route('activity.create') }}" role="button"><i class="fas fa-plus"></i> Create Activity</a>
          @endpermission
        </h5>
        <div class="card-body">
           <ul class="nav nav-tabs mb-3" id="custom-tabs-three-tab" role="tablist">
            <li class="nav-item">
              <a class="nav-link active" id="custom-tabs-three-ongoing-tab" data-toggle="pill" href="#custom-tabs-three-ongoing" role="tab" aria-controls="custom-tabs-three-ongoing" aria-selected="true">Ongoing</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="custom-tabs-three-upcoming-tab" data-toggle="pill" href="#custom-tabs-three-upcoming" role="tab" aria-controls="custom-tabs-three-upcoming" aria-selected="true">Upcoming</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="custom-tabs-three-previous-tab" data-toggle="pill" href="#custom-tabs-three-previous" role="tab" aria-controls="custom-tabs-three-previous" aria-selected="false">Previous</a>
            </li>
             <li class="nav-item">
              <a class="nav-link" id="custom-tabs-three-postponed-tab" data-toggle="pill" href="#custom-tabs-three-postponed" role="tab" aria-controls="custom-tabs-three-postponed" aria-selected="false">Postponed</a>
            </li>
          </ul>
          <div class="tab-content" id="custom-tabs-three-tabContent">
            <div class="tab-pane fade active show" id="custom-tabs-three-ongoing" role="tabpanel">
              <h3 id="tab-label">Ongoing Activities</h3>
              <table id="data_table" class="table table-striped table-bordered" style="width:100%">
                <thead>
                  <tr>
                    <th>Activity Code</th>
                    <th>Activity Title</th>
                    <th>Project</th>
                    <th>Venue</th>
                    <th>Date</th>
                    <th>Activity Manager</th>
                    <th>Action</th>
                  </tr>
                </thead>
              </table>
            </div>

          </div>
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

  {!! Html::script('js/custom.js') !!}

  <script type="text/javascript">
    var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
      $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });

    $(document).ready(function() {

      let filter = 'ongoing';

      $('#custom-tabs-three-ongoing-tab').on('click', function() {
        filter = 'ongoing';
        $('#data_table').DataTable().draw();
        $('#tab-label').html('Ongoing Activities');

      });

      $('#custom-tabs-three-upcoming-tab').on('click', function() {
        filter = 'upcoming';
        $('#data_table').DataTable().draw();
        $('#tab-label').html('Upcoming Activities');

      });

      $('#custom-tabs-three-previous-tab').on('click', function() {
        filter = 'previous';
        $('#data_table').DataTable().draw();
        $('#tab-label').html('Previous Activities');

      });

       $('#custom-tabs-three-postponed-tab').on('click', function() {
        filter = 'postponed';
        $('#data_table').DataTable().draw();
        $('#tab-label').html('Postponed Activties');

      });


      var table = $('#data_table').DataTable({
        processing: true,
        serverSide: true,
        paging: true,
        autoWidth: false,
        ajax: {
          url: '{{ route('activity.index') }}',
          data: function(d){
           d.filter = filter;
          },
        },
        "columnDefs": [
          { "width": "100px", "targets": ':last-child' }
        ],
        "order": [[ 0, "desc" ]],
        "lengthMenu": [ 5, 10],
        dom: '<"top"Bf>rt<"bottom"lip><"clear">',
        buttons: [{
          extend: 'excel',
          text: 'Export to Excel',
          exportOptions: {
            columns: [0,1,2,3,4,5]
          }
        },{
          extend: 'pdf',
          text: 'Export to PDF',
          exportOptions: {
            columns: [0,1,2,3,4,5]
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
            data: 'project',
            name: 'project'
          },
          { 
            data: 'location',
            name: "location",
          },
          { 
            data: 'date_range',
            name: "date_range",
          },
          { 
            data: 'manager',
            name: 'manager'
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