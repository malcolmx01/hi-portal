@extends('layouts.main')

@section('title', "Project")

@section('stylesheets')

  {!! Html::style('css/dataTables.bootstrap4.min.css') !!}
  {!! Html::style('css/select2.min.css') !!}
  {!! Html::style('css/select2-bootstrap4.min.css') !!}
  {!! Html::style('css/datepicker.min.css') !!}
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
          <li class="breadcrumb-item active" aria-current="page">Project Management</li>
        </ol>
      </nav>
      <div class="card">
        <div class="overlay" id="loader">
          <div class="m-loader mr-4">
            <svg class="m-circular" viewBox="25 25 50 50">
              <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="4" stroke-miterlimit="10"/>
            </svg>
          </div>
          <h3 class="l-text">Loading</h3>
        </div>
        <h5 class="card-header">
          Project Management
          <button class="btn btn-success btn-sm float-right" id="add_project" data-toggle="modal" data-target="#modalAdd"><i class="fas fa-plus"></i> Add Project</button>
        </h5>
        <div class="card-body">
          @if ($errors->any())
            <div class="alert alert-danger" role="alert">
              @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
              @endforeach
            </div>
          @endif
          <div class="message" style="padding: 5px;"></div>

          <table id="data_table" class="table table-striped table-bordered" style="width:100%">
            <thead>
              <tr>
                <th>Short Name</th>
                <th>Name</th>
                <th>Project Start</th>
                <th>Project End</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
           
          </table>
        </div>
      </div>
    </div>
  </div> <!-- end of row -->

  <div class="modal fade" id="modalAdd" tabindex="-1" role="dialog">
       <div class="modal-dialog modal-lg" role="document">
       <div class="modal-content">
          <div class="modal-header">
             <h5 class="modal-title" id="modalTitle">Add Project</h5>
             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
             <span aria-hidden="true">&times;</span>
             </button>
          </div>
          
          <form class="form-register" id="formProject">
            <div class="modal-body">
              @csrf
              <div style="color: #F00; font-size: 12px">* Required Fields</div>
              <br>
              <div class="form-group row required">
                <label for="name" class="col-md-3 col-form-label">Project Name:</label>
                <div class="col-md-9">
                  <input type="text" class="form-control" id="name" name="name" placeholder="Enter project name" required>
                </div>
              </div>
              <div class="form-group row required">
                <label for="short_name" class="col-md-3 col-form-label">Short Name:</label>
                <div class="col-md-9">
                  <input type="text" class="form-control" id="short_name" name="short_name" placeholder="Enter short name" required>
                </div>
              </div>
              <div class="form-group row required">
                <label for="project_code" class="col-md-3 col-form-label">Project Code:</label>
                <div class="col-md-9">
                  <input type="text" class="form-control" id="project_code" name="project_code" placeholder="Enter project code" required>
                </div>
              </div>
              <div class="form-group row">
                <label for="donor" class="col-md-3 col-form-label">Donor:</label>
                <div class="col-md-9">
                  <select class="form-control" id="donor" name="donor_id">
                    <option value="">Select donor</option>
                    @foreach($donors as $donor)
                      <option value="{{ $donor->id }}">{{ $donor->name }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
             <div class="form-group row required">
                <label for="project_area" class="col-md-3 col-form-label">Project Area:</label>
                <div class="col-md-9">
                  <textarea type="text" class="form-control" id="project_area" name="project_area" placeholder="[Province/s], [Region/s], Philippines"> </textarea>
                </div>
              </div>
              <div class="form-group row">
                <label for="partners" class="col-md-3 col-form-label">Implementing Partners <br> (if applicable):</label>
                <div class="col-md-9">
                  <textarea type="text" class="form-control" id="partners" name="partners"> </textarea>
                </div>
              </div>
              <div class="form-group row">
                <label for="target_city" class="col-md-3 col-form-label">Target Municipality/ies or Cities:</label>
                <div class="col-md-9">
                  <textarea type="text" class="form-control" id="target_city" name="target_city"> </textarea>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-md-3 col-form-label">Project Duration:</label>
                <div class="col-md-4">
                  <label for="start_date" class="col-form-label">Start Date</label>
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">
                          <i class="far fa-calendar-alt"></i>
                        </span>
                      </div>
                      <input type="text" id="start_date" name="start_date" class="form-control form-control-1 input-sm from" placeholder="mm/dd/yyyy">
                    </div>
                </div>
                
                <div class="col-md-4" >
                  <label for="end_date" class="col-form-label">End Date</label>
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">
                          <i class="far fa-calendar-alt"></i>
                        </span>
                      </div>
                      <input type="text" id="end_date" name="end_date" class="form-control form-control-1 input-sm to" placeholder="mm/dd/yyyy">
                    </div>
                </div>
              </div>
              <div class="form-group row required">
                <label for="budget_threshold" class="col-md-3 col-form-label">Budget Threshold:</label>
                <div class="col-md-9">
                  <input type="text" class="form-control" id="budget_threshold" name="budget_threshold" placeholder="Enter budget" required>
                </div>
              </div>
              <div class="form-group row required">
                <label for="type" class="col-md-3 col-form-label">Type:</label>
                <div class="col-md-6">
                  <select class="form-control" id="type" name="type" required>
                    <option value="">Select type</option>
                      <option value="1">Development</option>
                      <option value="2">Humanitarian</option>
                      <option value="3">Research or Learning Grant</option>
                  </select>
                </div>
              </div>
              <div class="form-group row required">
                <label for="status" class="col-md-3 col-form-label">Status:</label>
                <div class="col-md-6">
                  <select class="form-control" id="status" name="status" required>
                    <option value="">Select status</option>
                      <option value="ongoing">Ongoing</option>
                      <option value="closed">Closed</option>
                      <option value="cancelled">Cancelled</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="modal-footer">
               <input type="hidden" name="action" id="action" value="Add" />
               <input type="hidden" name="hidden_id" id="hidden_id" />
               <input type="submit" name="action_button" id="action_button" class="btn btn-primary" value="Add" />
               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
          </form>
          
       </div>
       </div>
    </div>

    <div id="confirmModal" class="modal fade" role="dialog">
      <div class="modal-dialog">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Confirmation</h5>
                 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                 <span aria-hidden="true">&times;</span>
                 </button>
              </div>
              <div class="modal-body">
                  <h4 align="center" style="margin:0;">Are you sure you want to remove this data?</h4>
              </div>
              <div class="modal-footer">
                <button type="button" name="ok_button" id="ok_button" class="btn btn-danger">OK</button>
                  <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              </div>
          </div>
      </div>
    </div>

@endsection

@section('scripts')

  {!! Html::script('js/jquery.dataTables.min.js') !!}
  {!! Html::script('js/dataTables.bootstrap4.min.js') !!}
  {!! Html::script('js/ajaxCrud/crud.js') !!}
  {!! Html::script('js/select2.full.min.js') !!}
  {!! Html::script('js/bootstrap-datepicker.min.js') !!}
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
        ajax: '{{ route('project.index') }}',
        "columnDefs": [
          { "width": "100px", "targets": ':last-child' }
        ],
        "order": [[ 2, "desc" ]],
        "lengthMenu": [ 10, 25, 50, 75, 100 ],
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
            data: 'short_name',
            name: 'short_name'
          },
          {
            data: 'name',
            name: 'name'
          },
          { 
            data: 'start_date',
            name: 'start_date'
          },
          { 
            data: 'end_date',
            name: 'end_date'
          },
          { 
            data: 'status',
            name: 'status'
          },
          { data: 'action',
            name: "action",
            orderable: false
          },
        ],
      });


  });

    $('.from').datepicker({
        autoclose: true,
        format: 'mm/dd/yyyy',
        // startDate: new Date()
    }).on('changeDate', function(selected){
        startDate = new Date(selected.date.valueOf());
        startDate.setDate(startDate.getDate(new Date(selected.date.valueOf())));
        $('.to').datepicker('setStartDate', startDate);
    });

    $('.to').datepicker({
        autoclose: true,
        format: 'mm/dd/yyyy'
    }).on('changeDate', function(selected){
        FromEndDate = new Date(selected.date.valueOf());
        FromEndDate.setDate(FromEndDate.getDate(new Date(selected.date.valueOf())));
        $('.from').datepicker('setEndDate', FromEndDate);
    });

  
     $('#add_project').click(function(){
       resetForm();
      $('#hidden_id').val('');
      $('#modalTitle').text('Add Project');
      $('#action_button').val('Add');
      $('#action').val('Add');

      $('#modalAdd').modal('show');
    });

    $(document).on('click', '.edit', function(){
      let id = $(this).attr('id');
      $.ajax({
        url :"/project/"+id+"/edit",
        dataType:"json",
        success:function(data)
        {
          const start_date = new Date(data.result.start_date);
          const end_date = new Date(data.result.end_date);
          const sdate = ((start_date.getMonth() > 8) ? (start_date.getMonth() + 1) : ('0' + (start_date.getMonth() + 1))) + '/' + ((start_date.getDate() > 9) ? start_date.getDate() : ('0' + start_date.getDate())) + '/' + start_date.getFullYear()
          const edate = ((end_date.getMonth() > 8) ? (end_date.getMonth() + 1) : ('0' + (end_date.getMonth() + 1))) + '/' + ((end_date.getDate() > 9) ? end_date.getDate() : ('0' + end_date.getDate())) + '/' + end_date.getFullYear()
          $('#name').val(data.result.name);
          $('#short_name').val(data.result.short_name);
          $('#donor').val(data.result.donor_id);
          $('#project_code').val(data.result.project_code);
          $('#project_area').val(data.result.project_area);
          $('#partners').val(data.result.partners);
          $('#target_city').val(data.result.target_city);
          $('#start_date').val(sdate);
          $('#end_date').val(edate);
          $('#budget_threshold').val(data.result.budget_threshold);
          $('#status').val(data.result.status);
          $('#type').val(data.result.type);
          $('#hidden_id').val(id);
          $('#modalTitle').text('Edit Project');
          $('#action_button').val('Edit');
          $('#action').val('Edit');
          $('#modalAdd').modal('show');
        }
      })
    });


     $(document).on('submit','#formProject', function(e){
      e.preventDefault();
      let id = $('#hidden_id').val(); 
       var action_url = '';

      if($('#action').val() == 'Add')
      {
        action_url = "{{ route('project.store') }}";
        ajaxCreate(action_url, $(this).serialize());
      }

      if($('#action').val() == 'Edit')
      {
        action_url = "{{ route('project.update', ":id") }}";
        action_url = action_url.replace(':id', id);
        ajaxUpdate(action_url, $(this).serialize());

      }

      resetForm();
      $('#modalAdd').modal('hide');
      $('#data_table').DataTable().draw();
     });

     function resetForm(){
      $('#formProject')[0].reset();
     }

    let id_to_delete;

    $(document).on('click', '.delete', function(){
      id_to_delete = $(this).attr('id');
      $('#confirmModal').modal('show');
    });

    $('#ok_button').click(function(){
        action_url = "{{ route('project.destroy', ":id") }}";
        action_url = action_url.replace(':id', id_to_delete);
       ajaxDelete(action_url);
       $('#data_table').DataTable().draw();
    });

     $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });


  </script>
@endsection