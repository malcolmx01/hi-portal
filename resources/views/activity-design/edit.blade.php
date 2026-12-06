@extends('layouts.main')

@section('title', "HI Activity Design")

@section('stylesheets')
  {!! Html::style('css/datepicker.min.css') !!}
  {!! Html::style('css/select2.min.css') !!}
  {!! Html::style('css/select2-bootstrap4.min.css') !!}
 <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
  {!! Html::style('css/jquery.steps.css') !!}
  {!! Html::style('plugins/daterangepicker/daterangepicker.css') !!}

  <style type="text/css">
    a[href="#cancel"] {
       background-color: #5a6268 !important;
    }

  .portal-wrapper {
      margin: 0 auto;
      margin-top: 2%;
  }

  ul[role="tablist"] {
      display: none;
  }

  a[href="#finish"] {
   background-color: #0077c8 !important;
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

  .bg-hi {
   background-color: #0077c8 !important;
  }
  </style>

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
          <div class="card-header bg-hi text-white">
            <h5>Activity Design
              @if($activitydesign->status=='pending' && ($activitydesign->user_id==auth()->user()->id || auth()->user()->hasPermission('all-access')))
                <a class="btn btn-warning float-right" href="{{ route('activity-design.recall', Hashids::encode($activitydesign->id)) }}" data-toggle="tooltip" data-placement="left" title="Recall Request" onclick="return confirm('Are you sure you want to recall this activity design?');"><i class="fas fa-undo"></i> Recall</a>
            @endif
            </h5>
          </div>
          <div class="card-body">
            <form class="form-register" id="storeData" method="post" enctype="multipart/form-data" action="{{ route('activity-design.update', Hashids::encode($activitydesign->id)) }}">
              @csrf
              @method('PUT')
              <input type="hidden" name="action" id="action">
                <div>
                  <div class="overlay" id="loader">
                    <div class="m-loader mr-4">
                      <svg class="m-circular" viewBox="25 25 50 50">
                        <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="4" stroke-miterlimit="10"/>
                      </svg>
                    </div>
                    <h3 class="l-text">Loading...</h3>
                  </div>
                  <h3>Part 1: Basic Information</h3>
                  <section>
                    <div class="card">
                      <h5 class="card-header">
                        Activity Profile
                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                          </button>
                        </div>
                      </h5>
                      <div class="card-body">
                        @if($activitydesign->status=='active')
                          <div class="form-group row">
                            <div class="col-md-6">
                              <label for="project" class="reqMark">Project Name:</label>
                              <select class="form-control" id="project" name="project_id" required>
                                <option value="">Select project</option>
                                @foreach($projects as $project)
                                  <option value="{{ $project->id }}" data-project_type="{{ $project->type }}"  {{ $activitydesign->project_id==$project->id ? 'selected' : '' }}>{{ $project->short_name }}</option>
                                @endforeach
                              </select>
                            </div>
                            <div class="col-md-6">
                              <label for="contributor">Contributors:</label>
                              <select class="form-control" id="contributor" name="contributor[]" multiple="multiple">
                                @foreach($contributors as $contributor)
                                  <option value="{{ $contributor->id }}" {{ $activitydesign->contributors->contains($contributor->id) ? 'selected' : '' }}>{{ $contributor->full_name }}</option>
                                @endforeach
                              </select>
                            </div>
                          </div>
                          <div class="form-group row projectLogframe"  style="{{ $activitydesign->project->type<=2 ? '' : 'display: none;'  }}">
                            <div class="col-md-6">
                              <label for="project-output" class="reqMark">Output/s:</label>
                              <select class="form-control" id="project-output" name="output[]" multiple="multiple" required>
                                <option value="">Select output</option>
                                @foreach($outputs as $output)
                                  <option value="{{ $output->id }}" {{ $activitydesign->projectoutputs->contains($output->id) ? 'selected' : '' }}>{{ $output->output_code }}</option>
                                @endforeach
                              </select>
                            </div>
                            <div class="col-md-6">
                              <label for="project-activity" class="reqMark">Activity/ies:</label>
                              <select class="form-control" id="project-activity" name="activity[]" multiple="multiple" required>
                                <option value="">Select activity</option>
                                @foreach($activitydesign->projectoutputs as $output)
                                  <optgroup label="{{ $output->output_code }}">
                                    @foreach($output->activities as $activity)
                                      <option value="{{ $activity->id }}" {{ $activitydesign->projectactivities->contains($activity->id) ? 'selected' : '' }}>{{ $activity->name }}</option>
                                    @endforeach
                                  </optgroup>
                                @endforeach
                              </select>
                            </div>
                          </div>
                          <hr>
                          <div class="form-group row">
                            <div class="col-md-4">
                              <label for="category" class="reqMark">Category/ies:</label>
                              <select class="form-control" id="category" name="category[]" multiple="multiple" required>
                                <option value="">Select category</option>
                                  @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $activitydesign->activitycategories->contains($category->id) ? 'selected' : '' }}>{{ $category->name }}</option>
                                  @endforeach
                              </select>
                            </div>
                            <div class="col-md-6">
                              <label for="sector">HI Sectors:</label>
                              <select class="form-control" id="sector" name="sector[]" multiple="multiple">
                                <option value="">Select sector</option>
                                @foreach($sectors as $sector)
                                  <option value="{{ $sector->id }}" {{ $activitydesign->activitysectors->contains($sector->id) ? 'selected' : '' }}>{{ $sector->name }}</option>
                                @endforeach
                              </select>
                            </div>
                            <div class="col-md-2">
                              <div class="form-group clearfix">
                                <div class="icheck-danger d-inline">
                                  <input type="checkbox" id="checkboxDanger1" name="emergency" value="1" {{ $activitydesign->emergency ? 'checked' : '' }}>
                                  <label for="checkboxDanger1" class="text-danger">
                                    <i class="fas fa-first-aid"></i> Emergency Response/RRM
                                  </label>
                                </div>
                              </div>
                            </div>
                          </div>
                        @else
                          <table class="table table-striped table-bordered">
                            <tr>
                              <th colspan="2">Submitted By</th>
                              <td colspan="2">{{ mb_strtoupper($activitydesign->full_name, 'UTF-8') }}</td>
                              <th colspan="2">Submission Date</th>
                              <td colspan="2">{{ date('F j, Y', strtotime($activitydesign->submission_date)) }} ({{ $activitydesign->submission_date->diffForHumans() }})</td>
                            </tr>
                            <tr>
                              <th colspan="2">Project Name</th>
                              <td colspan="2">{{ $activitydesign->project->name }}</td>
                              <th colspan="2">Activity Code</th>
                              <td colspan="2">{{ $activitydesign->activity_code }}</td>
                            </tr>
                            <tr>
                              <th colspan="2">Output/s</th>
                              <td colspan="2">
                                @foreach($activitydesign->projectoutputs as $output)
                                  {{ $output->name }}<br>
                                @endforeach
                              </td>
                              <th colspan="2">Activity/ies</th>
                              <td colspan="2">
                                @foreach($activitydesign->projectactivities as $activity)
                                  {{ $activity->name }}<br>
                                @endforeach
                              </td>
                            </tr>
                            <tr>
                              <th colspan="2">Category/ies</th>
                              <td colspan="2">
                                @foreach($activitydesign->activitycategories as $category)
                                  {{ $category->name }}<br>
                                @endforeach
                              </td>
                              <th colspan="2">HI Sectors</th>
                              <td colspan="2">
                                @foreach($activitydesign->activitysectors as $sector)
                                  {{ $sector->name }}<br>
                                @endforeach
                              </td>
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
                              <th colspan="2" rowspan="2">Contributors</th>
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
                              <th colspan="2">Approver/s</th>
                              <td colspan="2">
                                {{ mb_strtoupper($activitydesign->sups_full_name, 'UTF-8') }}
                                @if($activitydesign->budget > $activitydesign->project->budget_threshold)
                                  <br>{{ mb_strtoupper($activitydesign->project->budgetapprover->full_name, 'UTF-8') }}
                                @endif
                              </td>
                            </tr>
                          </table>
                          <br>
                          <div class="form-group row">
                            <div class="col callout callout-info mb-1">
                              <p><b>Note:</b> If you wish to update the information above, please recall your Activity Design submission.</p>
                            </div>
                          </div>
                        @endif
                        <hr>
                        <div class="form-group row">
                          <div class="col-md-5">
                            <label for="activity_title" class="reqMark">Activity Title:</label>
                            <input type="text" class="form-control" id="activity_title" name="activity_title" value="{{ $activitydesign->activity_title }}" placeholder="Enter Activity title" required>
                          </div>
                          <div class="col-md-5">
                            <label for="location" class="reqMark">Venue/Location:</label>
                            <input type="text" class="form-control" id="location" name="location" value="{{ $activitydesign->location }}" required>
                          </div>
                          <div class="col-md-2">
                            <label for="activityLevel" class="reqMark">
                            <i class="fas fa-map-marked "></i> Activity Level
                            </label>
                            <select class="form-control" id="activityLevel" name="level" required>
                              <option value="">Select level</option>
                              <option value="national" {{ $activitydesign->level=="national" ? ' selected' : '' }}>National</option>
                              <option value="regional" {{ $activitydesign->level=="regional" ? ' selected' : '' }}>Regional</option>
                               <option value="province" {{ $activitydesign->level=="province" ? ' selected' : '' }}>Province</option>
                              <option value="city" {{ $activitydesign->level=="city" ? ' selected' : '' }}>City/Municipality</option>
                              <option value="barangay" {{ $activitydesign->level=="barangay" ? ' selected' : '' }}>Barangay</option>
                            </select>
                          </div>
                        </div>
                        <div class="form-group row">
                          <div class="col-md-3" id="regionDiv" style="{{ $activitydesign->region_id ? '': 'display: none;' }}">
                            <label for="region" class="col-form-label reqMark">Region</label>
                            <select class="form-control" id="region" name="region_id" required>
                              <option value="">Select region</option>
                                @foreach ($regions as $region)
                                  <option value="{{ $region->id }}" {{ $activitydesign->region_id==$region->id ? ' selected' : '' }}>{{ $region->short_name }}</option>
                                @endforeach
                            </select>
                          </div>
                          <div class="col-md-3" id="provinceDiv" style="{{ $activitydesign->province_id ? '': 'display: none;' }}">
                            <label for="province" class="col-form-label reqMark">Province</label>
                            <select class="form-control" id="province" name="province_id" required>
                              <option value="">Select province</option>
                              @foreach ($activitydesign->region->provinces as $province)
                                <option value="{{ $province->id }}" {{ $activitydesign->province_id==$province->id ? ' selected' : '' }}>{{ $province->name }}</option>
                              @endforeach
                            </select>
                          </div>
                          <div class="col-md-3" id="cityDiv" style="{{ $activitydesign->city_id ? '': 'display: none;' }}">
                            <label for="city" class="col-form-label reqMark">City/Municipality</label>
                            <select class="form-control" id="city" name="city_id" required>
                              <option value="">Select city/municipality</option>
                              @foreach ($activitydesign->province->cities as $city)
                                <option value="{{ $city->id }}" {{ $activitydesign->city_id==$city->id ? ' selected' : '' }}>{{ $city->name }}</option>
                              @endforeach
                            </select>
                          </div>
                          <div class="col-md-3" id="barangayDiv" style="{{ $activitydesign->barangay_id ? '': 'display: none;' }}">
                            <label for="barangay" class="col-form-label reqMark">Barangay</label>
                            <select class="form-control" id="barangay" name="barangay_id" required>
                              <option value="">Select barangay</option>
                              @foreach ($activitydesign->city->barangays as $barangay)
                                <option value="{{ $barangay->id }}" {{ $activitydesign->barangay_id==$barangay->id ? ' selected' : '' }}>{{ $barangay->name }}</option>
                              @endforeach
                            </select>
                          </div>
                        </div>
                        <div class="form-group row">
                          <div class="col-md-4" >
                            <label class="reqMark">Proposed Activity Dates:</label>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">
                                  <i class="far fa-calendar-alt"></i>
                                </span>
                              </div>
                              <input type="text" class="form-control float-top daterange" id="daterange" name="daterange" value="{{ date('m/d/Y', strtotime($activitydesign->start_date))." - ".date('m/d/Y', strtotime($activitydesign->end_date)) }}" required>
                            </div>
                          </div>
                          <div class="col-md-4" >
                            <label for="budget" class="reqMark">Budget (PHP):</label>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">
                                  <i class="fas fa-money-bill-wave"></i>
                                </span>
                              </div>
                              <input type="text" name="budget" class="form-control budget" placeholder="" id="budget" required value={{ $activitydesign->budget }}>
                            </div>
                          </div>
                          <div class="col-md-4">
                            <label for="activity_type" class="reqMark">
                              Activity Type
                            </label>
                            <select class="form-control" id="activity_type" name="activity_type" required>
                              <option value="">Select type</option>
                              <option value="1" {{ $activitydesign->activity_type==1 ? ' selected' : '' }}>Training/Workshop</option>
                              <option value="2" {{ $activitydesign->activity_type==2 ? ' selected' : '' }}>Materials Distribution</option>
                              <option value="3" {{ $activitydesign->activity_type==3 ? ' selected' : '' }}>Meeting</option>
                              <option value="4" {{ $activitydesign->activity_type==4 ? ' selected' : '' }}>MEAL Activity</option>
                              <option value="5" {{ $activitydesign->activity_type==5 ? ' selected' : '' }}>Orientation</option>
                              <option value="999" {{ $activitydesign->activity_type==5 ? ' selected' : '' }}>Other</option>
                            </select>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="card">
                      <h5 class="card-header">
                        <span class="reqMark">Target Participants</span> <small class="font-italic">(write indicative breakdown of male and female)</small>
                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                          </button>
                        </div>
                      </h5>
                      <div class="card-body">
                        <div class="row">
                          <div class="col-md-6">
                            <input type="hidden" id="expectedPaxCounter" name="expectedPaxCounter" value="{{ $activitydesign->participants->count() >= 1 ? $activitydesign->participants->count() + 1 : 2 }}">
                            <table class="table table-striped table-bordered" id="expectedPaxContainer">
                              <tr class="bg-info">
                                <th>Office/Organization</th>
                                <th>Female</th>
                                <th>Male</th>
                                <th>Total</th>
                                <th>Action</th>
                              </tr>
                              @if($activitydesign->participants->count() >= 1)
                                @foreach ($activitydesign->participants as $key => $item)
                                  <tr id="expectedPaxContainer{{$key}}">
                                    <th>
                                      <input type="text" class="form-control" name="expectedPax[{{$key}}][office]" placeholder="Office Name" value="{{ $item->office }}">
                                    </th>
                                    <td>
                                      <input type="text" class="form-control calculate-pax" name="expectedPax[{{$key}}][female]" id="female{{$key}}" data-item_no="{{$key}}" value="{{ $item->female }}" min="0">
                                    </td>
                                    <td>
                                      <input type="text" class="form-control calculate-pax" name="expectedPax[{{$key}}][male]" id="male{{$key}}" data-item_no="{{$key}}" value="{{ $item->male }}" min="0">
                                    </td>
                                    <td>
                                      <input type="text" class="form-control" name="expectedPax[{{$key}}][total_pax]" id="total_pax{{$key}}" value="{{ $item->female + $item->male }}" readonly>
                                    </td>
                                    <td style="width:2px">
                                      <div class="btn-group btn-group-sm">
                                        <button type="button" value="expectedPaxContainer{{$key}}" class="btn btn-danger btnClose" aria-label="Close">
                                          <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                                        </button>
                                      </div>
                                    </td>
                                  </tr>
                                @endforeach
                              @else
                                @for ($i = 0; $i < 2; $i++)
                                  <tr id="expectedPaxContainer{{$i}}">
                                    <th>
                                      <input type="text" class="form-control" name="expectedPax[{{$i}}][office]" placeholder="Office Name">
                                    </th>
                                    <td>
                                      <input type="text" class="form-control calculate-pax" name="expectedPax[{{$i}}][female]" id="female{{$i}}" data-item_no="{{$i}}" value="0" min="0">
                                    </td>
                                    <td>
                                      <input type="text" class="form-control calculate-pax" name="expectedPax[{{$i}}][male]" id="male{{$i}}" data-item_no="{{$i}}" value="0" min="0">
                                    </td>
                                    <td>
                                      <input type="text" class="form-control" name="expectedPax[{{$i}}][total_pax]" id="total_pax{{$i}}" readonly>
                                    </td>
                                    <td style="width:2px">
                                      <div class="btn-group btn-group-sm">
                                        <button type="button" value="expectedPaxContainer{{$i}}" class="btn btn-danger btnClose" aria-label="Close">
                                          <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                                        </button>
                                      </div>
                                    </td>
                                  </tr>
                                @endfor
                              @endif
                            </table>
                            <div class="form-group row">
                              <div class="col-md-12">
                                <button type="button" class="btn btn-success btn-sm mt-2" id="addExpectedPax"><i class="fas fa-plus"></i></button>
                                <span class="ml-2"><i>Click <i class="fas fa-plus"></i> button to add another row.</i></span>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <table class="table table-striped table-bordered">
                              <tr class="bg-info">
                                <th></th>
                                <th>Female</th>
                                <th>Male</th>
                                <th>Total</th>
                              </tr>
                              <tr>
                                <th><i>Persons with Disabilities</i></th>
                                <td>
                                  <input type="text" class="form-control calculate-pax" name="pwd_female" id="femalepwd" data-item_no="pwd" value="{{ $activitydesign->pwd_female }}" min="0">
                                </td>
                                <td>
                                  <input type="text" class="form-control calculate-pax" name="pwd_male" id="malepwd" data-item_no="pwd" value="{{ $activitydesign->pwd_male }}" min="0">
                                </td>
                                <td>
                                  <input type="text" class="form-control" id="total_paxpwd" value="{{ $activitydesign->pwd_female + $activitydesign->pwd_male }}" readonly>
                                </td>
                              </tr>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                      
                  </section>
                  <h3>Part 2: Activity Description</h3>
                  <section>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="card">
                          <h5 class="card-header">
                            <span class="reqMark">I. RATIONALE</span> <small class="font-italic">(Brief description of the project, activity and how it contributes to the project objectives.)</small>
                            <div class="card-tools">
                              <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                              </button>
                            </div>
                          </h5>
                          <div class="card-body">
                            <div class="form-group row">
                              <div class="col-md-12">
                               <textarea class="form-control textarea" name="rationale" id="rationale" rows="5" required>{!! $activitydesign->rationale !!}</textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="card">
                          <h5 class="card-header">
                            <span class="reqMark">II. OBJECTIVES</span> <small class="font-italic">(Description and enumeration of the objectives of this proposed activity.)</small>
                            <div class="card-tools">
                              <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                              </button>
                            </div>
                          </h5>
                          <div class="card-body">
                            <div class="form-group row">
                              <div class="col-md-12">
                               <textarea class="form-control textarea" name="objectives" id="objectives" rows="5" required>{!! $activitydesign->objectives !!}</textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col">
                        <div class="card">
                          <h5 class="card-header">
                            <span class="reqMark">III. EXPECTED OUTPUTS</span> <small class="font-italic">(Description and enumeration of the target outputs of this proposed activity.)</small>
                            <div class="card-tools">
                              <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                              </button>
                            </div>
                          </h5>
                          <div class="card-body">
                            <div class="form-group row">
                              <div class="col-md-12">
                               <textarea class="form-control textarea" name="expected_output" id="expected_output" rows="5" required>{!! $activitydesign->expected_output !!}</textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col">
                        <div class="card">
                          <h5 class="card-header">
                            <span class="reqMark">IV. ACTIVITY AGENDA</span> <small class="font-italic">(Some description of the activity/agenda. Detailed agenda in the table below.)</small>
                            <div class="card-tools">
                              <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                              </button>
                            </div>
                          </h5>
                          <div class="card-body">
                            <div class="form-group row">
                              <div class="col-md-12">
                               <textarea class="form-control textarea" name="activity_agenda" id="activity_agenda" rows="5" required>{!! $activitydesign->activity_agenda !!}</textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <input type="hidden" id="subActivityCounter" name="subActivityCounter" value="{{ $activitydesign->subactivities->count() >= 1 ? $activitydesign->subactivities->count() + 1 : 2 }}">
                    <table class="table table-striped table-bordered" id="subActivityContainer">
                      <tr class="bg-info">
                        <th>Date/s</th>
                        <th>Time</th>
                        <th>Activity</th>
                        <th>Methodology</th>
                        <th>Resources Needed</th>
                        <th>Responsibility Center</th>
                        <th>Action</th>
                      </tr>
                      @if($activitydesign->subactivities->count() >= 1)
                        @foreach ($activitydesign->subactivities as $key => $item)
                          <tr id="subActivityContainer{{$key}}">
                            <td>
                              <input type="text" class="form-control daterange" name="subActivity[{{$key}}][date]" value="{{ $item->date }}">
                            </td>
                            <td width="200px">
                              <div class="input-group date timepicker" id="timepicker{{$key}}" data-target-input="nearest">
                                <input type="text" class="form-control  datetimepicker-input" name="subActivity[{{$key}}][time]" data-target="#timepicker{{$key}}"  value="{{ $item->time }}">
                                <div class="input-group-append" data-target="#timepicker{{$key}}" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="far fa-clock"></i></div>
                                </div>
                              </div>
                            </td>
                            <td>
                              <textarea class="form-control" name="subActivity[{{$key}}][sub_activity]" rows="2">{!! strip_tags($item->sub_activity) !!}</textarea>
                            </td>
                            <td>
                              <textarea class="form-control" name="subActivity[{{$key}}][methodology]" rows="2">{!! strip_tags($item->methodology) !!}</textarea>
                            </td>
                            <td>
                              <textarea class="form-control" name="subActivity[{{$key}}][resources]" rows="2">{!! strip_tags($item->resources) !!}</textarea>
                            </td>
                            <td>
                              <textarea class="form-control" name="subActivity[{{$key}}][center]" rows="2">{!! strip_tags($item->center) !!}</textarea>
                            </td>
                            <td style="width:2px">
                              <div class="btn-group btn-group-sm">
                                <button type="button" value="subActivityContainer{{$key}}" class="btn btn-danger btnClose" aria-label="Close">
                                  <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                                </button>
                              </div>
                            </td>
                          </tr>
                        @endforeach
                      @else
                        @for ($i = 0; $i < 2; $i++)
                          <tr id="subActivityContainer{{$i}}">
                            <td>
                              <input type="text" class="form-control daterange" name="subActivity[{{$i}}][date]">
                            </td>
                            <td width="200px">
                              <div class="input-group date timepicker" id="timepicker{{$i}}" data-target-input="nearest">
                                <input type="text" class="form-control  datetimepicker-input" name="subActivity[{{$i}}][time]" data-target="#timepicker{{$i}}"/>
                                <div class="input-group-append" data-target="#timepicker{{$i}}" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="far fa-clock"></i></div>
                                </div>
                              </div>
                            </td>
                            <td>
                              <textarea class="form-control" name="subActivity[{{$i}}][sub_activity]" rows="2"></textarea>
                            </td>
                            <td>
                              <textarea class="form-control" name="subActivity[{{$i}}][methodology]" rows="2"></textarea>
                            </td>
                            <td>
                              <textarea class="form-control" name="subActivity[{{$i}}][resources]" rows="2"></textarea>
                            </td>
                            <td>
                              <textarea class="form-control" name="subActivity[{{$i}}][center]" rows="2"></textarea>
                            </td>
                            <td style="width:2px">
                              <div class="btn-group btn-group-sm">
                                <button type="button" value="subActivityContainer{{$i}}" class="btn btn-danger btnClose" aria-label="Close">
                                  <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                                </button>
                              </div>
                            </td>
                          </tr>
                        @endfor
                      @endif
                    </table>
                    <div class="form-group row">
                      <div class="col-md-12">
                        <button type="button" class="btn btn-success btn-sm mt-2" id="addSubActivity"><i class="fas fa-plus"></i></button>
                        <span class="ml-2"><i>Click <i class="fas fa-plus"></i> button to add another row.</i></span>
                      </div>
                    </div>
                  </section>
                  <h3>Part 3: Workplan</h3>
                  <section>
                    <div class="card">
                      <h5 class="card-header">
                        V. INDICATIVE WORKPLAN (ARCI)
                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                          </button>
                        </div>
                      </h5>
                      <div class="card-body">
                        <input type="hidden" id="melplanCounter" name="melplanCounter" value="{{ $activitydesign->melplans->count() >= 1 ? $activitydesign->melplans->count()+1 : 2 }}">
                        <table class="table table-striped table-bordered" style="width:100%" id="melplanContainer">
                          <tr class="bg-info">
                            <th>Stage</th>
                            <th>Activity/Tasks</th>
                            <th>Target Date</th>
                            <th>Accountable</th>
                            <th>Responsible</th>
                            <th>Contributor</th>
                            <th>Informed</th>
                            <th>Action</th>
                          </tr>
                          @if($activitydesign->melplans->count() >= 1)
                            @foreach ($activitydesign->melplans as $key => $item)
                              <tr id="melplan{{$key}}">
                                <td>
                                  <select class="form-control" name="melplan[{{$key}}][stage]">
                                    <option value="pre" {{$item->stage=='pre' ? 'selected' : ''}}>Before</option>
                                    <option value="during" {{$item->stage=='during' ? 'selected' : ''}}>During</option>
                                    <option value="post" {{$item->stage=='post' ? 'selected' : ''}}>After</option>
                                  </select>
                                </td>
                                <td>
                                  <textarea class="form-control" name="melplan[{{$key}}][activity]" rows="2">{!! strip_tags($item->activity) !!}</textarea>
                                </td>
                                <td><input type="date" class="form-control" name="melplan[{{$key}}][target_date]" value="{{ $item->target_date }}"></td>
                                <td><input type="text" class="form-control" name="melplan[{{$key}}][accountable]" value="{{ $item->accountable }}"></td>
                                <td><input type="text" class="form-control" name="melplan[{{$key}}][responsible]" value="{{ $item->responsible }}"></td>
                                <td><input type="text" class="form-control" name="melplan[{{$key}}][contributor]" value="{{ $item->contributor }}"></td>
                                <td><input type="text" class="form-control" name="melplan[{{$key}}][informed]" value="{{ $item->informed }}"></td>
                                <td style="width:2px">
                                  <div class="btn-group btn-group-sm">
                                    <button type="button" value="melplan{{$key}}" class="btn btn-danger btnClose" aria-label="Close">
                                      <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                                    </button>
                                  </div>
                                </td>
                              </tr>
                            @endforeach
                          @else
                            @for ($i = 0; $i < 3; $i++)
                              <tr id="melplan{{$i}}">
                                <td>
                                  <select class="form-control" name="melplan[{{$i}}][stage]">
                                    <option value="">Select stage</option>
                                    <option value="pre">Before</option>
                                    <option value="during">During</option>
                                    <option value="post">After</option>
                                  </select>
                                </td>
                                <td>
                                  <textarea class="form-control" name="melplan[{{$i}}][activity]" rows="2"></textarea>
                                </td>
                                <td><input type="date" class="form-control" name="melplan[{{$i}}][target_date]"></td>
                                <td><input type="text" class="form-control" name="melplan[{{$i}}][accountable]"></td>
                                <td><input type="text" class="form-control" name="melplan[{{$i}}][responsible]"></td>
                                <td><input type="text" class="form-control" name="melplan[{{$i}}][contributor]"></td>
                                <td><input type="text" class="form-control" name="melplan[{{$i}}][informed]"></td>
                                <td style="width:2px">
                                  <div class="btn-group btn-group-sm">
                                    <button type="button" value="melplan{{$i}}" class="btn btn-danger btnClose" aria-label="Close">
                                      <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                                    </button>
                                  </div>
                                </td>
                              </tr>
                            @endfor
                          @endif
                        </table>
                        <div class="form-group row">
                          <div class="col-md-12">
                            <button type="button" class="btn btn-success btn-sm mt-2" id="addMelPlan"><i class="fas fa-plus"></i></button>
                            <span class="ml-2"><i>Click <i class="fas fa-plus"></i> button to add another row.</i></span>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="card">
                      <h5 class="card-header">
                       VI. MATERIALS, HUMAN RESOURCES AND OTHER LOGISTICAL REQUIREMENTS
                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                          </button>
                        </div>
                      </h5>
                      <div class="card-body">
                        <div class="row">
                          <div class="col-md-4">
                            <h5 class="reqMark">A. Materials:</h5> 
                            <p class="font-italic">(Materials needed for the activity.)</p>
                            <div class="col">
                              <textarea class="form-control textarea" name="materials" rows="5" required>{!! $activitydesign->materials !!}</textarea>
                            </div>
                          </div>
                          <div class="col-md-4">
                            <h5 class="reqMark">B. Human Resources:</h5>
                            <p class="font-italic">(If with Human Resources, TOR is required)</p>
                            <div class="col">
                              <textarea class="form-control textarea" name="human_resources" rows="5" required>{!! $activitydesign->human_resources !!}</textarea>
                            </div>
                          </div>
                          <div class="col-md-4">
                            <h5 class="reqMark">C. Logistical Requirements:</h5>
                            <p class="font-italic">(Completion of the accessibility checklist will be included here)</p>
                            <div class="col">
                              <textarea class="form-control textarea" name="logistical_need" rows="5" required>{!! $activitydesign->logistical_need !!}</textarea>
                            </div>
                          </div>
                        </div>
                        <div class="row mt-3">
                          <div class="col-md-12">
                            <h5 class="reqMark">D. Indicative Budget:</h5>
                            <div class="col">
                              <input type="hidden" id="budgetItemsCounter" name="budgetItemsCounter" value="{{ $activitydesign->budgetitems->count() >= 1 ? $activitydesign->budgetitems->count()+1 : 2 }}">
                              <table class="table table-striped table-bordered text-center" id="budgetItemsContainer">
                                <tr class="bg-info">
                                  <th rowspan="2" width="20%">Item</th>
                                  <th rowspan="2">Unit cost</th>
                                  <th rowspan="2">Qty</th>
                                  <th rowspan="2">Unit</th>
                                  <th rowspan="2">Days/Freq</th>
                                  <th rowspan="2">Total Amount</th>
                                  <th colspan="5">Budget Code</th>
                                  <th rowspan="2">Action</th>
                                </tr>
                                <tr class="bg-info">
                                  <th>Job</th>
                                  <th>Task</th>
                                  <th>Site</th>
                                  <th>Funding</th>
                                  <th>Funding Lines</th>
                                </tr>
                                @if($activitydesign->budgetitems->count() >= 1)
                                  @foreach ($activitydesign->budgetitems as $key => $item)
                                    <tr id="budgetItems{{$key}}">
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$key}}][item]" value="{{ $item->item }}">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control budgetItems" name="budgetItems[{{$key}}][unit_cost]" min="0" value="{{ $item->unit_cost }}" id="unitcost_{{$key}}">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control budgetItems" name="budgetItems[{{$key}}][qty]" min="0" value="{{ $item->qty }}" id="qty_{{$key}}">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$key}}][unit]" value="{{ $item->unit }}">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control budgetItems" name="budgetItems[{{$key}}][days]" min="0" value="{{ $item->days }}" id="days_{{$key}}">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$key}}][total]" id="total{{$key}}" value="{{ $item->total }}" readonly>
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$key}}][job]" placeholder="###_###" value="{{ $item->job }}">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$key}}][task]" placeholder="####" value="{{ $item->task }}">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$key}}][site]" placeholder="####" value="{{ $item->site }}">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$key}}][funding]" placeholder="####_###" value="{{ $item->funding }}">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$key}}][funding_line]" placeholder="#.#" value="{{ $item->funding_line }}">
                                      </td>
                                      <td style="width:2px">
                                        <div class="btn-group btn-group-sm">
                                          <button type="button" value="budgetItems{{$key}}" class="btn btn-danger btnClose" aria-label="Close">
                                            <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                                          </button>
                                        </div>
                                      </td>
                                    </tr>
                                  @endforeach
                                @else
                                  @for ($i = 0; $i < 2; $i++)
                                    <tr id="budgetItems{{$i}}">
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$i}}][item]">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control budgetItems" name="budgetItems[{{$i}}][unit_cost]" min="0" value="0" id="unitcost_{{$i}}">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control budgetItems" name="budgetItems[{{$i}}][qty]" min="0" value="0" id="qty_{{$i}}">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$i}}][unit]">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control budgetItems" name="budgetItems[{{$i}}][days]" min="0" value="0" id="days_{{$i}}">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$i}}][total]" id="total{{$i}}" value="00.0" readonly>
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$i}}][job]" placeholder="###_###">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$i}}][task]" placeholder="####">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$i}}][site]" placeholder="####">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$i}}][funding]" placeholder="####_###">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$i}}][funding_line]" placeholder="#.#">
                                      </td>
                                      <td style="width:2px">
                                        <div class="btn-group btn-group-sm">
                                          <button type="button" value="budgetItems{{$i}}" class="btn btn-danger btnClose" aria-label="Close">
                                            <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                                          </button>
                                        </div>
                                      </td>
                                    </tr>
                                  @endfor
                                @endif
                              </table>
                              <div class="form-group row">
                                <div class="col-md-12">
                                  <button type="button" class="btn btn-success btn-sm mt-2" id="addBudgetItem"><i class="fas fa-plus"></i></button>
                                  <span class="ml-2"><i>Click <i class="fas fa-plus"></i> button to add another row.</i></span>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="card">
                      <h5 class="card-header">
                       VII. RISK MANAGEMENT
                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                          </button>
                        </div>
                      </h5>
                      <div class="card-body">
                        <div class="row">
                          <div class="col-md-6">
                            <h5 class="reqMark">RISK</h5> 
                            <div class="col">
                              <textarea class="form-control textarea" name="risk" rows="5" required>{!! $activitydesign->risk !!}</textarea>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <h5 class="reqMark">Mitigation Plan</h5> 
                            <div class="col">
                              <textarea class="form-control textarea" name="mitigation_plan" rows="5" required>{!! $activitydesign->mitigation_plan !!}</textarea>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="card">
                      <h5 class="card-header">
                        Annexes <small class="font-italic">(Add a row for each annex, providing the name of the document and the link.)</small>
                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                          </button>
                        </div>
                      </h5>
                      <div class="card-body">
                        <input type="hidden" id="annexCounter" name="annexCounter" value="{{ $activitydesign->annexes->count() >= 1 ? $activitydesign->annexes->count() + 1 : 2 }}">
                        <table class="table table-striped table-bordered" style="width:100%" id="annexContainer">
                          <tr class="bg-info">
                            <th>Document Title</th>
                            <th>Url Link</th>
                            <th>Action</th>
                          </tr>
                          @if($activitydesign->annexes->count()>=1)
                            @foreach ($activitydesign->annexes as $key => $item)
                               <tr id="annexContainer{{$key}}">
                                <td><input type="text" class="form-control" name="annex[{{$key}}][document_title]" value="{{$item->document_title}}" placeholder="Document name"></td>
                                <td><input type="text" class="form-control" name="annex[{{$key}}][link]" value="{{$item->link}}" placeholder="https://drive.google.com/drive/document/concept_note.pdf"></td>
                                <td style="width:2px">
                                  <div class="btn-group btn-group-sm">
                                    <button type="button" value="annexContainer{{$key}}" class="btn btn-danger btnClose" aria-label="Close">
                                      <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                                    </button>
                                  </div>
                                </td>
                              </tr>
                            @endforeach
                          @else
                            @for ($i = 0; $i < 2; $i++)
                              <tr id="annexContainer{{$i}}">
                                <td><input type="text" class="form-control" name="annex[{{$i}}][document_title]" placeholder="Document name"></td>
                                <td><input type="text" class="form-control" name="annex[{{$i}}][link]" placeholder="https://drive.google.com/drive/document/concept_note.pdf"></td>
                                <td style="width:2px">
                                  <div class="btn-group btn-group-sm">
                                    <button type="button" value="annexContainer{{$i}}" class="btn btn-danger btnClose" aria-label="Close">
                                      <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                                    </button>
                                  </div>
                                </td>
                              </tr>
                            @endfor
                          @endif
                        </table>
                        <div class="form-group row">
                          <div class="col-md-12">
                            <button type="button" class="btn btn-success btn-sm mt-2" id="addAnnex"><i class="fas fa-plus"></i></button>
                            <span class="ml-2"><i>Click <i class="fas fa-plus"></i> button to add another row.</i></span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </section>
                </div>
            </form>
          </div> <!-- Card Body -->
        </div> <!-- Card end -->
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
          <div class="row">
            @if($activitydesign->status=='active')
              <button type="button" id="SaveBtn" class="btn btn-primary btn-md btn-block" data-dismiss="modal"> Save</button>
            @else
              <button type="button" id="ReviseBtn" class="btn btn-primary btn-md btn-block" data-dismiss="modal"> Save Revision</button>
            @endif
            <button type="button" id="SubmitBtn" class="btn btn-success btn-md btn-block" data-dismiss="modal" {{ $activitydesign->status!='active' ? 'disabled' : '' }}>Submit</button>
  
          </div>
        </div>
        <div class="modal-footer">
         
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
  {!! Html::script('js/tempusdominus-bootstrap-4.min.js') !!}
  <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
  {!! Html::script('plugins/daterangepicker/daterangepicker.js') !!}
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.13.4/jquery.mask.min.js"></script>
  {!! Html::script('js/ajaxGet/event-getv2.js') !!}
  {!! Html::script('js/dynamicDropdown.js') !!}
  {!! Html::script('js/showHideActivityLevelDropdown.js') !!}

  <script>
   let CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
    $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
$(document).ready(function(){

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
      enableKeyNavigation: false,
      showFinishButtonAlways: true,
      enableCancelButton: true,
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

       $('#confirmModal').modal('show');
        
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

    $('#SubmitBtn').click(function(){
      $('#action').val('submit');
      submitForm(form,'Submitting...');
               
    });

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

    $('#activityLevel')
    .on('change', function () {
      updateLocationFields($(this).val());
    })
    .trigger('change');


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
      dropdown('/provinces/get/',region,'province');
    });

    $('select[id="province"]').on('change', function() {
      let province = $(this).val();
      dropdown('/cities/get/',province,'city');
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