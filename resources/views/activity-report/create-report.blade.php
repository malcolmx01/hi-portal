@extends('layouts.main')

@section('title', "HI Activity Report")

@section('stylesheets')
  {!! Html::style('css/datepicker.min.css') !!}
  {!! Html::style('css/select2.min.css') !!}
  {!! Html::style('css/select2-bootstrap4.min.css') !!}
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
            <div class="container">
              <form class="form-register" id="storeData" method="post" enctype="multipart/form-data" action="{{ route('activity-report.store') }}">
                @csrf
                <input type="hidden" name="action" id="action">
                <input type="hidden" name="activity_code" value="{{$activitydesign->activity_code}}" id="action">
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
                      <div class="form-group row">
                        <div class="col-md-6">
                          <label for="project" class="reqMark">Project Name:</label>
                          <select class="form-control" id="project" name="project_id" required>
                            <option value="">Select project</option>
                            @foreach($projects as $project)
                              <option value="{{ $project->id }}" {{ $activitydesign->project_id==$project->id ? 'selected' : '' }}>{{ $project->short_name }}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="form-group row">
                        <div class="col">
                          <label for="project-output" class="reqMark">Output/s:</label>
                          <select class="form-control" id="project-output" name="output[]" multiple="multiple" required>
                            <option value="">Select output</option>
                            @foreach($activitydesign->project->outputs as $output)
                              <option value="{{ $output->id }}" {{ $activitydesign->projectoutputs->contains($output->id) ? 'selected' : '' }}>{{ $output->output_code }}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="form-group row">
                        <div class="col">
                          <label for="project-activity" class="reqMark">Activity/ies:</label>
                          <select class="form-control" id="project-activity" name="activity[]" multiple="multiple" required>
                            <option value="">Select activity</option>
                            @foreach($activitydesign->project->outputs as $output)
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
                      <div class="form-group row required">
                        <div class="col-md-12">
                          <label for="activity_title" class="reqMark">Activity Title:</label>
                          <input type="text" class="form-control" id="activity_title" name="activity_title" value="{{ $activitydesign->activity_title }}" placeholder="Enter Activity title" required>
                        </div>
                      </div>
                      <div class="form-group row required">
                        <div class="col-md-6" >
                          <label class="reqMark">Target Activity Dates:</label>
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">
                                <i class="far fa-calendar-alt"></i>
                              </span>
                            </div>
                            <input type="text" class="form-control float-top daterange" id="tdaterange" name="tdaterange" value="{{ date('m/d/Y', strtotime($activitydesign->start_date))." - ".date('m/d/Y', strtotime($activitydesign->end_date)) }}" required>
                          </div>
                        </div>
                        <div class="col-md-6" >
                          <label class="reqMark">Actual Activity Dates:</label>
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">
                                <i class="far fa-calendar-alt"></i>
                              </span>
                            </div>
                            <input type="text" class="form-control float-top daterange" id="adaterange" name="adaterange" value="{{ date('m/d/Y', strtotime($activitydesign->start_date))." - ".date('m/d/Y', strtotime($activitydesign->end_date)) }}" required>
                          </div>
                        </div>
                      </div>
                      <div class="form-group row required">
                        <div class="col-md-6">
                          <label for="location">Venue/Location:</label>
                          <input type="text" class="form-control" id="location" name="location" value="{{ $activitydesign->location }}">
                        </div>
                        <div class="col-md-6" >
                            <label for="budget" class="reqMark">Budget:</label>
                            <input type="text" name="budget" class="form-control" placeholder="" min="0" id="budget" value="{{ $activitydesign->budget }}" required>
                        </div>
                      </div>
                       <div class="form-group row required">
                        <div class="col">
                          <label for="location" class="reqMark">Budget Code:</label>
                          <table class="table table-striped">
                            <tr class="text-center">
                              <th>Job</th>
                              <th>Task</th>
                              <th>Site</th>
                              <th>Funding Code</th>
                              <th>Funding Body Section</th>
                            </tr>
                            <tr>
                              <td><input type="text" class="form-control" id="budget_job" name="budget_job" placeholder="###_###" value="{{ explode("/", $activitydesign->budget_code)[0] }}" required></td>
                              <td><input type="text" class="form-control" id="budget_task" name="budget_task" placeholder="####" value="{{ explode("/", $activitydesign->budget_code)[1] }}" required></td>
                              <td><input type="text" class="form-control" id="budget_site" name="budget_site" placeholder="####" value="{{ explode("/", $activitydesign->budget_code)[2] }}" required></td>
                              <td><input type="text" class="form-control" id="budget_fcode" name="budget_fcode" placeholder="####_###" value="{{ explode("/", $activitydesign->budget_code)[3] }}" required></td>
                              <td><input type="text" class="form-control" id="budget_fbody" name="budget_fbody" placeholder="#.#" value="{{ explode("/", $activitydesign->budget_code)[4] }}" required></td>
                          </table>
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
                                  <input type="number" class="form-control calculate-pax" name="expectedPax[{{$key}}][female]" id="female{{$key}}" data-item_no="{{$key}}" value="{{ $item->female }}">
                                </td>
                                <td>
                                  <input type="number" class="form-control calculate-pax" name="expectedPax[{{$key}}][male]" id="male{{$key}}" data-item_no="{{$key}}" value="{{ $item->male }}">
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
                                    <input type="number" class="form-control calculate-pax" name="expectedPax[{{$i}}][female]" id="female{{$i}}" data-item_no="{{$i}}" value="0" min="0">
                                  </td>
                                  <td>
                                    <input type="number" class="form-control calculate-pax" name="expectedPax[{{$i}}][male]" id="male{{$i}}" data-item_no="{{$i}}" value="0" min="0">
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
                           <table class="table table-striped table-bordered">
                            <tr>
                              <th>
                                <p class="form-control"><i>Persons with Disabilities</i></p>
                              </th>
                              <td>
                                <input type="number" class="form-control calculate-pax" name="pwd_female" id="femalepwd" data-item_no="pwd" value="{{ $activitydesign->pwd_female }}" min="0">
                              </td>
                              <td>
                                <input type="number" class="form-control calculate-pax" name="pwd_male" id="malepwd" data-item_no="pwd" value="{{ $activitydesign->pwd_male }}" min="0">
                              </td>
                              <td>
                                <input type="text" class="form-control" id="total_paxpwd" value="{{ $activitydesign->pwd_female + $activitydesign->pwd_male }}" readonly>
                              </td>
                            </tr>
                          </table>
                        </div>
                      </div>
                    </section>
                    <h3>Part 2: Activity Description</h3>
                    <section>
                      <div class="card">
                        <h5 class="card-header">
                          <span class="reqMark">I. RATIONALE</span> <small class="font-italic">(Brief description of the project, activity and how it contributes to the project objectives. Same as in AD.)</small>
                          <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                            </button>
                          </div>
                        </h5>
                        <div class="card-body">
                          <div class="form-group row">
                            <div class="col-md-12">
                             <textarea class="form-control" name="rationale" id="rationale" rows="5" required>{!! strip_tags($activitydesign->rationale) !!}</textarea>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="card">
                        <h5 class="card-header">
                          <span class="reqMark">II. OBJECTIVES</span> <small class="font-italic">(Description and enumeration of the objectives of this activity. Same as in AD.)</small>
                          <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                            </button>
                          </div>
                        </h5>
                        <div class="card-body">
                          <div class="form-group row">
                            <div class="col-md-12">
                             <textarea class="form-control" name="objectives" id="objectives" rows="5" required>{!! strip_tags($activitydesign->objectives) !!}</textarea>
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
                             <textarea class="form-control" name="actual_output" id="actual_output" rows="5" required>{!! strip_tags($activitydesign->actual_output) !!}</textarea>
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
                          <input type="hidden" id="challengesCounter" name="challengesCounter" value="2">
                          <table class="table table-striped table-bordered" id="challengesContainer">
                            <tr class="bg-info">
                              <th>Challenge</th>
                              <th>Actions Taken</th>
                              <th>Recommendations</th>
                              <th>Action</th>
                            </tr>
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
                             <textarea class="form-control" name="good_practices" rows="5" required>{!! strip_tags($activitydesign->good_practices) !!}</textarea>
                            </div>
                          </div>
                        </div>
                      </div>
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
                             <textarea class="form-control" name="activity_evaluation" rows="5" required>{!! strip_tags($activitydesign->activity_evaluation) !!}</textarea>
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
                             <textarea class="form-control" name="feedback" rows="5" required>{!! strip_tags($activitydesign->feedback) !!}</textarea>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="card">
                        <h5 class="card-header">
                         VIII. PHOTOS WITH CAPTIONS <small class="font-italic">(Select photos, preferably action photos, with captured branding)</small>
                          <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                            </button>
                          </div>
                        </h5>
                        <div class="card-body">
                          <input type="hidden" id="photoCounter" name="photoCounter" value="2">
                          <table class="table table-striped table-bordered" style="width:100%" id="photoContainer">
                            <tr class="bg-info">
                              <th>Photo Caption</th>
                              <th>Url Link</th>
                              <th>Action</th>
                            </tr>
                              @for ($i = 0; $i < 2; $i++)
                                <tr id="photoContainer{{$i}}">
                                  <td><textarea class="form-control" name="photo[{{$i}}][caption]"></textarea></td>
                                  <td><input type="text" class="form-control" name="photo[{{$i}}][link]" placeholder="https://drive.google.com/drive/document/photo.png"></td>
                                  <td style="width:2px">
                                    <div class="btn-group btn-group-sm">
                                      <button type="button" value="photoContainer{{$i}}" class="btn btn-danger btnClose" aria-label="Close">
                                        <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                                      </button>
                                    </div>
                                  </td>
                                </tr>
                              @endfor
                          </table>
                          <div class="form-group row">
                            <div class="col-md-12">
                              <button type="button" class="btn btn-success btn-sm mt-2" id="addPhoto"><i class="fas fa-plus"></i></button>
                              <span class="ml-2"><i>Click <i class="fas fa-plus"></i> button to add another row.</i></span>
                            </div>
                          </div>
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
                             <textarea class="form-control" name="next_steps" rows="5" required>{!! strip_tags($activitydesign->next_steps) !!}</textarea>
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
            </div>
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
            <button type="button" id="SaveBtn" class="btn btn-primary btn-md btn-block" data-dismiss="modal"> Save</button>
            <button type="button" id="SubmitBtn" class="btn btn-success btn-md btn-block" data-dismiss="modal">Submit</button>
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
  {!! Html::script('plugins/inputmask/jquery.inputmask.bundle.min.js') !!}
  {!! Html::script('js/ajaxGet/event-get.js') !!}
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


    $('#SubmitBtn').click(function(){
      $('#action').val('submit');
      submitForm(form,'Submitting...');
               
    });

    $('#SaveBtn').click(function(){
      $('#action').val('save');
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
      addRow('{{ route('expected-pax.form') }}',attributes);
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