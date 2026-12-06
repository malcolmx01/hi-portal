@extends('layouts.main')

@section('title', "HI Activity Report")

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

  .bg-hi {
   background-color: #ffd100 !important;
  }
  </style>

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
          <div class="card-header bg-hi">
            <h5>Activity Report </h5>
          </div>
          <div class="card-body">
            <form class="form-register" id="storeData" method="post" enctype="multipart/form-data" action="{{ route('activity-report.update', Hashids::encode($activityreport->id)) }}">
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
                        <span>Activity Profile</span>
                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                          </button>
                        </div>
                      </h5>
                      <div class="card-body">
                        <table class="table table-striped table-bordered">
                          <tr>
                            <th colspan="2">Activity Title</th>
                            <td colspan="2">{{ $activityreport->activity_title }}</td>
                            <th colspan="2">Activity Code</th>
                            <td colspan="2">{{ $activityreport->activity_code }}</td>
                          </tr>
                          <tr>
                            <th colspan="2">Project Name</th>
                            <td colspan="6">{{ $activityreport->project->name }}</td>
                          </tr>
                          <tr>
                            <th colspan="2">Output/s</th>
                            <td colspan="6">
                              @foreach($activityreport->projectoutputs as $output)
                                {{ $output->name }}<br>
                              @endforeach
                            </td>
                          </tr>
                          <tr>
                            <th colspan="2">Activity/ies</th>
                            <td colspan="6">
                              @foreach($activityreport->projectactivities as $activity)
                                {{ $activity->name }}<br>
                              @endforeach
                            </td>
                          </tr>
                          <tr>
                            <th colspan="2">Target Activity Dates</th>
                            <td colspan="2">{{ $activityreport->alltargetdates }}</td>
                            <th colspan="2">Budget</th>
                            <td colspan="2">{{ getFormattedNumber($activityreport->budget) }}</td>
                          </tr>
                          @if($activityreport->status!='active')
                            <tr>
                              <th colspan="2">Reviewer/s</th>
                                <td colspan="2">
                                  MEAL Team
                                </td>
                              <th colspan="2" rowspan="2">Contributors</th>
                              <td colspan="2" rowspan="2">
                                @if($activityreport->contributors->count() > 0)
                                  @foreach($activityreport->contributors as $contributor)
                                    {{ mb_strtoupper($contributor->full_name, 'UTF-8') }}<br>
                                  @endforeach
                                @else
                                  No Contributor
                                @endif
                              </td>
                            </tr>
                            <tr>
                              <th colspan="2">Approver</th>
                              <td colspan="2">{{ mb_strtoupper($activityreport->sups_full_name, 'UTF-8') }}</td>
                            </tr>
                          @endif
                        </table>
                        <hr>
                        <div class="form-group row">
                          <div class="col-md-6" >
                            <label class="reqMark">Actual Activity Dates:</label>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">
                                  <i class="far fa-calendar-alt"></i>
                                </span>
                              </div>
                              <input type="text" class="form-control float-top daterange" id="adaterange" name="adaterange" value="{{ date('m/d/Y', strtotime($activityreport->actual_start_date))." - ".date('m/d/Y', strtotime($activityreport->actual_end_date)) }}" required>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <label for="location" class="reqMark">Actual Venue/Location:</label>
                            <input type="text" class="form-control" id="location" name="location" value="{{ $activityreport->location }}" required>
                          </div>
                        </div>
                        <div class="form-group row">
                          <div class="col-md-6" >
                              <label for="expense" class="reqMark">Actual Expense (PHP):</label>
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">
                                    <i class="fas fa-money-bill-wave"></i>
                                  </span>
                                </div>
                                <input type="text" name="expense" class="form-control" placeholder="" id="expense" value="{{ $activityreport->expense }}" required>
                              </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="card">
                      <h5 class="card-header">
                        <span class="reqMark">Participants</span>
                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                          </button>
                        </div>
                      </h5>
                      <div class="card-body">
                        <input type="hidden" id="expectedPaxCounter" name="expectedPaxCounter" value="{{ $activityreport->participants->count() >= 1 ? $activityreport->participants->count() + 1 : 2 }}">
                        <table class="table table-striped table-bordered text-center" id="expectedPaxContainer">
                          <tr>
                            <th rowspan="2" class="bg-info">Office/Organization</th>
                            <th colspan="3" class="bg-info">Target</th>
                            <th colspan="3" class="bg-warning">Actual</th>
                          </tr>
                          <tr>
                            <th class="bg-info">Female</th>
                            <th class="bg-info">Male</th>
                            <th class="bg-info">Total</th>
                            <th class="bg-warning">Female</th>
                            <th class="bg-warning">Male</th>
                            <th class="bg-warning">Total</th>
                          </tr>
                          @if($activityreport->participants->count() >= 1)
                            @foreach ($activityreport->participants as $key => $item)
                            <tr id="expectedPaxContainer{{$key}}">
                              <th>
                                <input type="text" class="form-control" name="expectedPax[{{$key}}][office]" placeholder="Office Name" value="{{ $item->office }}" readonly>
                              </th>
                              <td>
                                <input type="text" class="form-control calculate-pax" name="expectedPax[{{$key}}][female]" id="female{{$key}}" data-item_no="{{$key}}" value="{{ $item->female }}" readonly>
                              </td>
                              <td>
                                <input type="text" class="form-control calculate-pax" name="expectedPax[{{$key}}][male]" id="male{{$key}}" data-item_no="{{$key}}" value="{{ $item->male }}" readonly>
                              </td>
                              <td>
                                <input type="text" class="form-control" name="expectedPax[{{$key}}][total_pax]" id="total_pax{{$key}}" value="{{ $item->female + $item->male }}" readonly>
                              </td>
                              <td>
                                <input type="text" class="form-control calculate-pax" name="expectedPax[{{$key}}][actual_female]" id="female{{$key}}actual" data-item_no="{{$key}}actual" value="{{ $item->actual_female ? $item->actual_female : '0' }}" min="0" required>
                              </td>
                              <td>
                                <input type="text" class="form-control calculate-pax" name="expectedPax[{{$key}}][actual_male]" id="male{{$key}}actual" data-item_no="{{$key}}actual" value="{{ $item->actual_male ? $item->actual_male : '0' }}" min="0" required>
                              </td>
                              <td>
                                <input type="text" class="form-control" name="expectedPax[{{$key}}][actual_total_pax]" id="total_pax{{$key}}actual" value="{{ $item->actual_female + $item->actual_male }}" readonly>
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
                                 <td>
                                  <input type="text" class="form-control calculate-pax" name="expectedPax[{{$i}}][actual_female]" id="female{{$i}}actual" data-item_no="{{$i}}actual" value="0" min="0">
                                </td>
                                <td>
                                  <input type="text" class="form-control calculate-pax" name="expectedPax[{{$i}}][actual_male]" id="male{{$i}}actual" data-item_no="{{$i}}actual" value="0" min="0">
                                </td>
                                <td>
                                  <input type="text" class="form-control" name="expectedPax[{{$i}}][actual_total_pax]" id="total_pax{{$i}}actual" readonly>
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
                         <table class="table table-striped table-bordered">
                          <tr>
                            <th>
                              <p><i>Persons with Disabilities</i></p>
                            </th>
                            <td>
                              <input type="text" class="form-control calculate-pax" name="pwd_female" id="femalepwd" data-item_no="pwd" value="{{ $activityreport->pwd_female }}" min="0" readonly>
                            </td>
                            <td>
                              <input type="text" class="form-control calculate-pax" name="pwd_male" id="malepwd" data-item_no="pwd" value="{{ $activityreport->pwd_male }}" min="0" readonly>
                            </td>
                            <td>
                              <input type="text" class="form-control" id="total_paxpwd" value="{{ $activityreport->pwd_female + $activityreport->pwd_male }}" readonly>
                            </td>
                            <td>
                              <input type="text" class="form-control calculate-pax" name="actual_pwd_female" id="femalepwdactual" data-item_no="pwdactual" value="{{ $activityreport->actual_pwd_female }}" min="0" required>
                            </td>
                            <td>
                              <input type="text" class="form-control calculate-pax" name="actual_pwd_male" id="malepwdactual" data-item_no="pwdactual" value="{{ $activityreport->actual_pwd_male }}" min="0" required>
                            </td>
                            <td>
                              <input type="text" class="form-control" id="total_paxpwdactual" value="{{ $activityreport->actual_pwd_female + $activityreport->actual_pwd_male }}" readonly>
                            </td>
                          </tr>
                        </table>
                      </div>
                    </div>
                  </section>
                  <h3>Part 2: Activity Description</h3>
                  <section>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="card">
                          <h5 class="card-header">
                            <span class="reqMark">I. RATIONALE</span>
                            <div class="card-tools">
                              <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                              </button>
                            </div>
                          </h5>
                          <div class="card-body">
                            <div class="form-group row">
                              <div class="col-md-12">
                                <input type="hidden" name="rationale" value="{!! $activityreport->rationale !!}">
                               {!! $activityreport->rationale !!}
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="card">
                          <h5 class="card-header">
                            <span class="reqMark">II. OBJECTIVES</span>
                            <div class="card-tools">
                              <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                              </button>
                            </div>
                          </h5>
                          <div class="card-body">
                            <div class="form-group row">
                              <div class="col-md-12">
                               <input type="hidden" name="objectives" value="{!! $activityreport->objectives !!}">
                               {!! $activityreport->objectives !!}
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="card">
                      <h5 class="card-header">
                        <span class="reqMark">III. ACTUAL OUTPUTS</span> <small class="font-italic">(Description and enumeration of actual outputs. Include here results of pre- and post-tests for training activities. Include deviations, if any.)</small>
                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                          </button>
                        </div>
                      </h5>
                      <div class="card-body">
                        <div class="form-group row">
                          <div class="col-md-12">
                           <textarea class="form-control textarea" name="actual_output" id="actual_output" rows="5" required>{!! $activityreport->actual_output !!}</textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="card">
                      <h5 class="card-header">
                        <span class="reqMark">IV. CHALLENGES MET</span> <small class="font-italic">(Discuss here deviations as well)</small>
                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                          </button>
                        </div>
                      </h5>
                      <div class="card-body">
                        <input type="hidden" id="challengesCounter" name="challengesCounter" value="{{ $activityreport->challenges->count() >= 1 ? $activityreport->challenges->count() + 1 : 2 }}">
                        <table class="table table-striped table-bordered" id="challengesContainer">
                          <tr class="bg-info">
                            <th>Challenge</th>
                            <th>Actions Taken</th>
                            <th>Recommendations</th>
                            <th>Action</th>
                          </tr>
                          @if($activityreport->challenges->count() >= 1)
                            @foreach ($activityreport->challenges as $key => $item)
                              <tr id="challengesContainer{{$key}}">
                                <td>
                                  <textarea class="form-control" name="challenges[{{$key}}][challenges]" rows="5">{{ $item->challenges }}</textarea>
                                </td>
                                <td>
                                  <textarea class="form-control" name="challenges[{{$key}}][actions_taken]" rows="5">{{ $item->actions_taken }}</textarea>
                                </td>
                                <td>
                                  <textarea class="form-control" name="challenges[{{$key}}][recommendations]" rows="5">{{ $item->recommendations }}</textarea>
                                </td>
                                <td style="width:2px">
                                  <div class="btn-group btn-group-sm">
                                    <button type="button" value="challengesContainer{{$key}}" class="btn btn-danger btnClose" aria-label="Close">
                                      <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                                    </button>
                                  </div>
                                </td>
                              </tr>
                            @endforeach
                          @else
                            @for ($i = 0; $i < 2; $i++)
                              <tr id="challengesContainer{{$i}}">
                                <td>
                                  <textarea class="form-control" name="challenges[{{$i}}][challenges]" rows="5"></textarea>
                                </td>
                                <td>
                                  <textarea class="form-control" name="challenges[{{$i}}][actions_taken]" rows="5"></textarea>
                                </td>
                                <td>
                                  <textarea class="form-control" name="challenges[{{$i}}][recommendations]" rows="5"></textarea>
                                </td>
                                <td style="width:2px">
                                  <div class="btn-group btn-group-sm">
                                    <button type="button" value="challengesContainer{{$i}}" class="btn btn-danger btnClose" aria-label="Close">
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
                            <button type="button" class="btn btn-success btn-sm mt-2" id="addChallenges"><i class="fas fa-plus"></i></button>
                            <span class="ml-2"><i>Click <i class="fas fa-plus"></i> button to add another row.</i></span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </section>
                  <h3>Part 3: Workplan</h3>
                  <section>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="card">
                          <h5 class="card-header">
                          <span class="reqMark">V. GOOD PRACTICES AND LESSONS</span> <small class="font-italic">(Description of the Practice/Lesson)</small>
                            <div class="card-tools">
                              <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                              </button>
                            </div>
                          </h5>
                          <div class="card-body">
                            <div class="form-group row">
                              <div class="col-md-12">
                               <textarea class="form-control textarea" name="good_practices" rows="5" required>{!! $activityreport->good_practices !!}</textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="card">
                          <h5 class="card-header">
                           <span class="reqMark">VI. ACTIVITY EVALUATION</span> <small class="font-italic">(Results of Post-Activity Evaluation)</small>
                            <div class="card-tools">
                              <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                              </button>
                            </div>
                          </h5>
                          <div class="card-body">
                            <div class="form-group row">
                              <div class="col-md-12">
                               <textarea class="form-control textarea" name="activity_evaluation" rows="5" required>{!! $activityreport->activity_evaluation !!}</textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="card">
                      <h5 class="card-header">
                       <span class="reqMark">VII. FEEDBACK FROM PARTICIPANTS</span> <small class="font-italic">(A quote or 2 from the participants, can be from the post activity evaluation, captured during sharing of insights, etc.)</small>
                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                          </button>
                        </div>
                      </h5>
                      <div class="card-body">
                        <div class="form-group row">
                          <div class="col-md-12">
                           <textarea class="form-control textarea" name="feedback" rows="5" required>{!! $activityreport->feedback !!}</textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="card">
                      <h5 class="card-header">
                       VIII. PHOTOS WITH CAPTIONS <br> <small class="font-italic">(Select <b>Top 3</b> photos, preferably action photos, with captured branding. Use the <i class="far fa-image"></i> Picture icon to upload a photo. Please resize your photo to a maximum dimension of 400x200.)</small>
                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                          </button>
                        </div>
                      </h5>
                      <div class="card-body">
                        <input type="hidden" id="photoCounter" name="photoCounter" value="{{ $activityreport->photos->count() >= 1 ? $activityreport->photos->count() + 1 : 2 }}">
                        <table class="table table-bordered" style="width:100%" id="photoContainer">
                          <tr class="bg-info">
                            <th>Photo Caption</th>
                            <th>Url Link</th>
                          </tr>
                          @if($activityreport->photos->count() >= 1)
                            @foreach ($activityreport->photos as $key => $item)
                              <tr id="photoContainer{{$key}}">
                                 <td><textarea class="form-control textarea" name="photo[{{$key}}][caption]">{{ $item->caption }}</textarea></td>
                                <td>
                                  <input type="text" class="form-control" name="photo[{{$key}}][link]" value="{{ $item->link }}">
                                </td>
                              </tr>
                            @endforeach
                          @endif
                          @for ($i = $activityreport->photos->count(); $i < 3; $i++)
                            <tr id="photoContainer{{$i}}">
                              <td><textarea class="form-control textarea" name="photo[{{$i}}][caption]"></textarea></td>
                              <td><input type="text" class="form-control" name="photo[{{$i}}][link]" placeholder="https://sharepoint.com/sites/MEAL/Documents/MOVs/ActivityName/photos/image.png"></td>
                            </tr>
                          @endfor
                        </table>
                      </div>
                    </div>
                    <div class="card">
                      <h5 class="card-header">
                       <span class="reqMark">IX. NEXT STEPS/FOLLOW-THROUGH ACTIVITIES</span>
                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                          </button>
                        </div>
                      </h5>
                      <div class="card-body">
                        <div class="form-group row">
                          <div class="col-md-12">
                           <textarea class="form-control textarea" name="next_steps" rows="5" required>{!! $activityreport->next_steps !!}</textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="card">
                      <h5 class="card-header">
                        Attachments <small class="font-italic">(Provide the SharePoint link for each supporting document listed below.)</small>
                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                          </button>
                        </div>
                      </h5>
                      <div class="card-body">
                        <table class="table table-striped table-bordered" style="width:100%">
                          <tr class="bg-info">
                            <th style="width: 30%;">Document Title</th>
                            <th>Url Link</th>
                          </tr>
                          <tr id="attendanceLink">
                            <th class="reqMark">1. Scanned Signed Attendance Sheets</th>
                            <td><input type="text" class="form-control" name="attendance_link" placeholder="https://sharepoint.com/sites/MEAL/Documents/MOVs/ActivityName/scanned_attendance/pdf" value="{{ $activityreport->attendance_link }}" required></td>
                          </tr>
                          <tr id="documentationLink">
                            <th class="reqMark">2. Minutes/Documentation of the Activity</th>
                            <td><input type="text" class="form-control" name="documentation_link" placeholder="https://sharepoint.com/sites/MEAL/Documents/MOVs/ActivityName/activity_documentaion.pdf" value="{{ $activityreport->documentation_link }}" required></td>
                          </tr>
                          <tr id="photosLink">
                            <th class="reqMark">3. Photos</th>
                            <td><input type="text" class="form-control" name="photos_link" placeholder="https://sharepoint.com/sites/MEAL/Documents/MOVs/ActivityName/photos" value="{{ $activityreport->photos_link }}" required></td>
                          </tr>
                          <tr id="slidesLink">
                            <th>4. Slide decks (optional)</th>
                            <td><input type="text" class="form-control" name="slides_link" placeholder="https://sharepoint.com/sites/MEAL/Documents/MOVs/ActivityName/presentation.pptx" value="{{ $activityreport->slides_link }}"></td>
                          </tr>
                          <tr id="notesLink">
                            <th class="reqMark">5. Notes on the activity debriefs</th>
                            <td><input type="text" class="form-control" name="notes_link" placeholder="https://sharepoint.com/sites/MEAL/Documents/MOVs/ActivityName/notes.pdf" value="{{ $activityreport->notes_link }}" required></td>
                          </tr>
                        </table>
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
                        <input type="hidden" id="annexCounter" name="annexCounter" value="{{ $activityreport->annexes->count() >= 1 ? $activityreport->annexes->count() + 1 : 2 }}">
                        <table class="table table-striped table-bordered" style="width:100%" id="annexContainer">
                          <tr class="bg-info">
                            <th style="width: 30%;">Document Title</th>
                            <th>Url Link</th>
                            <th>Action</th>
                          </tr>
                          @if($activityreport->annexes->count()>=1)
                            @foreach ($activityreport->annexes as $key => $item)
                              <tr id="annexContainer{{$key}}">
                                <td><input type="text" class="form-control" name="annex[{{$key}}][document_title]" value="{{$item->document_title}}" placeholder="Document name"></td>
                                <td><input type="text" class="form-control" name="annex[{{$key}}][link]" value="{{$item->link}}" placeholder="https://sharepoint.com/sites/MEAL/Documents/MOVs/ActivityName/concept_note.pdf"></td>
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
                                <td><input type="text" class="form-control" name="annex[{{$i}}][link]" placeholder="https://sharepoint.com/sites/MEAL/Documents/MOVs/ActivityName/concept_note.pdf"></td>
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
            @if($activityreport->status=='active')
              <button type="button" id="SaveBtn" class="btn btn-primary btn-md btn-block" data-dismiss="modal"> Save</button>
            @else
              <button type="button" id="ReviseBtn" class="btn btn-primary btn-md btn-block" data-dismiss="modal"> Save Revision</button>
            @endif
            <button type="button" id="SubmitBtn" class="btn btn-success btn-md btn-block" data-dismiss="modal" {{ $activityreport->status!='active' ? 'disabled' : '' }}>Submit</button>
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
  {!! Html::script('plugins/daterangepicker/daterangepicker.js') !!}
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.13.4/jquery.mask.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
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

        window.location.href = "{{ route('activity-report.index') }}";  
        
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

    $('#expense').mask("#,##0.00", {
      translation: {
          '.': {
              pattern: /[.]/,
              fallback: '.'
          },
      },
      reverse: true
    });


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