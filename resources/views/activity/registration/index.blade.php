@extends('layouts.main')

@section('title', $activity->activity_title)

@section('stylesheets')
  {!! Html::style('css/dataTables.bootstrap4.min.css') !!}
  {!! Html::style('css/select2.min.css') !!}
  {!! Html::style('css/select2-bootstrap4.min.css') !!}
  {!! Html::style('css/bootstrap-toggle.min.css') !!}
  <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css" rel="stylesheet">

@endsection

@section('content')
  <div class="row">
    <div class="col">
      <div id="message" style="padding: 5px;"></div>
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('activity.index') }}">Activity Management</a>
          <li class="breadcrumb-item active" aria-current="page">Activity Registration</li>
        </ol>
      </nav>
      <!-- Card -->
      <div class="card">
        <div class="overlay" id="loader">
          <div class="m-loader mr-4">
            <svg class="m-circular" viewBox="25 25 50 50">
              <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="4" stroke-miterlimit="10"/>
            </svg>
          </div>
          <h3 class="l-text" id="loader-text">Loading...</h3>
        </div>
        <h5 class="card-header">
          Activity Registration ({{$activity->activity_title}})
          <span><a href="{{ route('activity.index') }}" class="btn btn-secondary btn-sm float-right mr-1"><i class="fas fa-chevron-circle-left"></i> Return to My Activities</a></span>
        </h5>
        <div class="card-body">
           @include('activity.registration.action-panel')
          <hr>
          <div class="form-group row">
            <div class="col-md-10 offset-md-1 table-responsive">
              <table id="data_table" class="table table-striped table-bordered">
                <thead>
                  <tr>
                    <th>No.</th>
                    <th>PUID</th>
                    <th>Name</th>
                    <th>Sex</th>
                    <th>Location</th>
                    <th>Office</th>
                    <th>Designation</th>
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
  {!! Html::script('js/bootstrap-toggle.min.js') !!}
  {!! Html::script('js/select2.full.min.js') !!}
  <script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js" defer></script>
  <script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js" defer></script>
  {!! Html::script('js/dynamicDropdown.js') !!}

  <script type="text/javascript">


  $(document).ready(function() {
    new ClipboardJS('#copyUrl');
    new ClipboardJS('#copyUrl1');
    var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

      $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });

    var table = $('#data_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('activity.registration.index', Hashids::encode($activity->id)) }}',
        "columnDefs": [
          { "width": "150px", "targets": ':last-child' }
        ],
        "order": [[ 0, "asc" ]],
        "lengthMenu": [ 25, 50, 75, 100 ],
        dom: '<"top"Bf>rt<"bottom"lip><"clear">',
        buttons: [{
          extend: 'excel',
          text: 'Export to Excel',
          exportOptions: {
            columns: 'th:not(:last-child)'
          }
        },{
          extend: 'pdf',
          text: 'Export to PDF',
          exportOptions: {
            columns: 'th:not(:last-child)'
          }
        }],
         columns: [
          {
            data: 'DT_RowIndex',
            name: 'DT_RowIndex'
          },
          {
            data: 'puid',
            name: 'puid'
          },
          {
            data: 'full_name',
            name: 'full_name'
          },
          {
            data: 'sex',
            name: 'sex'
          },
          {
            data: 'location',
            name: 'location'
          },
          {
            data: 'office',
            name: 'office'
          },
          {
            data: 'designation',
            name: "designation"
          },
          { data: 'action',
            name: "action",
            orderable: false
          },
        ],
      });

    $('#participant').select2({
        theme: 'bootstrap4',
        placeholder: 'Select participant name',
    });

    $('#addParticipant').select2({
        theme: 'bootstrap4',
        placeholder: 'SEARCH FIRST NAME AND LAST NAME',
        ajax: {
          url: "{{route('activity.registration.search')}}",
          type: "post",
          dataType: 'json',
          delay: 250,
          data: function (params) {
          return {
          _token: CSRF_TOKEN,
          q: params.term, // search term
          page: params.page
        };
      },
        processResults: function (response, params) {

        params.page = params.page || 1;

        return {
          results: response.data,
          pagination: {
          more: (params.page * 100) < response.total_count
        }
        };
      },
      cache: true,
      },
      minimumInputLength: 2,
    });


    $('select[id="region"]').on('change', function() {
      let region = $(this).val();
      dropdown('/participant/provinces/get',region,'province');
    });

    $('select[id="province"]').on('change', function() {
      let province = $(this).val();
      dropdown('/participant/cities/get',province,'city');
    });

    $('select[id="city"]').on('change', function() {
      let region = $(this).val();
      dropdown('/participant/barangays/get/',region,'barangay');
    });


  });

  </script>
@endsection
