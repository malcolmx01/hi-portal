@if($activityreport->status=='approved' || $activityreport->status=='disapproved')
  <table class="table table-striped table-bordered">
    @if($activityreport->status=='approved')
      <tr>
        <th colspan="2">Approved By</th>
        <td colspan="2">{{ mb_strtoupper($activityreport->supervisor->full_name, 'UTF-8') }}</td>
        <th colspan="2">Approved Date</th>
        <td colspan="2">{{ date('F j, Y', strtotime($activityreport->approved_date)) }} ({{ $activityreport->approved_date->diffForHumans() }})</td>
      </tr>
    @endif
    @if($activityreport->status!='active')
      <tr>
        <th colspan="2">Submitted By</th>
        <td colspan="2">{{ mb_strtoupper($activityreport->full_name, 'UTF-8') }}</td>
        <th colspan="2">Submission Date</th>
        <td colspan="2">{{ date('F j, Y', strtotime($activityreport->submission_date)) }} ({{ $activityreport->submission_date->diffForHumans() }})</td>
      </tr>
    @endif
    <tr>
      <th colspan="2">Activity Title</th>
      <td colspan="2"><a href="{{ route('activity-report.pdf', Hashids::encode($activityreport->id)) }}" title="View Activity Report" target="_blank"><i class="fas fa-file-pdf"></i> {{ $activityreport->activity_title }} </a></td>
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
      <th colspan="2">Actual Activity Dates</th>
      <td colspan="2">{{ $activityreport->allactualdates }}</td>
      <th colspan="2">Actual Expense (PHP)</th>
      <td colspan="2">{{ $activityreport->expense }}</td>
    </tr>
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
  </table>
