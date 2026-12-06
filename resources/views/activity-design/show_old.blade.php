@extends('layouts.main')

@section('title', "Hi Activity Design")

@section('stylesheets')

  {!! Html::style('css/datepicker.min.css') !!}
  {!! Html::style('css/select2.min.css') !!}
  {!! Html::style('css/select2-bootstrap4.min.css') !!}
  {!! Html::style('css/jquery.steps.css') !!}
  {!! Html::style('plugins/daterangepicker/daterangepicker.css') !!}
  {!! Html::style('css/summernote-bs4.css') !!}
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

  ul[role="tablist"] {
      display: none;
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
              <a class="btn btn-success btn-sm float-right createAR" style="margin-right: 150px;" href="{{ route('activity-report.create-report', Hashids::encode($activitydesign->id)) }}" role="button"><i class="fas fa-plus"></i> Create Activity Report</a>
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
            <div class="form-group row">
              <div class="col-md-10 offset-md-1">
                <table class="table table-striped table-bordered">
                  @if($activitydesign->status!='active')
                    <tr>
                      <th colspan="2">Submitted By</th>
                      <td colspan="2">{{ mb_strtoupper($activitydesign->full_name, 'UTF-8') }}</td>
                      <th colspan="2">Submission Date</th>
                      <td colspan="2">{{ date('F j, Y', strtotime($activitydesign->submission_date)) }} ({{ $activitydesign->submission_date->diffForHumans() }})</td>
                    </tr>
                  @endif
                  <tr>
                    <th colspan="2">Activity Title</th>
                    <td colspan="2"><a href="{{ route('activity-design.pdf', Hashids::encode($activitydesign->id)) }}" title="View Activity Report" target="_blank"><i class="fas fa-file-pdf"></i> {{ $activitydesign->activity_title }} </a></td>
                    <th colspan="2">Activity Code</th>
                    <td colspan="2">{{ $activitydesign->activity_code }}</td>
                  </tr>
                  <tr>
                    <th colspan="2">Project Name</th>
                    <td colspan="6">{{ $activitydesign->project->name }}</td>
                  </tr>
                  <tr>
                    <th colspan="2">Output/s</th>
                    <td colspan="6">
                      @foreach($activitydesign->projectoutputs as $output)
                        {{ $output->name }}<br>
                      @endforeach
                    </td>
                  </tr>
                  <tr>
                    <th colspan="2">Activity/ies</th>
                    <td colspan="6">
                      @foreach($activitydesign->projectactivities as $activity)
                        {{ $activity->name }}<br>
                      @endforeach
                    </td>
                  </tr>
                  <tr>
                    <th colspan="2">Target Activity Dates</th>
                    <td colspan="2">{{ $activitydesign->alldates }}</td>
                    <th colspan="2">Budget</th>
                    <td colspan="2">{{ getFormattedNumber($activitydesign->budget) }}</td>
                  </tr>
                  <tr>
                    <th colspan="2">Reviewer/s</th>
                    <td colspan="2">
                      @if($activitydesign->pivotreviewers->count() > 0)
                        @foreach($activitydesign->pivotreviewers as $reviewer)
                          {{ mb_strtoupper($reviewer->full_name, 'UTF-8') }}<br>
                        @endforeach
                      @else
                        No Reviewer
                      @endif
                    </td>
                    <th colspan="2" rowspan="2">Contributor/s</th>
                    <td colspan="2" rowspan="2">
                      @if($activitydesign->contributors->count() > 0)
                        @foreach($activitydesign->contributors as $contributor)
                          {{ mb_strtoupper($contributor->full_name, 'UTF-8') }}<br>
                        @endforeach
                      @else
                        No Contributor
                      @endif
                    </td>
                  </tr>
                  <tr>
                    <th colspan="2">Approver</th>
                    <td colspan="2">{{ mb_strtoupper($activitydesign->sups_full_name, 'UTF-8') }}</td>
                  </tr>
                </table>
              </div>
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
                  <div class="col-md-2 offset-md-5">
                    <button type="button" class="btn btn-block btn-success btn-flat" id="reviewed">Reviewed</button>
                  </div>
                @endif
              @endif

              @if(auth()->user()->hasPermission('approve-activity-design|all-access') && ($activitydesign->status=='reviewed' || ($activitydesign->status=='pending' && $activitydesign->emergency)))
                <div class="col-2 offset-md-4">
                  <button type="button" class="btn btn-block btn-primary btn-flat" id="approved">Approved</button>
                </div>
                <div class="col-2">
                  <button type="button" class="btn btn-block btn-danger btn-flat" id="disapproved">Disapproved</button>
                </div>
              @endif
              @if(auth()->user()->hasPermission('approve-budget|all-access') && $activitydesign->status=='endorsed')
                <div class="col-2 offset-md-4">
                  <button type="button" class="btn btn-block btn-primary btn-flat" id="budget-approved">Approved</button>
                </div>
                <div class="col-2">
                  <button type="button" class="btn btn-block btn-danger btn-flat" id="disapproved">Disapproved</button>
                </div>
              @endif
            </div>
          </form>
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
                  <button type="button" id="SaveBtn" class="btn btn-success" data-dismiss="modal">Submit</button>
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
  {!! Html::script('js/tempusdominus-bootstrap-4.min.js') !!}
  {!! Html::script('js/ajaxGet/event-getv2.js') !!}
  {!! Html::script('js/summernote-bs4.min.js') !!}
  {!! Html::script('js/dynamicDropdown.js') !!}
  <script>
$(document).ready(function(){
  let budget = {{ $activitydesign->budget ? $activitydesign->budget : "0" }};
  let threshold = {{ $activitydesign->project->budget_threshold ? $activitydesign->project->budget_threshold : "0" }};

  $('#reviewed').click(function(){
    $('#status').val('reviewed');
    $('#confirmModal').modal('show');
  });

  $('#approved').click(function(){
    let status = budget > threshold ? 'endorsed' : 'approved';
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

  $('#SaveBtn').click(function(){
     $('#formReview').submit();
     $('.l-text').html('Submitting...');
     $('#loader').css("visibility", "visible");
  });

  $('.createAR').click(function(){
   $('.l-text').html('Creating Activity Report...');
   $('#loader').css("visibility", "visible");
  });

});





</script>
  
@endsection