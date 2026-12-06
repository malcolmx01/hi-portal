@extends('layouts.main')

@section('title', "HI Activity Design")

@section('stylesheets')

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
          <h5>HI Activity Design</h5>
        </div>
        <div class="card-body">
        <div class="form-group row">
          <div class="col-md-6 offset-md-2">
            <label>Activity Title:</label>
            <p> <a href="{{ route('activity-design.show', Hashids::encode($activitydesign->id)) }}" target="_blank">{{$activitydesign->activity_title}}</a></p>
          </div>
          <div class="col-md-3 offset-md-1">
            <label>Activity Code:</label>
              <p>{{ $activitydesign->activity_code }}</p>
          </div>
        </div>
        <div class="form-group row">
          <div class="col-md-6 offset-md-2">
            <label>Submitted By:</label>
            <p>{{$activitydesign->full_name}}</p>
          </div>
          <div class="col-md-3 offset-md-1">
            <label>Submission Date:</label>
              <p>{{ date('F j, Y', strtotime($activitydesign->submission_date)) }}</p>
          </div>
        </div>
        <hr>
        </div> <!-- Card Body -->
      </div> <!-- Card end -->
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-md-10 offset-md-1 form-group">
              <ul class="timeline" id="commentList">
                @foreach ($activitydesign->actions()->orderBy('id','DESC')->get() as $action)
                  <li class="timeline-item bg-white rounded ml-3 p-4 shadow">
                      <div class="timeline-arrow"></div>
                      @if($action->action!='pending' && $action->action!='revision')
                        <h3 class="h5 mb-0">{{ ucfirst($action->action) }}</h3>
                      @else
                        <h3 class="h5 mb-0">{{ $action->action=='pending' ? "Submitted" : 'For Revision' }}</h3>
                      @endif
                       <span class="small text-gray">
                      @if($action->action=='pending' | $action->action=='recalled')
                        by {{ $activitydesign->full_name }}
                      @elseif($action->action=='endorsed')
                        by {{ $activitydesign->sups_full_name }}
                      @else
                        by {{ $action->user->full_name }}
                      @endif
                      </span>&nbsp;<span class="small text-gray"><i class="far fa-clock float-right"> {{ $action->date->diffForHumans() }}</i></span>
                      <p class="text-small mt-2 font-weight-light"> {!! strip_tags($action->comment) !!} </p>
                  </li>
                @endforeach
              </ul><!-- End -->
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

@endsection

@section('scripts')

  <script>
$(document).ready(function(){



});


    

</script>
  
@endsection