@else
  <form class="form-register" id="storeData" method="post" enctype="multipart/form-data" action="{{ route('activity-report.contribute', Hashids::encode($activityreport->id)) }}">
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
        <h3>ACTIVITY PROFILE</h3>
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
                  <td colspan="2"><a href="{{ route('activity-report.pdf', Hashids::encode($activityreport->id)) }}" title="View Activity Report" target="_blank"><i class="fas fa-file-pdf"></i> {{ $activityreport->activity_title }} </a></td>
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
                  <th colspan="2">Target Dates</th>
                  <td colspan="2">{{ $activityreport->alltargetdates }}</td>
                  <th colspan="2">Budget</th>
                  <td colspan="2">{{ getFormattedNumber($activityreport->budget) }}</td>
                </tr>
                <tr>
                  <th colspan="2">Actual Dates</th>
                  <td colspan="2">{{ $activityreport->allactualdates }}</td>
                  <th colspan="2">Actual Expense</th>
                  <td colspan="2">{{ getFormattedNumber($activityreport->expense) }}</td>
                </tr>
                <tr>
                  <th colspan="2">Actual Venue</th>
                  <td colspan="6">{{ $activityreport->location }}</td>
                </tr>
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
              </table>
              <hr>
            </div>
          </div>
          <div class="card">
            <h5 class="card-header">
              <span>Participants</span>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                </button>
              </div>
            </h5>
            <div class="card-body">
              <table class="table table-striped table-bordered text-center">
                <tr>
                  <th rowspan="2" class="text-left">Office/Organization</th>
                  <th colspan="3">Target</th>
                  <th colspan="3">Actual</th>
                </tr>
                <tr>
                  <th>Female</th>
                  <th>Male</th>
                  <th>Total</th>
                  <th>Female</th>
                  <th>Male</th>
                  <th>Total</th>
                </tr>
                  @foreach ($activityreport->participants as $participant)
                  <tr>
                    <th class="text-left">
                      {{ $participant->office }}
                    </th>
                    <td>
                      {{ $participant->female }}
                    </td>
                    <td>
                      {{ $participant->male }}
                    </td>
                    <td>
                      {{ $participant->female + $participant->male }}
                    </td>
                    <td>
                      {{ $participant->actual_female }}
                    </td>
                    <td>
                      {{ $participant->actual_male}}
                    </td>
                    <td>
                      {{ $participant->actual_female + $participant->actual_male }}
                    </td>
                  </tr>
                  @endforeach
                  <tr>
                    <th class="text-left">
                      <p><i>Persons with Disabilities</i></p>
                    </th>
                    <td>
                      {{ $activityreport->pwd_female }}
                    </td>
                    <td>
                      {{ $activityreport->pwd_male }}
                    </td>
                    <td>
                      {{ $activityreport->pwd_female + $activityreport->pwd_male }}
                    </td>
                    <td>
                      {{ $activityreport->actual_pwd_female }}
                    </td>
                    <td>
                      {{ $activityreport->actual_pwd_male }}
                    </td>
                    <td>
                      {{ $activityreport->actual_pwd_female + $activityreport->actual_pwd_male }}
                    </td>
                  </tr>
              </table>
            </div>
          </div>
        </section>
        <h3>I. RATIONALE</h3>
        <section>
          <div class="card">
            <h5 class="card-header">
              <span class="reqMark">I. RATIONALE</span> <small class="font-italic">(From the Activity Design)</small>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                </button>
              </div>
            </h5>
            <div class="card-body">
              <div class="form-group row">
                <div class="col-md-12">
                 {!! $activityreport->rationale !!}
                </div>
              </div>
            </div>
          </div>
        </section>
        <h3>II. OBJECTIVES</h3>
        <section>
          <div class="card">
            <h5 class="card-header">
              <span class="reqMark">II. OBJECTIVES</span> <small class="font-italic">(From the Activity Design)</small>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                </button>
              </div>
            </h5>
            <div class="card-body">
              <div class="form-group row">
                <div class="col-md-12">
                 {!! $activityreport->objectives !!}
                </div>
              </div>
            </div>
          </div>
        </section>
        <h3>III. ACTUAL OUTPUTS</h3>
        <section>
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
        </section>
        <h3>IV. CHALLENGES MET</h3>
        <section>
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
                        <textarea class="form-control" name="challenges[{{$key}}][challenges]" rows="10">{{ $item->challenges }}</textarea>
                      </td>
                      <td>
                        <textarea class="form-control" name="challenges[{{$key}}][actions_taken]" rows="10">{{ $item->actions_taken }}</textarea>
                      </td>
                      <td>
                        <textarea class="form-control" name="challenges[{{$key}}][recommendations]" rows="10">{{ $item->recommendations }}</textarea>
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
        <h3>V. GOOD PRACTICES AND LESSONS</h3>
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
                 <textarea class="form-control textarea" name="good_practices" rows="5" required>{!! $activityreport->good_practices !!}</textarea>
                </div>
              </div>
            </div>
          </div>
        </section>
        <h3>VI. ACTIVITY EVALUATION</h3>
        <section>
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
        </section>
        <h3>VII. FEEDBACK FROM PARTICIPANTS</h3>
        <section>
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
        </section>
        <h3>VIII. PHOTOS WITH CAPTIONS</h3>
        <section>
          <div class="card">
            <h5 class="card-header">
             VIII. PHOTOS WITH CAPTIONS <br> <small class="font-italic">(Select <b>Top 3</b> photos, preferably action photos, with captured branding. Use the <i class="far fa-image"></i> Picture icon to upload a photo. Please resize your photo to a maximum dimension of 400x200.)</small>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                </button>
              </div>
            </h5>
            <div class="card-body">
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
        </section>
        <h3>IX. NEXT STEPS/FOLLOW-THROUGH ACTIVITIES</h3>
        <section>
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
        </section>
        <h3>ATTACHMENTS AND ANNEXES</h3>
        <section>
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
                  <td><input type="text" class="form-control" name="attendance_link" placeholder="https://sharepoint.com/sites/MEAL/Documents/MOVs/ActivityName/scanned_attendance/pdf" value="{{ $activityreport->attendance_link }}"></td>
                </tr>
                <tr id="documentationLink">
                  <th class="reqMark">2. Minutes/Documentation of the Activity</th>
                  <td><input type="text" class="form-control" name="documentation_link" placeholder="https://sharepoint.com/sites/MEAL/Documents/MOVs/ActivityName/activity_documentaion.pdf" value="{{ $activityreport->documentation_link }}"></td>
                </tr>
                <tr id="photosLink">
                  <th class="reqMark">3. Photos</th>
                  <td><input type="text" class="form-control" name="photos_link" placeholder="https://sharepoint.com/sites/MEAL/Documents/MOVs/ActivityName/photos" value="{{ $activityreport->photos_link }}"></td>
                </tr>
                <tr id="slidesLink">
                  <th>4. Slide decks (optional)</th>
                  <td><input type="text" class="form-control" name="slides_link" placeholder="https://sharepoint.com/sites/MEAL/Documents/MOVs/ActivityName/presentation.pptx" value="{{ $activityreport->slides_link }}"></td>
                </tr>
                <tr id="notesLink">
                  <th class="reqMark">5. Notes on the activity debriefs</th>
                  <td><input type="text" class="form-control" name="notes_link" placeholder="https://sharepoint.com/sites/MEAL/Documents/MOVs/ActivityName/notes.pdf" value="{{ $activityreport->notes_link }}"></td>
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