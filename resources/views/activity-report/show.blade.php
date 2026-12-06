@extends('layouts.main')

@section('title', "Hi Activity Report")

@section('stylesheets')

  {!! Html::style('css/datepicker.min.css') !!}
  {!! Html::style('css/select2.min.css') !!}
  {!! Html::style('css/select2-bootstrap4.min.css') !!}
  <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
  {!! Html::style('css/jquery.steps.css') !!}
  {!! Html::style('plugins/daterangepicker/daterangepicker.css') !!}
  {!! Html::style('css/workflow.css') !!}


  <style type="text/css">
    .select2-selection__rendered {
    line-height: 61px !important;
    }
    .select2-container .select2-selection--single {
        height:65px !important;
    }
    .select2-selection__arrow {
        display:none !important;
    }

    .portal-wrapper {
        margin: 0 auto;
        margin-top: 2%;
    }

    a[href="#cancel"], #cancel-btn {
       background-color: #5a6268 !important;
    }

    ul[role="tablist"] {
        width: 100% !important;
    }

    #steps-uid-0-t-0, #steps-uid-0-t-1, #steps-uid-0-t-2, #steps-uid-0-t-3, #steps-uid-0-t-4, #steps-uid-0-t-5, #steps-uid-0-t-6, #steps-uid-0-t-7, #steps-uid-0-t-8, #steps-uid-0-t-9, #steps-uid-0-t-10 {
      font-size: 15px;
    }

    .steps {
      width: 20% !important;
    }

    .wizard > .content {
      width: 75% !important;
    }

    .wizard > .content > .body {
      padding: 0;
    }

    a[href="#finish"],#top-finish-btn {
     background-color: #0077c8 !important;
    }

    .wizard > .steps > ul > li[role="tab"] > a > span.number {
        display: none !important;
    }

   .wizard > .steps > ul > li > a > span.number {
        display: none !important;;
    }


    a[href="#previous"] {
     display: none !important;
    }

    a[href="#next"] {
     display: none !important;
    }

    .note-editable ul{
      list-style: disc !important;
      list-style-position: inside !important;
    }

    .note-editable ol {
      list-style: decimal !important;
      list-style-position: inside !important;
    }

   .note-editor.note-frame.fullscreen {
      background-color: white;
    }

  </style>

@endsection

@section('breadcrumb')
@endsection


