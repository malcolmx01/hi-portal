@extends('layouts.main')

@section('title', "Role")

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
          <li class="breadcrumb-item active" aria-current="page">Role Management</li>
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
          Role Management
          <button class="btn btn-success btn-sm float-right" id="add_role" data-toggle="modal" data-target="#modalAdd"><i class="fas fa-plus"></i> Add Role</button>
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
                  <th>Name</th>
                  <th>Display Name</th>
                  <th>Permission</th>
                  <th>Created At</th>
                  <th>Action</th>
              </tr>
            </thead>
           
          </table>
        </div>
      </div>
    </div>
  </div> <!-- end of row -->

  <div class="modal fade" id="modalAdd" tabindex="-1" role="dialog">
       <div class="modal-dialog modal-md" role="document">
       <div class="modal-content">
          <div class="modal-header">
             <h5 class="modal-title" id="modalTitle">Add Role</h5>
             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
             <span aria-hidden="true">&times;</span>
             </button>
          </div>
          
          <form class="form-register" id="formRole">
            <div class="modal-body">
              @csrf
              <div style="color: #F00; font-size: 12px">* Required Fields</div>
              <br>
              <div class="form-group row required">
                <label for="name" class="col-md-3 col-form-label">Role Name:</label>
                <div class="col-md-9">
                  <input type="text" class="form-control" id="name" name="name" placeholder="Enter role name" required>
                </div>
              </div>
              <div class="form-group row required">
                <label for="display_name" class="col-md-3 col-form-label">Display Name:</label>
                <div class="col-md-9">
                  <input type="text" class="form-control" id="display_name" name="display_name" placeholder="Enter display name" required>
                </div>
              </div>
              <div class="form-group row">
                <label for="description" class="col-md-3 col-form-label">Description:</label>
                <div class="col-md-9">
                  <input type="text" class="form-control" id="description" name="description" placeholder="Enter description">
                </div>
              </div>
              <div class="form-group row required">
                <label for="permission" class="col-md-3 col-form-label">Permission:</label>
                <div class="col-md-9">
                  <select class="form-control" id="permission" name="permission[]" multiple="multiple" required>
                    @foreach ($permissions as $permission)
                    <option value="{{ $permission->id }}">{{ $permission->name }}</option>
                    @endforeach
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
        ajax: '{{ route('role.index') }}',
        "columnDefs": [
          { "width": "100px", "targets": ':last-child' }
        ],
        "order": [[ 3, "desc" ]],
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
            data: 'name',
            name: 'name'
          },
          { 
            data: 'display_name',
            name: 'display_name'
          },
          { 
            data: 'permission',
            name: 'permission'
          },
          { 
            data: 'created_at',
            name: 'created_at'
          },
          { data: 'action',
            name: "action",
            orderable: false
          },
        ],
      });


      $('#permission').select2({
        theme: 'bootstrap4',
        placeholder: 'Select permission'
      });

  });

     $('#add_role').click(function(){
       resetForm();
      $('#hidden_id').val('');
      $('#modalTitle').text('Add Role');
      $('#action_button').val('Add');
      $('#action').val('Add');

      $('#modalAdd').modal('show');
    });

    $(document).on('click', '.edit', function(){
      let id = $(this).attr('id');
      $.ajax({
        url :"/role/"+id+"/edit",
        dataType:"json",
        success:function(data)
        {
          $('#name').val(data.result.name);
          $('#display_name').val(data.result.display_name);
          $('#description').val(data.result.description);
          $('#permission').val(data.permission);
          $("#permission").trigger("change");
          $('#hidden_id').val(id);
          $('#modalTitle').text('Edit Role');
          $('#action_button').val('Edit');
          $('#action').val('Edit');
          $('#modalAdd').modal('show');
        }
      })
    });


     $(document).on('submit','#formRole', function(e){
      e.preventDefault();
      let id = $('#hidden_id').val(); 
       var action_url = '';

      if($('#action').val() == 'Add')
      {
        action_url = "{{ route('role.store') }}";
        ajaxCreate(action_url, $(this).serialize());
      }

      if($('#action').val() == 'Edit')
      {
        action_url = "{{ route('role.update', ":id") }}";
        action_url = action_url.replace(':id', id);
        ajaxUpdate(action_url, $(this).serialize());

      }

      resetForm();
      $('#modalAdd').modal('hide');
      $('#data_table').DataTable().draw();
     });

     function resetForm(){
      $('#formRole')[0].reset();
      $("#permission").prop("selected", false);
      $("#permission").trigger("change");
     }

    let id_to_delete;

    $(document).on('click', '.delete', function(){
      id_to_delete = $(this).attr('id');
      $('#confirmModal').modal('show');
    });

    $('#ok_button').click(function(){
        action_url = "{{ route('role.destroy', ":id") }}";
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