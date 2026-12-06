@extends('layouts.external-form')

@section('title', "Verify Activity Design")

@section('stylesheets')
@endsection
@section('content')
  <div class="row justify-content-md-center">
    <div class="jumbotron text-center" style="margin: 0;padding-bottom: 15px;">
      <h1 class="display-3" style="color:#05AC72;">Activity Design is Valid!</h1>
      <div class="row justify-content-md-center">
        <div class="col-md-8">
          <p class="lead">This certifies that&nbsp;
          <span style="font-weight: bold;font-size: 18px;">
          {{$activitydesign->full_name."'s"}}&nbsp;
          </span> activity design has been approved by 
          <span style="font-weight: bold;font-size: 18px;">
            {{strtoupper($activitydesign->sups_full_name)}}
          </span>
          on 
          <span style="font-weight: bold;font-size: 18px;">
            {{ date('F j, Y', strtotime($activitydesign->endorsed_date)) }}
          </span>
          @if($activitydesign->endorsedby)
            and
            <span style="font-weight: bold;font-size: 18px;">
              {{strtoupper($activitydesign->approvedby->fullname)}}
            </span>
            on 
            <span style="font-weight: bold;font-size: 18px;">
              {{ date('F j, Y', strtotime($activitydesign->approved_date)) }}
            </span>
          @endif
          </p>
        </div>
      </div>
      <hr>
      <div class="row">
        <div class="col">
          <div class="description-block">
            <h5 class="description-header">Activity Title</h5>
            <span class="description-text">{{$activitydesign->activity_title}}</span>
          </div>
        </div>
        <div class="col">
          <div class="description-block">
            <h5 class="description-header">Activity Code</h5>
            <span class="description-text">{{$activitydesign->activity_code}}</span>
          </div>
        </div>
      </div>
    </div> 
  </div>  
  <div class="row border mt-3">
    <div class="col-md-10 offset-md-1">
        <p class="text-center mt-3">
          HI is an independent and impartial aid organisation working in situations of poverty and exclusion, conflict and disaster. We work alongside people with disabilities and vulnerable populations, taking action and bearing witness in order to respond to their essential needs, improve their living conditions and promote respect for their dignity and fundamental rights.
        </p>
    </div>
  </div>



@endsection

@section('scripts')


@endsection