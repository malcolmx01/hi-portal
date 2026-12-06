@if($activitydesign->status=='approved' || $activitydesign->status=='disapproved' || $activitydesign->status=='endorsed')
  <table class="table table-striped table-bordered">
    @if($activitydesign->status=='approved')
      <tr class="bg-success" style="background-color: rgba(40, 167, 69, 0.8) !important;">
        <th>Activity Design{{!$activitydesign->endorsedby ? ' and Budget' : ''}} Approved By</th>
        <td>{{ $activitydesign->endorsedby ? mb_strtoupper($activitydesign->endorsedby->fullname, 'UTF-8') : mb_strtoupper($activitydesign->approvedby->fullname, 'UTF-8') }}</td>
        <th>Date</th>
        <td>{{ date('F j, Y', strtotime($activitydesign->endorsed_date)) }} ({{ $activitydesign->endorsed_date->diffForHumans() }})</td>
      </tr>
      @if($activitydesign->endorsedby)
        <tr class="bg-success" style="background-color: rgba(40, 167, 69, 0.8) !important;">
          <th>Budget Approved By</th>
          <td>{{ mb_strtoupper($activitydesign->approvedby->fullname, 'UTF-8') }}</td>
          <th>Date</th>
          <td>{{ date('F j, Y', strtotime($activitydesign->approved_date)) }} ({{ $activitydesign->approved_date->diffForHumans() }})</td>
        </tr>
      @endif
    @elseif($activitydesign->status=='endorsed')
      <tr class="bg-warning" style="background-color: rgba(255, 193, 7, 0.8) !important;">
        <th colspan="2">Waiting for Budget Approval</th>
      </tr>
    @endif
  </table>
  <hr>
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
      <td colspan="2"><a href="{{ route('activity-design.pdf', Hashids::encode($activitydesign->id)) }}" title="View Activity Design" target="_blank"><i class="fas fa-file-pdf"></i> {{ $activitydesign->activity_title }} </a></td>
      <th colspan="2">Activity Code</th>
      <td colspan="2">{{ $activitydesign->activity_code }}</td>
    </tr>
    <tr>
      <th colspan="2">Project Name</th>
      <td colspan="6">{{ $activitydesign->project->name }}</td>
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
      <th colspan="2">Proposed Activity Dates</th>
      <td colspan="2">{{ $activitydesign->alldates }}</td>
      <th colspan="2">Budget</th>
      <td colspan="2">{{ getFormattedNumber($activitydesign->budget) }}</td>
    </tr>
    <tr>
      <th colspan="2">Venue/Location:</th>
      <td colspan="2">{{ $activitydesign->location }}</td>
      <th colspan="2">Activity Level:</th>
      <td colspan="2">{{ $activitydesign->level=='city' ? "City/Municipality" : ucwords($activitydesign->level) }}</td>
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
        @if($activitydesign->budget > $activitydesign->supervisor->threshold->budget)
          @if($activitydesign->budget > $activitydesign->supervisor->sups->threshold->budget)
            <br>{{ mb_strtoupper($activitydesign->project->budgetapprover->full_name, 'UTF-8') }}
          @else
            <br>{{ mb_strtoupper($activitydesign->supervisor->sups->full_name, 'UTF-8') }}
          @endif
        @endif
      </td>
    </tr>
  </table>
