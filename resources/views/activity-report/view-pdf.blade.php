<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>HI Portal PDF Generator</title>
  <style type="text/css">
    table, tr, td, th, p, label, input, li {
      padding-left: 2px;
      font-family:Arial, Helvetica, sans-serif ;
      font-size:12px !important;
    }

    h4, h5 {
      font-family:Arial, Helvetica, sans-serif ;
    }

    .title {
      font-family:"Calibri",sans-serif;
    }

    .center {
      margin-left: auto;
      margin-right: auto;
    }
    p.label {
      font-weight: bold;
      font-size:12px;
    }

    input.boxes {
      margin-top: 4px;
    }

    .remove-border td {
      border-top: none;
      border-bottom: none;
    }

    .remove-bottom-border td {
      border-bottom: none;
    }

    .bg-gray {
      background-color: #1111;
    }

    .text-center {
      text-align: center;
    }

    .text-small-italic {
      font-weight: normal !important;
      font-style: italic !important;
      font-size: 80% !important;
    }
    
    .wrap {
      word-wrap: break-word !important;
    }

    .logo {
      height: 80px !important;
      width: auto;
      display:inline-block;
    }

     #watermark {
      position: fixed;
      top: 35%;
      width: 100%;
      text-align: center;
      opacity: .3;
      transform: rotate(-30deg);
      transform-origin: 50% 50%;
      z-index: 2;
      font-size:100px !important;
    }

  </style>
</head>

