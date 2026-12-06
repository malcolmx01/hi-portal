@extends('layouts.main')

@section('title', "HI Activity Design")

@section('stylesheets')
  {!! Html::style('css/datepicker.min.css') !!}
  {!! Html::style('css/select2.min.css') !!}
  {!! Html::style('css/select2-bootstrap4.min.css') !!}
  {!! Html::style('css/jquery.steps.css') !!}
  {!! Html::style('plugins/daterangepicker/daterangepicker.css') !!}

  <style type="text/css">
    a[href="#cancel"], #cancel-btn {
       background-color: #5a6268 !important;
    }

  .portal-wrapper {
      margin: 0 auto;
      margin-top: 2%;
  }

  ul[role="tablist"] {
      display: none;
  }

  a[href="#finish"],#top-finish-btn {
   background-color: #0077c8 !important;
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

  .bg-hi {
   background-color: #0077c8 !important;
  }

  #top-finish-btn {
    position: fixed;
    top: 20px; /* distance from the top of the viewport */
    right: 20px; /* distance from the right of the viewport */
    z-index: 1000; /* ensure it's above other content */
    padding: 8px 16px;
    background-color: #4CAF50;
    color: white;
    border: none;
    cursor: pointer;
    border-radius: 4px; /* optional: rounded corners */
    box-shadow: 0 2px 6px rgba(0,0,0,0.3); /* optional: shadow for better visibility */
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
            <h5>Activity Design </h5>
          </div>
          <div class="card-body">
            <form class="form-register" id="storeData" method="post" enctype="multipart/form-data" action="{{ route('activity-design.update', Hashids::encode($activitydesign->id)) }}">
              @csrf
              @method('PUT')

              <div>
                <div class="float-right"><button id="top-finish-btn" class="btn btn-info btn-md mr-2" type="button">Save Changes</button>
                  <a href="{{ route('activity-design.index') }}" id="cancel-btn" class="btn btn-info btn-md" type="button">Cancel</a></div>
                <h3>Part 1: Basic Information</h3>
                <section>
                  <div class="overlay" id="loader">
                    <div class="m-loader mr-4">
                      <svg class="m-circular" viewBox="25 25 50 50">
                        <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="4" stroke-miterlimit="10"/>
                      </svg>
                    </div>
                    <h3 class="l-text">Loading...</h3>
                  </div>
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
                          <tr>
                            <th colspan="2">Activity Title</th>
                            <td colspan="2">{{ $activitydesign->activity_title }}</td>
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
                             <textarea class="form-control" name="rationale" id="rationale" rows="25" required>{!! strip_tags($activitydesign->rationale) !!}</textarea>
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
                             <textarea class="form-control" name="objectives" id="objectives" rows="25" required>{!! strip_tags($activitydesign->objectives) !!}</textarea>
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
                             <textarea class="form-control" name="expected_output" id="expected_output" rows="15" required>{!! strip_tags($activitydesign->expected_output) !!}</textarea>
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
                             <textarea class="form-control" name="activity_agenda" id="activity_agenda" rows="15" required>{!! strip_tags($activitydesign->activity_agenda) !!}</textarea>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <input type="hidden" id="subActivityCounter" name="subActivityCounter" value="{{ $activitydesign->subactivities->count() >= 1 ? $activitydesign->subactivities->count() + 1 : 2 }}">
                  <div class="table-responsive">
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
                              <textarea class="form-control" name="subActivity[{{$key}}][sub_activity]" rows="10">{!! strip_tags($item->sub_activity) !!}</textarea>
                            </td>
                            <td>
                              <textarea class="form-control" name="subActivity[{{$key}}][methodology]" rows="10">{!! strip_tags($item->methodology) !!}</textarea>
                            </td>
                            <td>
                              <textarea class="form-control" name="subActivity[{{$key}}][resources]" rows="10">{!! strip_tags($item->resources) !!}</textarea>
                            </td>
                            <td>
                              <textarea class="form-control" name="subActivity[{{$key}}][center]" rows="10">{!! strip_tags($item->center) !!}</textarea>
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
                      </div>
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
                            <textarea class="form-control" name="materials" rows="15" required>{!! strip_tags($activitydesign->materials) !!}</textarea>
                          </div>
                        </div>
                        <div class="col-md-4">
                          <h5 class="reqMark">B. Human Resources:</h5>
                          <p class="font-italic">(If with Human Resources, TOR is required)</p>
                          <div class="col">
                            <textarea class="form-control" name="human_resources" rows="15" required>{!! strip_tags($activitydesign->human_resources) !!}</textarea>
                          </div>
                        </div>
                        <div class="col-md-4">
                          <h5 class="reqMark">C. Logistical Requirements:</h5>
                          <p class="font-italic">(Completion of the accessibility checklist will be included here)</p>
                          <div class="col">
                            <textarea class="form-control" name="logistical_need" rows="15" required>{!! strip_tags($activitydesign->logistical_need) !!}</textarea>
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
                                  <th colspan="4">Budget Code</th>
                                  <th rowspan="2">Action</th>
                                </tr>
                                <tr class="bg-info">
                                  <th>Job</th>
                                  <th>Task</th>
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
                                        <input type="text" class="form-control" name="budgetItems[{{$key}}][job]" placeholder="###_###" value="{{ explode("/", $item->budget_code)[0] }}">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$key}}][task]" placeholder="####" value="{{ explode("/", $item->budget_code)[1] }}">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$key}}][funding]" placeholder="####_###" value="{{ explode("/", $item->budget_code)[2] }}">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control" name="budgetItems[{{$key}}][funding_line]" placeholder="#.#" value="{{ explode("/", $item->budget_code)[3] }}">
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
                            <textarea class="form-control" name="risk" rows="15" required>{!! strip_tags($activitydesign->risk) !!}</textarea>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <h5 class="reqMark">Mitigation Plan</h5> 
                          <div class="col">
                            <textarea class="form-control" name="mitigation_plan" rows="15" required>{!! strip_tags($activitydesign->mitigation_plan) !!}</textarea>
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
  {!! Html::script('plugins/daterangepicker/daterangepicker.js') !!}
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.13.4/jquery.mask.min.js"></script>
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


  form.validate({
      errorPlacement: function errorPlacement(error, element) { element.after(error); },
      rules: {
        email: {
          pattern: /^[a-zA-Z0-9_.+-]+@(?:[a-zA-Z0-9-]+\.)/
        },
        purpose: {
          required: true
        },
        actual_results: {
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

       $('#confirmModal').modal('show');
        
      }
  });

  $("#top-finish-btn").on("click", function() {
      form.validate().settings.ignore = ":disabled,:hidden";

      if(form.valid()) {

        $('#confirmModal').modal('show');
        
      }else {
        return false;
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