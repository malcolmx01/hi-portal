@extends('layouts.main')

@section('title', "Hi Activity Design")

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

    #steps-uid-0-t-0, #steps-uid-0-t-1, #steps-uid-0-t-2, #steps-uid-0-t-3, #steps-uid-0-t-4, #steps-uid-0-t-5, #steps-uid-0-t-6, #steps-uid-0-t-7, #steps-uid-0-t-8 {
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
          <li class="breadcrumb-item active" aria-current="page">Activity Design</li>
        </ol>
      </nav>
      <div class="card">
        <div class="card-header">
          <h5>Activity Design
            @if(($activitydesign->status=='approved' && $activitydesign->user_id==auth()->user()->id) || auth()->user()->hasPermission('all-access'))
              <a class="btn btn-warning btn-sm float-right createAR" style="margin-right: 150px;" href="{{ route('activity-report.create-report', Hashids::encode($activitydesign->id)) }}" role="button"><i class="fas fa-plus"></i> Create Activity Report</a>
            @endif
            @if($activitydesign->emergency)
              <div class="ribbon-wrapper ribbon-xl">
                <div class="ribbon bg-danger">
                  Emergency Response
                </div>
              </div>
            @endif
          </h5>
        </div>
        <div class="card-body">
          <form class="form-register" method="post" id="formReview" action="{{ route('activity-design.approval') }}">
            @csrf
            <input type="hidden" name="activitydesign_id" value="{{ $activitydesign->id }}">
            <input type="hidden" name="status" id="status" value="">
            <div class="overlay" id="loader">
              <div class="m-loader mr-4">
                <svg class="m-circular" viewBox="25 25 50 50">
                  <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="4" stroke-miterlimit="10"/>
                </svg>
              </div>
              <h3 class="l-text">Loading...</h3>
            </div>
            <hr>
            @if($activitydesign->status!='active')
              <div class="row">
                <div class="col-sm-4">
                  <div class="info-box bg-light">
                    <div class="info-box-content">
                      <span class="info-box-text text-center text-muted">Reviewers</span>
                      <span class="info-box-number text-center mb-0 {{$activitydesign->reviewers->where('status',null)->count()==0 ? 'text-success' : 'text-danger'  }}">{{ $activitydesign->reviewers->where('status','reviewed')->count() ."/".$activitydesign->reviewers->count() }}</span>
                    </div>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="info-box bg-light">
                    <div class="info-box-content">
                      <span class="info-box-text text-center text-muted">Activity Design Approver</span>
                      <span class="info-box-number text-center mb-0 {{$activitydesign->endorsed_date ? 'text-success' : 'text-danger'  }}">{!! $activitydesign->endorsed_date ? '<i class="fas fa-check"></i>' :'<i class="fas fa-times"></i>' !!}</span>
                    </div>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="info-box bg-light">
                    <div class="info-box-content">
                      <span class="info-box-text text-center text-muted">Budget Approver</span>
                      <span class="info-box-number text-center mb-0 {{$activitydesign->approved_date ? 'text-success' : 'text-danger'  }}">{!! $activitydesign->approved_date ? '<i class="fas fa-check"></i>' :'<i class="fas fa-times"></i>' !!}</span>
                    </div>
                  </div>
                </div>
              </div>
            @endif
            <div class="form-group row mt-2 mb-0">
              @if(auth()->user()->hasPermission('review-activity-design|all-access'))
                @if($activitydesign->status=='pending' && $activitydesign->reviewers->where('user_id',auth()->user()->id)->where('status',null)->first())
                  <div class="col-md-2 offset-md-5 mb-2">
                    <button type="button" class="btn btn-block btn-outline-success" id="reviewed">Reviewed</button>
                  </div>
                @endif
              @endif
              @if((auth()->user()->hasPermission('approve-activity-design') && auth()->user()->id==$activitydesign->sups_id ) || auth()->user()->hasPermission('all-access') )
                @if($activitydesign->status=='reviewed' || ($activitydesign->status=='pending' && ($activitydesign->emergency || ($activitydesign->submission_date->diffInDays(\Carbon\Carbon::now()) >= 1) )))
                  <div class="col-2 offset-md-4">
                    <button type="button" class="btn btn-block btn-outline-primary" id="approved">Approve</button>
                  </div>
                  <div class="col-2">
                    <button type="button" class="btn btn-block btn-outline-danger" id="disapproved">Disapprove</button>
                  </div>
                @endif
              @endif
              <?php
                $checkBudgetApprover = (auth()->user()->threshold->budget > $activitydesign->budget) || auth()->user()->hasPermission('approve-budget|all-access');
              ?>
              @if($checkBudgetApprover && $activitydesign->status=='endorsed')
                <div class="col-2 offset-md-4">
                  <button type="button" class="btn btn-block btn-outline-primary" id="budget-approved">Approve</button>
                </div>
                <div class="col-2">
                  <button type="button" class="btn btn-block btn-outline-danger" id="disapproved">Disapprove</button>
                </div>
              @endif
            </div>
          </form>
          <hr>
          @include('activity-design.contribute-vertical')
        </div> <!-- Card Body -->
        @if($activitydesign->status!='active')
          <hr>
          <div class="row">
            <div class="col-md-8 offset-md-2 form-group">
              <div class="message" style="padding: 5px;"></div>
              <form id="formComment" action="{{ route('activity-design.comment', $activitydesign) }}" method="POST">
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
                  @foreach ($activitydesign->actions()->orderBy('id','DESC')->get() as $action)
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

  let budget = {{ $activitydesign->budget ? $activitydesign->budget : "0" }};
  let threshold = {{  $activitydesign->supervisor->threshold->budget ?  $activitydesign->supervisor->threshold->budget : "0" }};
  let status = budget > threshold ? 'endorsed' : 'approved';
  $('#reviewed').click(function(){
    $('#status').val('reviewed');
    $('#confirmModal').modal('show');
  });

  $('#approved').click(function(){
    $('#status').val(status);
    $('#confirmModal').modal('show');
  });

  $('#budget-approved').click(function(){
    $('#status').val('budget-approved');
    $('#confirmModal').modal('show');
  });

  $('#disapproved').click(function(){
    $('#status').val('disapproved');
    $('#confirmModal').modal('show');
  });

  $(document).on('submit','#formComment', function(e){
    e.preventDefault();
    addComment('{{ route('activity-design.comment', $activitydesign) }}', $(this).serialize());
    $("#formComment")[0].reset();
  });

  $('#SubmitBtn').click(function(){
     $('#formReview').submit();
     $('.l-text').html('Submitting...');
     $('#loader').css("visibility", "visible");
  });

  $('.createAR').click(function(){
   $('.l-text').html('Creating Activity Report...');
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

    let parentHeight = $('.textarea').parent().height();
    let parentWidth = $('.textarea').parent().width();
    $('div.note-editable').width(parentWidth);


    form.validate({
        errorPlacement: function errorPlacement(error, element) { element.after(error); },
        rules: {
          rationale: {
            required: true
          },
          objectives: {
            required: true
          },
          expected_output: {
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

          window.location.href = "{{ route('activity-design.index') }}";  
          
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


    $('.budget').mask("#,##0.00", {
      translation: {
          '.': {
              pattern: /[.]/,
              fallback: '.'
          },
      },
      reverse: true
    });

    $('.budgetItems').change(function(){
      let budgetId = $(this).attr('id').split("_")[1];
      let unit_cost = $('#unitcost_'+budgetId).val() > 0 ? $('#unitcost_'+budgetId).val() : 0;
      let qty = $('#qty_'+budgetId).val() > 0 ? $('#qty_'+budgetId).val() : 0;
      let days = $('#days_'+budgetId).val() > 0 ? $('#days_'+budgetId).val() : 0;
      let total = parseFloat(unit_cost*qty*days);

      $('#total'+budgetId).val(total)

    });

    $('.timepicker').datetimepicker({
      format: 'LT'
    })

    $('#SaveBtn').click(function(){
      $('#action').val('save');
      submitForm(form,'Saving...');
               
    });

    $('#ReviseBtn').click(function(){
      $('#action').val('revise');
      submitForm(form,'Saving...');
               
    });

    $('#AddBtn').click(function(){
      $('#action').val('add');
       submitForm(form,'Saving...');
    });

    $('.daterange').daterangepicker({
        autoUpdateInput: false,
        locale: {
            cancelLabel: 'Clear'
        }
    });

    $('.daterange').on('apply.daterangepicker', function(ev, picker) {
      $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
    });

    $('.daterange').on('cancel.daterangepicker', function(ev, picker) {
        $(this).val('');
    });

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

     $('#contributor').select2({
        theme: 'bootstrap4',
        placeholder: 'Select name',
        multiple: true,
    });

    $('#category').select2({
        theme: 'bootstrap4',
        placeholder: 'Select category',
        multiple: true,
    });

    $('#sector').select2({
        theme: 'bootstrap4',
        placeholder: 'Select sector',
        multiple: true,
    });

    $('#activityLevel').change(function(){
      const level = $(this).val();
      if(level=='regional'){
        $('#regionDiv').show();
        $('#cityDiv').hide();
        $('#barangayDiv').hide();
      } else if (level=='city') {
        $('#regionDiv').show()
        $('#cityDiv').show();
        $('#barangayDiv').hide();
      } else if (level=='barangay') {
        $('#regionDiv').show()
        $('#cityDiv').show();
        $('#barangayDiv').show();
      } else {
        $('#regionDiv').hide();
        $('#cityDiv').hide();
        $('#barangayDiv').hide();
      }
      
    });


    $('#project').change(function(){
      let project = $(this).val();
      let project_type = $(this).find(':selected').data('project_type');
      dropdown('/activity-design/project-outputs/',project,'project-output');

      if(project_type<=2) {
        $('.projectLogframe').show();
      } else {
        $('.projectLogframe').hide();
      }

    });

    $('#project-output').change(function(){
      let output = $(this).val();
      dropdown('/activity-design/project-activities/',output,'project-activity');

    });

     {{-- $('#category').change(function(){
      let category = $(this).val();
      dropdown('/activity-design/activity-sectors/',category,'sector');

      }); --}}

    $('select[id="region"]').on('change', function() {
        let region = $(this).val();
        dropdown('/cities/get/',region,'city');
    });

    $('select[id="city"]').on('change', function() {
        let region = $(this).val();
        dropdown('/barangays/get/',region,'barangay');
    });


     $(document).on('change','.calculate-pax', function(e){
      let pax_no = $(this).data('item_no');
      female = $('#female'+pax_no).val();
      male = $('#male'+pax_no).val();
      totalPax = parseInt(female) + parseInt(male);
        $('#total_pax'+pax_no).val(totalPax);
     });

     $(document).on('click','#addExpectedPax', function(e){
      // resetForm('pax');
      e.preventDefault();
      let attributes = {'itemName': 'expectedPax','counter': $("#expectedPaxCounter").val()};
      addRow('{{ route('expected-pax.form') }}',attributes);
    });


    $(document).on('click','#addSubActivity', function(e){
      // resetForm('subactivity');
      e.preventDefault();
      let attributes = {'itemName': 'subActivity','counter': $("#subActivityCounter").val()};
      addRow('{{ route('sub-activity.form') }}',attributes);

    });

    $(document).on('click','#addBudgetItem', function(e){
      e.preventDefault();
      let attributes = {'itemName': 'budgetItems','counter': $("#budgetItemsCounter").val()};
      addRow('{{ route('budget-item.form') }}',attributes);

    });


    $(document).on('click','.btnSubActivityEdit', function(e){
      let arr = ['activity_no','target_date','sub_activity','person_responsible'];
      arr.map((value) => (
      $("#"+value).val($(this).data(value))
      ));
      $('#subactivityActionBtn').val('Edit');
    });


    $(document).on('click','#addMelPlan', function(e){
      e.preventDefault();
      let attributes = {'itemName': 'melplan','counter': $("#melplanCounter").val()};
      addRow('{{ route('melplan.form') }}',attributes);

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