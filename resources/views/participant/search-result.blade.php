@extends('layouts.main')

@section('title', "Participant Management")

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
          <li class="breadcrumb-item active" aria-current="page">Participant Management</li>
        </ol>
      </nav>
      <!-- Card -->
      <div class="card">
        <h5 class="card-header">
          Participant Management
          @permission('create-participants|all-access')
            <a class="btn btn-success btn-sm float-right" href="{{ route('participant.create') }}" role="button"><i class="fas fa-plus"></i> Create Participant</a>
          @endpermission
        </h5>
        <div class="card-body">
          <form method="post" action="{{ route('participant.search') }}">
            @csrf
            <div class="form-group row">
              <div class="input-group input-group-md col-md-6 offset-md-3">
                <input type="text" class="form-control" name="full_text_search_query" placeholder="Search First Name or Last Name">
                <span class="input-group-append">
                  <button type="submit" class="btn btn-outline-primary">Search</button>
                </span>
              </div>
            </div>
          </form>
          <br>
          <table id="data_table" class="table table-striped table-bordered" style="width:100%">
            <thead>
              <tr>
                <th>Full Name</th>
                <th>PUID</th>
                <th>Gender</th>
                <th>Region</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($participants as $participant)
                <tr>
                  <td>{{ $participant->full_name }}</td>
                  <td>{{ $participant->puid }}</td>
                  <td>{{ $participant->gender }}</td>
                  <td>{{ $participant->region->short_name }}</td>
                  <td>
                    @include('participant.action')
                  </td>
                </tr>
              @endforeach
            </tbody>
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

      {{-- var table = $('#data_table').DataTable({
        processing: true,
        serverSide: true,
        paging: true,
        autoWidth: true,
        ajax: '{{ route('participant.result') }}',
        "columnDefs": [
          { "width": "100px", "targets": ':last-child' }
        ],
        "order": [[ 0, "asc" ]],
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
            data: 'puid',
            name: 'puid'
          },
          { 
            data: 'gender',
            name: 'gender'
          },
          { 
            data: 'project',
            name: 'project'
          },
          { data: 'action',
            name: 'action',
            orderable: false
          },
        ],
      }); --}}

      var table = $('#data_table').DataTable({
        paging: true,
        autoWidth: true,
        "columnDefs": [
          { "width": "100px", "targets": ':last-child' }
        ],
        "order": [[ 0, "asc" ]],
        "lengthMenu": [ 10, 50, 100, 200, 300 ],
        dom: '<"top"Bf>rt<"bottom"lip><"clear">',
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
      });

    });

  </script>
@endsection