@else
  <form id="storeData" method="post" enctype="multipart/form-data" action="{{ route('activity-design.contribute', Hashids::encode($activitydesign->id)) }}">
    @csrf
    @method('PUT')
    <div>
       <div class="overlay" id="loader">
        <div class="m-loader mr-4">
          <svg class="m-circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="4" stroke-miterlimit="10"/>
          </svg>
        </div>
        <h3 class="l-text">Loading...</h3>
      </div>
      <h3>ACTIVITY PROFILE</h3>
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
            <div class="table-responsive">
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
                  <td colspan="2"><a href="{{ route('activity-design.pdf', Hashids::encode($activitydesign->id)) }}" title="View Activity Design" target="_blank"><i class="fas fa-file-pdf"></i> {{ $activitydesign->activity_title }} </a></td>
                  <th colspan="2">Activity Code</th>
                  <td colspan="2">{{ $activitydesign->activity_code }}</td>
                </tr>
                <tr>
                  <th colspan="2">Project Name</th>
                  <td colspan="6">{{ $activitydesign->project->name }}</td>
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
                  <th colspan="2">Proposed Activity Dates</th>
                  <td colspan="2">{{ $activitydesign->alldates }}</td>
                  <th colspan="2">Budget</th>
                  <td colspan="2">{{ getFormattedNumber($activitydesign->budget) }}</td>
                </tr>
                <tr>
                  <th colspan="2">Venue/Location:</th>
                  <td colspan="2">{{ $activitydesign->location }}</td>
                  <th colspan="2">Activity Level:</th>
                  <td colspan="2">{{ $activitydesign->level=='city' ? "City/Municipality" : ucwords($activitydesign->level) }}</td>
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
                    @if($activitydesign->budget > $activitydesign->supervisor->project->budget_threshold)
                      <br>{{ mb_strtoupper($activitydesign->project->budgetapprover->full_name, 'UTF-8') }}
                    @endif
                  </td>
                </tr>
              </table>
            </div>
          </div>
        </div>
        <div class="card">
          <h5 class="card-header">
            Target Participants
            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
              </button>
            </div>
          </h5>
          <div class="card-body">
            <div class="row">
              <div class="col">
                <table class="table table-striped table-bordered">
                  <tr>
                    <th>Office/Organization</th>
                    <th class="text-center">Female</th>
                    <th class="text-center">Male</th>
                    <th class="text-center">Total</th>
                  </tr>
                  @if($activitydesign->participants->count() > 0 || ($activitydesign->pwd_male+$activitydesign->pwd_female) > 0)
                    @if($activitydesign->participants->count() > 0)
                      @foreach ($activitydesign->participants as $participant)
                        <tr>
                          <th>
                           {{ $participant->office }}
                          </th>
                          <td class="text-center">
                            {{ $participant->female }}
                          </td>
                          <td class="text-center">
                            {{ $participant->male }}
                          </td>
                          <td class="text-center">
                           {{ $participant->female + $participant->male }}
                          </td>
                        </tr>
                      @endforeach
                    @endif
                    @if(($activitydesign->pwd_male+$activitydesign->pwd_female) > 0)
                      <tr>
                        <th>
                         Persons with Disabilities
                        </th>
                        <td class="text-center">
                          {{ $activitydesign->pwd_female }}
                        </td>
                        <td class="text-center">
                          {{ $activitydesign->pwd_male }}
                        </td>
                        <td class="text-center">
                         {{ $activitydesign->pwd_female + $activitydesign->pwd_male }}
                        </td>
                      </tr>
                    @endif
                  @else
                    <tr>
                      <td colspan="4">
                        No Target Participants
                      </td>
                    </tr>
                  @endif
                </table>
              </div>
            </div>
          </div>
        </div>
      </section>
      <h3>I. RATIONALE</h3>
      <section>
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
               <textarea class="form-control textarea" name="rationale" id="rationale" height="150" required>{!! $activitydesign->rationale !!}</textarea>
              </div>
            </div>
          </div>
        </div>
      </section>
      <h3>II. OBJECTIVES</h3>
      <section>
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
               <textarea class="form-control textarea" name="objectives" id="objectives" rows="25" required>{!! $activitydesign->objectives !!}</textarea>
              </div>
            </div>
          </div>
        </div>
      </section>
      <h3>III. EXPECTED OUTPUTS</h3>
      <section>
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
                   <textarea class="form-control textarea" name="expected_output" id="expected_output" rows="25" required>{!! $activitydesign->expected_output !!}</textarea>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <h3>IV. ACTIVITY AGENDA</h3>
      <section>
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
                   <textarea class="form-control textarea" name="activity_agenda" id="activity_agenda" rows="15" required>{!! $activitydesign->activity_agenda !!}</textarea>
                  </div>
                </div>
                <input type="hidden" id="subActivityCounter" name="subActivityCounter" value="{{ $activitydesign->subactivities->count() >= 1 ? $activitydesign->subactivities->count() + 1 : 2 }}">
                <div class="table-responsive">
                  <table class="table table-striped table-bordered" id="subActivityContainer">
                    <tr class="bg-info">
                      <th>Date/s</th>
                      <th style="width: 15%;">Time</th>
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
                            <textarea class="form-control" name="subActivity[{{$key}}][sub_activity]" rows="10">{!! $item->sub_activity !!}</textarea>
                          </td>
                          <td>
                            <textarea class="form-control" name="subActivity[{{$key}}][methodology]" rows="10">{!! $item->methodology !!}</textarea>
                          </td>
                          <td>
                            <textarea class="form-control" name="subActivity[{{$key}}][resources]" rows="10">{!! $item->resources !!}</textarea>
                          </td>
                          <td>
                            <textarea class="form-control" name="subActivity[{{$key}}][center]" rows="10">{!! $item->center !!}</textarea>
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
                </div>
                <div class="form-group row">
                  <div class="col-md-12">
                    <button type="button" class="btn btn-success btn-sm mt-2" id="addSubActivity"><i class="fas fa-plus"></i></button>
                    <span class="ml-2"><i>Click <i class="fas fa-plus"></i> button to add another row.</i></span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <h3> V. INDICATIVE WORKPLAN (ARCI)</h3>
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
            <div class="table-responsive">
              <table class="table table-striped table-bordered" id="melplanContainer">
                <tr class="bg-info">
                  <th style="width: 10%;">Stage</th>
                  <th style="width: 30%;">Activity/Tasks</th>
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
                        <textarea class="form-control" name="melplan[{{$key}}][activity]" rows="5">{!! $item->activity !!}</textarea>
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
                        <textarea class="form-control" name="melplan[{{$i}}][activity]" rows="5"></textarea>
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
            </div>
            <div class="form-group row">
              <div class="col-md-12">
                <button type="button" class="btn btn-success btn-sm mt-2" id="addMelPlan"><i class="fas fa-plus"></i></button>
                <span class="ml-2"><i>Click <i class="fas fa-plus"></i> button to add another row.</i></span>
              </div>
            </div>
          </div>
        </div>
      </section>
      <h3> VI. MATERIALS, HUMAN RESOURCES AND OTHER LOGISTICAL REQUIREMENTS</h3>
      <section>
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
              <div class="col">
                <h5 class="reqMark">A. Materials:</h5> 
                <div class="col">
                  <textarea class="form-control textarea" name="materials" rows="15" required>{!! $activitydesign->materials !!}</textarea>
                </div>
              </div>
            </div>
            <div class="row mt-3">
              <div class="col">
                <h5 class="reqMark">B. Human Resources:</h5>
                <div class="col">
                  <textarea class="form-control textarea" name="human_resources" rows="15" required>{!! $activitydesign->human_resources !!}</textarea>
                </div>
              </div>
            </div>
            <div class="row mt-3">
              <div class="col">
                <h5 class="reqMark">C. Logistical Requirements:</h5>
                <div class="col">
                  <textarea class="form-control textarea" name="logistical_need" rows="15" required>{!! $activitydesign->logistical_need !!}</textarea>
                </div>
              </div>
            </div>
            <div class="row mt-3">
              <div class="col-md-12">
                <h5 class="reqMark">D. Indicative Budget:</h5>
                <div class="col">
                  <input type="hidden" id="budgetItemsCounter" name="budgetItemsCounter" value="{{ $activitydesign->budgetitems->count() >= 1 ? $activitydesign->budgetitems->count()+1 : 2 }}">
                  <div class="table-responsive">
                    <table class="table table-striped table-bordered text-center" style="width:100%" id="budgetItemsContainer">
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
                              <input type="text" class="form-control" name="budgetItems[{{$i}}][total]" value="00.0" readonly>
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
                  </div>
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
      </section>
      <h3> VII. RISK MANAGEMENT</h3>
      <section>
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
                  <textarea class="form-control textarea" name="risk" rows="15" required>{!! $activitydesign->risk !!}</textarea>
                </div>
              </div>
              <div class="col-md-6">
                <h5 class="reqMark">Mitigation Plan</h5> 
                <div class="col">
                  <textarea class="form-control textarea" name="mitigation_plan" rows="15" required>{!! $activitydesign->mitigation_plan !!}</textarea>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <h3> ANNEXES</h3>
      <section>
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
@endif

<div id="confirmFormModal" class="modal fade" role="dialog">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Confirmation</h5>
             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
             <span aria-hidden="true">&times;</span>
             </button>
          </div>
          <div class="modal-body">
            Are you sure you want to save changes?
          </div>
          <div class="modal-footer">
            <div class="row">
              <div class="col">
                 <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
              </div>
              <div class="col">
                <button type="button" id="ReviseBtn" class="btn btn-success" data-dismiss="modal">Submit</button>
              </div>
            </div>
          </div>
      </div>
  </div>
</div>