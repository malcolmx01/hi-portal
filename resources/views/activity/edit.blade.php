@extends('layouts.main')

@section('title', "Edit Activity")

@section('stylesheets')
  
  {!! Html::style('css/datepicker.min.css') !!}
  {!! Html::style('css/select2.min.css') !!}
  {!! Html::style('css/select2-bootstrap4.min.css') !!}
  {!! Html::style('css/jquery.steps.css') !!}

  <style type="text/css">
    a[href="#cancel"] {
       background-color: #5a6268 !important;
    }

    ul[role="tablist"] {
      display: none;
    }

    a[href="#finish"] {
     background-color: #0077c8 !important;
    }

    a[href="#previous"] {
     display: none !important;
    }

  </style>

@endsection

@section('content')

  <div class="row">
    <div class="col"><br>
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('activity.index') }}">Activity Management</a>
          <li class="breadcrumb-item active" aria-current="page">Edit Activity</li>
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
          Edit Activity
        </h5>
        <div class="card-body">
          <div style="color: #F00; font-size: 12px">* Required Fields</div>
          <br>
          <div class="container">
            <form id="storeEvent" action="{{ route('activity.update', Hashids::encode($activity->id)) }}" method="post">
              @csrf
              @method('PUT')
              <div>
                <h3>ACTIVITY DETAILS</h3>
                <section>
                    <div class="form-group row required">
                      <label for="modality" class="col-md-2 col-form-label">Project</label>
                      <div class="col-md-6">
                        <select required class="form-control"  id="activity" name="activity_id" disabled>
                          <option value="">Select project</option>
                         @foreach ($projects as $project)
                             <option value="{{ $project->id }}" {{ $activity->project_id==$project->id ? ' selected' : '' }}>{{$project->name}}</option>
                          @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="form-group row required">
                      <label for="activity_title" class="col-md-2 col-form-label">Activity Name</label>
                      <div class="col-md-6">
                        <input required type="text" name="activity_title" class="form-control" value="{{ $activity->activity_title }}" disabled>
                      </div>
                    </div>
                    <div class="form-group row required">
                      <label for="start_date" class="col-md-2 col-form-label">Start Date:</label>
                      <div class="col-md-6">
                        <input type="text" id="start_date" name="start_date" class="form-control form-control-1 input-sm from" placeholder="mm/dd/yyyy" value="{{ date('m/d/Y', strtotime($activity->start_date)) }}" required>
                      </div>
                    </div>
                    <div class="form-group row required">
                      <label for="end_date" class="col-md-2 col-form-label">End Date:</label>
                      <div class="col-md-6">
                        <input type="text" id="end_date" name="end_date" class="form-control form-control-2 input-sm to" placeholder="mm/dd/yyyy" value="{{ date('m/d/Y', strtotime($activity->end_date)) }}" required>
                      </div>
                    </div>
                    <div class="form-group row required">
                      <label for="location" class="col-md-2 col-form-label">Location/Venue</label>
                      <div class="col-md-6">
                        <input type="text" name="location" class="form-control" value="{{ $activity->location }}" placeholder="Enter venue" required>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="pre_test" class="col-md-2 col-form-label">Pre-test</label>
                      <div class="col-md-6">
                        <input type="url" name="pre_test" class="form-control" value="{{ $activity->pre_test }}" placeholder="Enter pre-test link">
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="post_test" class="col-md-2 col-form-label">Post-test</label>
                      <div class="col-md-6">
                        <input type="url" name="post_test" class="form-control" value="{{ $activity->post_test }}" placeholder="Enter post-test link">
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="tna" class="col-md-2 col-form-label">TNA Link</label>
                      <div class="col-md-6">
                        <input type="url" name="tna" class="form-control" value="{{ $activity->tna }}" placeholder="Enter TNA link">
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="registration" class="col-md-2 col-form-label">Registration Link</label>
                      <div class="col-md-6">
                        <input type="url" name="registration" class="form-control" value="{{ $activity->registration }}" placeholder="Enter Registration link">
                      </div>
                    </div>
                </section>
              </div>
            </form>
          </div>
        </div>
                  
        </div>
      </div>
    </div>


@endsection

@section('scripts')
  
  {!! Html::script('js/bootstrap-datepicker.min.js') !!}
  {!! Html::script('js/select2.full.min.js') !!}
  {!! Html::script('js/jquery.validate.js') !!}
  {!! Html::script('js/jquery.steps.js') !!}

  <script type="text/javascript">
  var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
    $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
  $(document).ready(function(){

    var form = $("#storeEvent");
      form.validate({
          errorPlacement: function errorPlacement(error, element) { element.after(error); },
          messages: {

          }

      });
      form.children("div").steps({
          headerTag: "h3",
          bodyTag: "section",
          transitionEffect: "slideLeft",
          enableCancelButton: true,
          labels: 
          {
              finish: "Save",
          },
          onStepChanging: function (event, currentIndex, newIndex)
          {
              if (currentIndex > newIndex)
                {
                    return true;
            
                }

              form.validate().settings.ignore = ":disabled,:hidden";
              return form.valid();
          },
          onCanceled: function (event) {

            window.location.href = "{{ route('activity.index') }}";  
            
          },
          onFinishing: function (event, currentIndex)
          {
              form.validate().settings.ignore = ":disabled";
              return form.valid();
          },
          onFinished: function (event, currentIndex)
          {
              form.submit();
          }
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

    
});
  </script>

@endsection