<body>
  <main>
      <div style="page-break-inside: avoid">
        <div id="watermark">
          {{ $status ? $status : ''}}
        </div>
        <div style="text-align:center;">
          @include('activity-report.header')
        </div>
        <div style="text-align:center;">
          <h4 style="margin-bottom:0px">
            <b>ACTIVITY REPORT</b>
          </h4>
          <h5 class="title" style="margin-bottom:0px; margin-top:10px">
            <b>{{ $activityreport->activity_title }}</b>
          </h5>
          <p style="margin-top:10px">{{ $activityreport->activity_code }}</p>
        </div>
        <table class="center" border=1 cellspacing=0 cellpadding=0 width="700px">
          <tr>
            <td colspan="7">
              <p class="label">PROJECT PROFILE</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label">Project Name</p>
            </td>
            <td colspan="3"><p>{{ $activityreport->project->name }}</p></td>
            <td colspan="1">
              <p class="label">Project Code</p>
            </td>
            <td colspan="2">
              <p>{{ $activityreport->project->project_code }}</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label">Donor</p>
            </td>
            <td colspan="6">
              <p>{{ $activityreport->project->donor->name }}</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label">Project Area</p>
            </td>
            <td colspan="6">
              <p>{{ $activityreport->project->project_area }}</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label" style="margin-bottom:0px">Implementing Partners</p><small>(if applicable)</small>
            </td>
            <td colspan="6">
              <p>{{ $activityreport->project->partners }}</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label">Target Municipality/ies or Cities</p>
            </td>
            <td colspan="6">
              <p>{{ $activityreport->project->target_city }}</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label">Project Duration</p>
            </td>
            <td colspan="3">
              <p><b>Start Date:</b> {{ $activityreport->project->start_date ? date('M d, Y', strtotime($activityreport->project->start_date)) : "N/A" }}</p>
            </td>
            <td colspan="3">
              <p><b>End Date:</b> {{ $activityreport->project->end_date ? date('M d, Y', strtotime($activityreport->project->end_date)) : "N/A" }}</p>
            </td>
          </tr>
          <tr>
            <td colspan="7">
              <p class="label">ACTIVITY PROFILE</p>
            </td>
          </tr>
          <tr>
            <td rowspan="{{ $activityreport->projectoutputs->count() }}">
              <p class="label">Output/s</p>
            </td>
            <td>
              <p>{{ $activityreport->projectoutputs[0]->output_code ?? null }}</p>
            </td>
            <td colspan="5">
              <p>{{ $activityreport->projectoutputs[0]->name ?? null }}</p>
            </td>
          </tr>
          @foreach ($activityreport->projectoutputs as $output)
            @if (!$loop->first)
              <tr>
                <td>
                  <p>{{ $output->output_code }}</p>
                </td>
                <td colspan="5">
                  <p>{{ $output->name }}</p>
                </td>
              </tr>
            @endif
          @endforeach
          <tr>
            <td rowspan="{{ $activityreport->projectactivities->count() }}">
              <p class="label">Activity/ies</p>
            </td>
            <td>
                <p>{{ $activityreport->projectactivities[0]->activity_code ?? null }}</p>
              </td>
              <td colspan="5">
                <p>{{ $activityreport->projectactivities[0]->name ?? null }}</p>
              </td>
          </tr>
          @foreach ($activityreport->projectactivities as $activity)
            @if (!$loop->first)
              <tr>
                <td>
                  <p>{{ $activity->activity_code }}</p>
                </td>
                <td colspan="5">
                  <p>{{ $activity->name }}</p>
                </td>
              </tr>
            @endif
          @endforeach
          <tr class="bg-gray">
            <th rowspan="2">Participants</th>
            <th colspan="3">Target</th>
            <th colspan="3">Actual</th>
          </tr>
          <tr class="bg-gray">
            <th>Female</th>
            <th>Male</th>
            <th>Total</th>
            <th>Female</th>
            <th>Male</th>
            <th>Total</th>
          </tr>
          @foreach ($activityreport->participants as $participant)
            <tr>
              <td>
                {{ $participant->office }}
              </td>
              <td class="text-center">
                {{ $participant->female }}
              </td>
              <td class="text-center">
                {{ $participant->male }}
              </td>
              <td class="text-center">
                {{ $participant->female + $participant->male }}
              </td>
              <td class="text-center">
                {{ $participant->actual_female }}
              </td>
              <td class="text-center">
                {{ $participant->actual_male }}
              </td>
              <td class="text-center">
                {{ $participant->actual_female + $participant->actual_male }}
              </td>
            </tr>
          @endforeach
          <tr>
            <th>Total</th>
            <td class="text-center">{{ $activityreport->participants->pluck('female')->sum() }}</td>
            <td class="text-center">{{ $activityreport->participants->pluck('male')->sum() }}</td>
            <td class="text-center">{{ $activityreport->participants->pluck('female')->sum() + $activityreport->participants->pluck('male')->sum() }}</td>
            <td class="text-center">{{ $activityreport->participants->pluck('acutal_female')->sum() }}</td>
            <td class="text-center">{{ $activityreport->participants->pluck('actual_male')->sum() }}</td>
            <td class="text-center">{{ $activityreport->participants->pluck('acutal_female')->sum() + $activityreport->participants->pluck('actual_male')->sum() }}</td>
          </tr>
          <tr>
            <th>Persons with Disabilities</th>
            <td class="text-center">{{ $activityreport->pwd_female }}</td>
            <td class="text-center">{{ $activityreport->pwd_male }}</td>
            <td class="text-center">{{ $activityreport->pwd_female + $activityreport->pwd_male }}</td>
            <td class="text-center">{{ $activityreport->actual_pwd_female }}</td>
            <td class="text-center">{{ $activityreport->actual_pwd_male }}</td>
            <td class="text-center">{{ $activityreport->actual_pwd_female + $activityreport->actual_pwd_male }}</td>
          </tr>
          <tr>
            <td>
              <p class="label">Target Start Date</p>
            </td>
            <td colspan="2">
              <p>{{ date('M d, Y', strtotime($activityreport->target_start_date)) }}</p>
            </td>
            <td>
              <p class="label">Target End Date</p>
            </td>
            <td colspan="3">
              <p>{{ date('M d, Y', strtotime($activityreport->target_end_date)) }}</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label">Actual Start Date</p>
            </td>
            <td colspan="2">
              <p>{{ date('M d, Y', strtotime($activityreport->actual_start_date)) }}</p>
            </td>
            <td>
              <p class="label">Actual End Date</p>
            </td>
            <td colspan="3">
              <p>{{ date('M d, Y', strtotime($activityreport->actual_end_date)) }}</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label">Venue/Location</p>
            </td>
            <td colspan="6">
              <p>{{ $activityreport->location }}</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label">Budget</p>
            </td>
            <td colspan="2">
              <p>{{ getFormattedNumber($activityreport->budget) }}</p>
            </td>
            <td>
              <p class="label">Actual Expense</p>
            </td>
            <td colspan="3">
              <p>{{ getFormattedNumber($activityreport->expense) }}</p>
            </td>
          </tr>
        </table>
      </div>
      <div style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:0px">I. RATIONALE <span class="text-small-italic">(Brief description of the project, activity and how it contributes to the project objectives. Same as in AD.)</span></h5>
        <p> {!! $activityreport->rationale !!}</p>
      </div>
      <div style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:0px">II. OBJECTIVES <span class="text-small-italic">(Description and enumeration of the objectives of this activity. Same as in AD.)</span></h5>
        <p> {!! $activityreport->objectives !!}</p>
      </div>
      <div style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:0px">III. ACTUAL OUTPUTS <span class="text-small-italic">(Description and enumeration of actual outputs. Include here results of pre- and post-tests for training activities. Include deviations, if any.)</span></h5>
        <p> {!! $activityreport->actual_output !!}</p>
      </div>
      <div style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:10px">IV. CHALLENGES MET <span class="text-small-italic">(Discuss here deviations as well])</span></h5>
        @if ($activityreport->challenges->count() > 0)
          <table class="center" border=1 cellspacing=0 cellpadding=0 width="650px">
            <tr class="bg-gray">
              <th>Challenges</th>
              <th>Actions Taken</th>
              <th>Recommendations</th>
            </tr>
            @foreach ($activityreport->challenges as $challenge)
              <tr>
                <td>
                  <p>{{ $challenge->challenges }}</p>
                </td>
                <td>
                  <p>{{ $challenge->actions_taken }}</p>
                </td>
                <td>
                  <p>{{ $challenge->recommendations }}</p>
                </td>
              </tr>
            @endforeach
          </table>
        @endif
      </div>
      <div style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:0px">V. GOOD PRACTICES AND LESSONS <span class="text-small-italic">(Description of the Practice/Lesson)</span></h5>
        <p> {!! $activityreport->good_practices !!}</p>
      </div>
      <div style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:0px">VI. ACTIVITY EVALUATION <span class="text-small-italic">(Results of Post-Activity Evaluation)</span></h5>
        <p> {!! $activityreport->activity_evaluation !!}</p>
      </div>
      <div style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:0px">VII. FEEDBACK FROM PARTICIPANTS <span class="text-small-italic">(A quote or 2 from the participants, can be from the post activity evaluation, captured during sharing of insights, etc.)</span></h5>
        <p> {!! $activityreport->feedback !!}</p>
      </div>
      <div style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:10px">VIII. PHOTOS WITH CAPTIONS <span class="text-small-italic">(Select photos, preferably action photos, with captured branding)</span></h5>
        @if ($activityreport->photos->count() > 0)
          <table class="center" border=1 cellspacing=0 cellpadding=0 width="650px">
            <tr class="bg-gray">
              <th>Caption</th>
              <th>Link</th>
            </tr>
             @foreach($activityreport->photos as $photo)
                <tr>
                  <td><p>{!! $photo->caption !!}</p></td>
                  <td><a href="{{ $photo->link }}" target="_blank"> Photo Link</a></td>
                </tr>
              @endforeach
          </table>
        @endif
          
      </div>
      <div style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:0px">IX. NEXT STEPS/FOLLOW-THROUGH ACTIVITIES</h5>
        <p> {!! $activityreport->next_steps !!}</p>
      </div>
      <div style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:10px">X. SUPPORTING DOCUMENTS</h5>
        <table class="center" border=1 cellspacing=0 cellpadding=0 width="650px">
          <tr>
            <th>Attachments</th>
            <th>SharePoint Link</th>
          </tr>
          <tr>
            <td><p>1. Scanned Signed Attendance Sheets</p></td>
            <td>
              @if($activityreport->attendance_link)
                <a href="{{ $activityreport->attendance_link }}" target="_blank">{{ strlen($activityreport->attendance_link) > 75 ? substr($activityreport->attendance_link, 0, 75) . '...' : $activityreport->attendance_link }}
                </a>
              @else
              <p>No link provided</p>
              @endif
            </td>
          </tr>
          <tr>
            <td><p>2. Minutes/Documentation of the Activity</p></td>
            <td>
              @if($activityreport->documentation_link)
                <a href="{{ $activityreport->documentation_link }}" target="_blank">{{ strlen($activityreport->documentation_link) > 75 ? substr($activityreport->documentation_link, 0, 75) . '...' : $activityreport->documentation_link }}</a>
              @else
                <p>No link provided</p>
              @endif
            </td>
          </tr>
          <tr>
            <td><p>3. Photos [Link to Comms applicable file]</p></td>
            <td>
              @if($activityreport->photos_link)
                <a href="{{ $activityreport->photos_link }}" target="_blank">{{ strlen($activityreport->photos_link) > 75 ? substr($activityreport->photos_link, 0, 75) . '...' : $activityreport->photos_link }}</a>
               @else
                <p>No link provided</p>
              @endif
            </td>
          </tr>
          <tr>
            <td><p>4. Slide decks</p></td>
            <td>
              @if($activityreport->slides_link)
                <a href="{{ $activityreport->slides_link }}" target="_blank">{{ strlen($activityreport->slides_link) > 75 ? substr($activityreport->slides_link, 0, 75) . '...' : $activityreport->slides_link }}</a>
              @else
                <p>No link provided</p>
              @endif
            </td>
          </tr>
          <tr>
            <td><p>5. Notes on the activity debriefs</p></td>
            <td>
              @if($activityreport->notes_link)
                <a href="{{ $activityreport->notes_link }}" target="_blank">{{ strlen($activityreport->notes_link) > 75 ? substr($activityreport->notes_link, 0, 75) . '...' : $activityreport->notes_link }}</a>
              @else
                <p>No link provided</p>
              @endif
            </td>
          </tr>
        </table>
      </div>
       @if($activityreport->annexes->count() > 0)
        <div style="page-break-inside: avoid">
          <h5 style="margin-left:25px; color: darkred;">Annexes</h5>
          <table class="center" border=1 cellspacing=0 cellpadding=0 width="650px">
            <tr>
              <th>Document Title</th>
              <th>Link</th>
            </tr>
            @foreach($activityreport->annexes as $annex)
              <tr>
                <td><p>{{ $annex->document_title }}</p></td>
                <td><a href="{{ $annex->link }}" target="_blank">{{ strlen($annex->link) > 75 ? substr($annex->link, 0, 75) . '...' : $annex->link }}</a></td>
              </tr>
            @endforeach
          </table>
        </div>
      @endif
      <div style="page-break-inside: avoid;margin-left:25px;margin-top:15px">
       <table class="text-center" cellspacing=0 cellpadding=0 width="650px">
          <tr>
            <td width="50%"><p>Prepared by:</p></td>
            @if($activityreport->status=='approved')
            <td width="50%"><p>Activity Report Approved by:</p></td>
            @endif
          </tr>
          <tr>
            <td><b>{{ strtoupper($activityreport->requester->full_name) }}</b></td>
            @if($activityreport->status=='approved')
            <td><b>{{ strtoupper($activityreport->sups_full_name) }}</b></td>
            @endif
          </tr>
          <tr>
            <td>{{ $activityreport->requester->position }}</td>
            @if($activityreport->status=='approved')
            <td>{{ $activityreport->supervisor->position }}</td>
            @endif
          </tr>
          <tr>
            <td>{{ $activityreport->submission_date ? date('F j, Y', strtotime($activityreport->submission_date)) : ''}}</td>
            @if($activityreport->status=='approved')
            <td>{{ date('F j, Y', strtotime($activityreport->approved_date)) }}</td>
            @endif
          </tr>
        </table>
      </div>
      <hr>
      @if($activityreport->status=='approved')
        <div style="page-break-inside: avoid;">
          <div style="margin-top:25px;text-align: center;">
            <img src="data:image/png;base64, {{ base64_encode($qr) }} "><br>
            <p>
              Approved by {{ strtoupper($activityreport->sups_full_name) }}
              {{ $activityreport->approved_date ? " on ".date('F j, Y', strtotime($activityreport->approved_date)) : "" }}
            </p>
               
          </div>
          <p style="margin-top:5px; color: gray;text-align: center;">THIS IS AN OFFICIALLY GENERATED ACTIVITY REPORT.</p>
        </div>
      @endif
  </main>
</body>
</html>