@section('content')
  <div class="row">
    <div class="col">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Activity Report</li>
        </ol>
      </nav>
      <div class="card">
        <div class="card-header">
          <h5>Activity Report
          </h5>
        </div>
        <div class="card-body">
          <form class="form-register" method="post" id="formReview" action="{{ route('activity-report.approval') }}">
            @csrf
            <input type="hidden" name="activityreport_id" value="{{ $activityreport->id }}">
            <input type="hidden" name="status" id="status" value="">
            <div class="overlay" id="loader">
              <div class="m-loader mr-4">
                <svg class="m-circular" viewBox="25 25 50 50">
                  <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="4" stroke-miterlimit="10"/>
                </svg>
              </div>
              <h3 class="l-text">Loading...</h3>
            </div>
            @if($activityreport->status!='active')
              <div class="row">
                <div class="col-sm-4 offset-sm-2">
                  <div class="info-box bg-light">
                    <div class="info-box-content">
                      <span class="info-box-text text-center text-muted">Reviewer</span>
                      <span class="info-box-number text-center mb-0 {{$activityreport->reviewed_date ? 'text-success' : 'text-danger'  }}">{!! $activityreport->reviewed_date ? '<i class="fas fa-check"></i>' :'<i class="fas fa-times"></i>' !!}</span>
                    </div>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="info-box bg-light">
                    <div class="info-box-content">
                      <span class="info-box-text text-center text-muted">Activity Report Approver</span>
                      <span class="info-box-number text-center mb-0 {{$activityreport->approved_date ? 'text-success' : 'text-danger'  }}">{!! $activityreport->approved_date ? '<i class="fas fa-check"></i>' :'<i class="fas fa-times"></i>' !!}</span>
                    </div>
                  </div>
                </div>
              </div>
            @endif
            <div class="form-group row mt-2 mb-0">
              @if(auth()->user()->hasPermission('review-activity-report|all-access') && $activityreport->status=='pending')
                <div class="col-md-2 offset-md-5">
                  <button type="button" class="btn btn-block btn-outline-success" id="reviewed">Reviewed</button>
                </div>
              @endif
              @if(auth()->user()->hasPermission('approve-activity-report|all-access') && $activityreport->status=='reviewed')
                <div class="col-2 offset-md-4">
                  <button type="button" class="btn btn-block btn-outline-primary" id="approved">Approved</button>
                </div>
                <div class="col-2">
                  <button type="button" class="btn btn-block btn-outline-danger" id="disapproved">Disapproved</button>
                </div>
              @endif
            </div>
          </form>
          <hr>
          @include('activity-report.contribute-vertical')
        </div> <!-- Card Body -->
        @if($activityreport->status!='active')
          <hr>
          <div class="row">
            <div class="col-md-8 offset-md-2 form-group">
              <div class="message" style="padding: 5px;"></div>
              <form id="formComment" action="{{ route('activity-report.comment', $activityreport) }}" method="POST">
                @csrf
                <textarea class="form-control" name="comment" rows="4" style="height: 107px;" required></textarea>
                <button type="submit" class="btn btn-sm bg-gradient-info float-left mt-2" id="addCommentBtn"><i class="far fa-paper-plane"></i> Send Comment</button>
              </form>
            </div>
          </div>
          <div class="container">
            <div class="row">
              <div class="col-md-10 offset-md-1 form-group">
                <ul class="timeline" id="commentList">
                  @foreach ($activityreport->actions()->orderBy('id','DESC')->get() as $action)
                    <li class="timeline-item bg-white rounded ml-3 p-4 shadow">
                        <div class="timeline-arrow"></div>
                        <p class="mb-0">
                          @if($action->action=='comment')
                            <i class="fas fa-comments"></i> {{ ucfirst($action->action) }}
                          @elseif($action->action=='updated')
                            <i class="fas fa-edit"></i> {{ ucfirst($action->action) }}
                          @elseif($action->action=='reviewed')
                            <i class="fas fa-check-double"></i> {{ ucfirst($action->action) }}
                          @elseif($action->action!='pending' && $action->action!='revision')
                            <i class="fas {{ $action->action=='recalled' ? 'fa-undo' : 'fa-thumbs-up' }}"></i> {{ ucfirst(str_replace("-", " ", $action->action)) }}
                          @else
                            <i class="fas {{ $action->action=='pending' ? 'fa-paper-plane' : 'fa-edit' }}"></i> {{ $action->action=='pending' ? "Submitted" : 'Revised' }}
                          @endif
                        </p>
                        <span class="small text-gray">by {{ $action->user_id == auth()->user()->id ? "You" : $action->user->full_name }}</span>&nbsp;<small class="small text-gray float-right"><i class="far fa-clock"></i> {{ $action->date->diffForHumans() }}</small>
                        <p class="mt-2"> {!! strip_tags($action->comment) !!} </p>
                    </li>
                  @endforeach
                </ul><!-- End -->
              </div>
            </div>
          </div>
        @endif
      </div> <!-- Card end -->
    </div>
  </div>

  <div id="confirmModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Confirm Submission</h5>
               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
               </button>
            </div>
            <div class="modal-body">
              Are you sure you want to submit this form?
            </div>
            <div class="modal-footer">
              <div class="row">
                <div class="col">
                   <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
                <div class="col">
                  <button type="button" id="SubmitBtn" class="btn btn-success" data-dismiss="modal">Submit</button>
                </div>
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
  {!! Html::script('js/additional-methods.js') !!}
  {!! Html::script('js/custom.js') !!}
  {!! Html::script('js/moment.min.js') !!}
  {!! Html::script('plugins/daterangepicker/daterangepicker.js') !!}
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.13.4/jquery.mask.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
  {!! Html::script('js/tempusdominus-bootstrap-4.min.js') !!}
  {!! Html::script('js/ajaxGet/event-getv2.js') !!}
  {!! Html::script('js/dynamicDropdown.js') !!}
  <script>

  let CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

$(document).ready(function(){

  $('#reviewed').click(function(){
    $('#status').val('reviewed');
    $('#confirmModal').modal('show');
  });

  $('#approved').click(function(){
    $('#status').val('approved');
    $('#confirmModal').modal('show');
  });

  $('#disapproved').click(function(){
    $('#status').val('disapproved');
    $('#confirmModal').modal('show');
  });

  $(document).on('submit','#formComment', function(e){
    e.preventDefault();
    addComment('{{ route('activity-report.comment', $activityreport) }}', $(this).serialize());
    $("#formComment")[0].reset();
  });

  $('#SubmitBtn').click(function(){
     $('#formReview').submit();
     $('.l-text').html('Submitting...');
     $('#loader').css("visibility", "visible");
  });



    let female = 0;
    let male = 0;
    let totalPax = 0;
    let activity = "";
    let form = $("#storeData");

    jQuery.validator.setDefaults({
  
      ignore: ":hidden, [contenteditable='true']:not([name])"
    });

    $(function () {
      // Summernote
      $('.textarea').summernote({
        callbacks: {
          onPaste: function (e) {
            console.log('pasted');
              var bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData).getData('Text');

              e.preventDefault();

             document.execCommand( 'insertText', false, bufferText );
          }
        }
      })
    })


  form.validate({
      errorPlacement: function errorPlacement(error, element) { element.after(error); },
      rules: {
        rationale: {
          required: true
        },
        objectives: {
          required: true
        },
        actual_output: {
          required: true
        },

      },
      messages: {

      }

  });

  form.children("div").steps({
      headerTag: "h3",
      bodyTag: "section",
      transitionEffect: "slideLeft",
      stepsOrientation: "vertical",
      enableAllSteps: true,
      showFinishButtonAlways: true,
      enableCancelButton: true,
      enableKeyNavigation: false,
      labels: 
        {
            finish: "Save Changes",
        },
      onStepChanging: function (event, currentIndex, newIndex)
      {
        if (currentIndex > newIndex)
        {
            return true;
    
        }

        form.validate().settings.ignore = ":disabled,:hidden";

        if(form.valid()) {
           window.scrollTo({
            top: 0,
            left: 0,
            behavior: "smooth"
          });
        }
        
        return form.valid();
      },
      onCanceled: function (event) {

        window.location.href = "{{ route('activity-report.index') }}";  
        
      },
      onFinishing: function (event, currentIndex)
      {
          form.validate().settings.ignore = ":disabled,:hidden";
          return form.valid();
      },
      onFinished: function (event, currentIndex)
      {

       $('#confirmFormModal').modal('show');
        
      }
  });

    $('#expense').mask("#,##0.00", {
      translation: {
          '.': {
              pattern: /[.]/,
              fallback: '.'
          },
      },
      reverse: true
    });


    $('#ReviseBtn').click(function(){
      $('#action').val('revise');
      submitForm(form,'Saving...');
               
    });


    $('.daterange').daterangepicker();

    $('#sub_ir').select2({
      theme: 'bootstrap4',
      placeholder: 'Select sub-IR',
    });

    $('#project-output').select2({
        theme: 'bootstrap4',
        placeholder: 'Select output',
        multiple: true,
    });

    $('#project-activity').select2({
        theme: 'bootstrap4',
        placeholder: 'Select activity',
        multiple: true,
    });


    $('#employee_id').change(function(){

      let email = $(this).find('option:selected').data('email')
      $("#email").val(email);

        activity = $(this).val();

        if(activity > '900')
        {
          $('.fullNameDiv').show();
        } else {
          $('.fullNameDiv').hide();
        }

        if(activity == '999')
        {
          $('.paxDiv').hide();
        } else {
          $('.paxDiv').show();
        }

    });


      $('.activityType').change(function(){
      let activityType = $(this).val();
      if(activityType==1){
        $('.activityDetailDiv').hide();
        $('#selectActivityTitle').show();
      } else {
        $('#selectActivityTitle').hide();
        $('.activityDetailDiv').show();
      }
      

      });

     $('#project').change(function(){
      let project = $(this).val();
      dropdown('/activity-design/project-outputs/',project,'project-output');

      });

     $('#project-output').change(function(){
      let output = $(this).val();
      dropdown('/activity-design/project-activities/',output,'project-activity');

      });


     $(document).on('change','.calculate-pax', function(e){
      let pax_no = $(this).data('item_no');
      female = $('#female'+pax_no).val();
      male = $('#male'+pax_no).val();
      totalPax = parseInt(female) + parseInt(male);
        $('#total_pax'+pax_no).val(totalPax);
     });

     $(document).on('click','#addExpectedPax', function(e){
      e.preventDefault();
      let attributes = {'itemName': 'expectedPax','counter': $("#expectedPaxCounter").val()};
      addRow('{{ route('actual-pax.form') }}',attributes);
    });


    $(document).on('click','#addChallenges', function(e){
      e.preventDefault();
      let attributes = {'itemName': 'challenges','counter': $("#challengesCounter").val()};
      addRow('{{ route('challenges.form') }}',attributes);

    });


    $(document).on('click','#addPhoto', function(e){
      e.preventDefault();
      let attributes = {'itemName': 'photo','counter': $("#photoCounter").val()};
      addRow('{{ route('photo.form') }}',attributes);

    });


    $(document).on('click','#addAnnex', function(e){
      e.preventDefault();
      let attributes = {'itemName': 'annex','counter': $("#annexCounter").val()};
      addRow('{{ route('annex.form') }}',attributes);

    });

    $(document).on('click','.btnClose', function(e){
      if(confirm('Are you sure you want to remove this row?')) {
        let attribute = $(this).val();
        $('#'+attribute).remove();
      };
    });


  });
    
    function resetForm(form) {
      let counter = $('#'+form+'Counter').val();
      $('#'+form+'Form')[0].reset();
      $('#'+form+'Counter').val(counter);
      $('#'+form+'ActionBtn').val('Add');
    }


    function submitForm(form,text) {
      toggleFinshiButton();
      $('.l-text').html(text);
      $('#loader').css("visibility", "visible");
      form.submit();

    }


    function toggleFinshiButton()
    {
        let button = $("#storeData").find('a[href="#finish"]');
            button.attr("href", '#finish-disabled');
            button.parent().addClass("disabled");
    }




</script>
  
@endsection