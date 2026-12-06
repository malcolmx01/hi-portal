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
      word-wrap: break-word !important;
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
          @include('activity-design.header')
        </div>
        <div style="text-align:center;">
          <h4 style="margin-bottom:0px">
            <b>ACTIVITY DESIGN</b>
          </h4>
          <h5 class="title" style="margin-bottom:0px; margin-top:10px">
            <b>{{ $activitydesign->activity_title }}</b>
          </h5>
          <p style="margin-top:10px">{{ $activitydesign->activity_code }}</p>
        </div>
        <table class="center" style="table-layout: fixed; width: 100%" border=1 cellspacing=0 cellpadding=0 width="500">
          <tr>
            <td colspan="4">
              <p class="label">PROJECT PROFILE</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label">Project Name</p>
            </td>
            <td><p>{{ $activitydesign->project->name }}</p></td>
            <td>
              <p class="label">Project Code</p>
            </td>
            <td>
              <p>{{ $activitydesign->project->project_code }}</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label">Donor</p>
            </td>
            <td colspan="3">
              <p>{{ $activitydesign->project->donor->name }}</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label">Project Area</p>
            </td>
            <td colspan="3">
              <p>{{ $activitydesign->project->project_area }}</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label" style="margin-bottom:0px">Implementing Partners</p><small>(if applicable)</small>
            </td>
            <td colspan="3">
              <p>{{ $activitydesign->project->partners }}</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label">Target Municipality/ies or Cities</p>
            </td>
            <td colspan="3">
              <p>{{ $activitydesign->project->target_city }}</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label">Project Duration</p>
            </td>
            <td colspan="2">
              <p><b>Start Date:</b> {{ $activitydesign->project->start_date ? date('M d, Y', strtotime($activitydesign->project->start_date)) : "N/A" }}</p>
            </td>
            <td>
              <p><b>End Date:</b> {{ $activitydesign->project->end_date ? date('M d, Y', strtotime($activitydesign->project->end_date)) : "N/A" }}</p>
            </td>
          </tr>
          <tr>
            <td colspan="4">
              <p class="label">ACTIVITY PROFILE</p>
            </td>
          </tr>
          @if($activitydesign->projectoutputs->count() > 0)
            <tr>
              <td rowspan="{{ $activitydesign->projectoutputs->count() }}">
                <p class="label">Output/s</p>
              </td>
              <td>
                  <p>{{ $activitydesign->projectoutputs[0]->output_code ?? null }}</p>
                </td>
                <td colspan="2">
                  <p>{{ $activitydesign->projectoutputs[0]->name ?? null }}</p>
                </td>
            </tr>
            @foreach ($activitydesign->projectoutputs as $output)
              @if (!$loop->first)
                <tr>
                  <td>
                    <p>{{ $output->output_code }}</p>
                  </td>
                  <td colspan="2">
                    <p>{{ $output->name }}</p>
                  </td>
                </tr>
              @endif
            @endforeach
          @endif
          @if($activitydesign->projectactivities->count() > 0)
            <tr>
              <td rowspan="{{ $activitydesign->projectactivities->count() }}">
                <p class="label">Activity/ies</p>
              </td>
              <td>
                  <p>{{ $activitydesign->projectactivities[0]->activity_code ?? null }}</p>
                </td>
                <td colspan="2">
                  <p>{{ $activitydesign->projectactivities[0]->name ?? null }}</p>
                </td>
            </tr>
            @foreach ($activitydesign->projectactivities as $activity)
              @if (!$loop->first)
                <tr>
                  <td>
                    <p>{{ $activity->activity_code }}</p>
                  </td>
                  <td colspan="2">
                    <p>{{ $activity->name }}</p>
                  </td>
                </tr>
              @endif
            @endforeach
          @endif
          <tr class="bg-gray">
            <th>Target Participants</th>
            <th>Female</th>
            <th>Male</th>
            <th>Total</th>
          </tr>
          @foreach ($activitydesign->participants as $participant)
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
            </tr>
          @endforeach
          <tr>
            <th>Total</th>
            <td class="text-center">{{ $activitydesign->participants->pluck('female')->sum() }}</td>
            <td class="text-center">{{ $activitydesign->participants->pluck('male')->sum() }}</td>
            <td class="text-center">{{ $activitydesign->participants->pluck('female')->sum() + $activitydesign->participants->pluck('male')->sum() }}</td>
          </tr>
          <tr>
            <td>Persons with Disabilities</td>
            <td class="text-center">{{ $activitydesign->pwd_female }}</td>
            <td class="text-center">{{ $activitydesign->pwd_male }}</td>
            <td class="text-center">{{ $activitydesign->pwd_female + $activitydesign->pwd_male }}</td>
          </tr>
          <tr>
            <td>
              <p class="label">Start Date</p>
            </td>
            <td>
              <p>{{ date('M d, Y', strtotime($activitydesign->start_date)) }}</p>
            </td>
            <td>
              <p class="label">End Date</p>
            </td>
            <td>
              <p>{{ date('M d, Y', strtotime($activitydesign->end_date)) }}</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label">Venue/Location</p>
            </td>
            <td colspan="3">
              <p>{{ $activitydesign->location }}</p>
            </td>
          </tr>
          <tr>
            <td>
              <p class="label">Budget</p>
            </td>
            <td colspan="3">
              <p>{{ getFormattedNumber($activitydesign->budget) }}</p>
            </td>
          </tr>
        </table>
      </div>
      <div class="wrap" style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:0px">I. RATIONALE</h5>
        <p> {!! $activitydesign->rationale !!}</p>
      </div>
      <div class="wrap" style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:0px">II. OBJECTIVES</h5>
        <p> {!! $activitydesign->objectives !!}</p>
      </div>
      <div class="wrap" style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:0px">III. EXPECTED OUTPUTS</h5>
        <p> {!! $activitydesign->expected_output !!}</p>
      </div>
      <div class="wrap" style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:10px">IV. ACTIVITY AGENDA</h5>
        <p> {!! $activitydesign->activity_agenda !!}</p>
      </div>
      @if ($activitydesign->subactivities->count() > 0)
        <div class="wrap" style="margin-left:25px; page-break-inside: avoid">
          <table class="center" style="table-layout: fixed; width: 100%" border=1 cellspacing=0 cellpadding=0 width="500">
            <tr class="bg-gray">
              <th>Date/s</th>
              <th>Time</th>
              <th>Activity</th>
              <th>Methodology</th>
              <th>Resources Needed</th>
              <th>Responsibility Center</th>
            </tr>
            @foreach ($activitydesign->subactivities as $activity)
              <tr>
                <td>
                  <p>{{  $activity->date ? $activity->date  : "-" }}</p>
                </td>
                <td>
                  <p>{{ $activity->time }}</p>
                </td>
                <td>
                  <p>{!! $activity->sub_activity !!}</p>
                </td>
                <td>
                  <p>{!! $activity->methodology !!}</p>
                </td>
                <td>
                  <p>{!! $activity->resources !!}</p>
                </td>
                <td>
                  <p>{!! $activity->center !!}</p>
                </td>
              </tr>
            @endforeach
          </table>
        </div>
      @endif
      <div style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:10px">V. INDICATIVE WORKPLAN (ARCI)</h5>
        @if ($activitydesign->melplans->count() > 0)
          <table class="center" style="table-layout: fixed; width: 100%" border=1 cellspacing=0 cellpadding=0 width="500">
            <tr class="bg-gray">
              <th>Stage</th>
              <th>Activity</th>
              <th>Target Date</th>
              <th>Accountable</th>
              <th>Responsible</th>
              <th>Contributor</th>
              <th>Informed</th>
            </tr>
            @foreach ($activitydesign->melplans as $plan)
              <tr>
                <td>
                  <p>{{ $plan->stage=='pre' ? 'Before' : ($plan->stage=='during' ? 'During' : 'After') }}</p>
                </td>
                <td>
                  <p>{{ $plan->activity }}</p>
                </td>
                <td>
                  <p>{{ $plan->target_date }}</p>
                </td>
                <td>
                  <p>{{ $plan->accountable }}</p>
                </td>
                <td>
                  <p>{{ $plan->responsible }}</p>
                </td>
                <td>
                  <p>{{ $plan->contributor }}</p>
                </td>
                <td>
                  <p>{{ $plan->informed }}</p>
                </td>
              </tr>
            @endforeach
          </table>
        @endif
      </div>
      <div class="wrap" style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:0px">VI. MATERIALS, HUMAN RESOURCES AND OTHER LOGISTICAL REQUIREMENTS</h5>
        <p><i>A. Materials</i></p>
        <p> {!! $activitydesign->materials !!}</p>
        <p><i>B. Human Resources</i></p>
        <p> {!! $activitydesign->human_resources !!}</p>
        <p><i>C. Logistical Requirements</i></p>
        <p> {!! $activitydesign->logistical_need !!}</p>
        <p><i>D. Indicative Budget</i></p>
        @if ($activitydesign->budgetitems->count() > 0)
          <table class="center" style="table-layout: fixed; width: 100%" border=1 cellspacing=0 cellpadding=0 width="500">
            <tr class="bg-gray">
              <th rowspan="2">Item</th>
              <th rowspan="2">Unit cost</th>
              <th rowspan="2">Qty</th>
              <th rowspan="2">Unit</th>
              <th rowspan="2">Days/Freq</th>
              <th rowspan="2">Amount</th>
              <th colspan="5">Budget Code</th>
            </tr>
            <tr class="bg-gray">
              <th>Job</th>
              <th>Task</th>
              <th>Site</th>
              <th>Funding</th>
              <th>Funding Lines</th>
            </tr>
            @foreach ($activitydesign->budgetitems as $item)
              <tr>
                <td>
                  <p>{{ $item->item }}</p>
                </td>
                <td class="text-center">
                  <p>{{ getFormattedNumber($item->unit_cost) }}</p>
                </td>
                <td class="text-center">
                  <p>{{ $item->qty }}</p>
                </td>
                <td>
                  <p>{{ $item->unit }}</p>
                </td>
                <td class="text-center">
                  <p>{{ $item->days }}</p>
                </td>
                <td class="text-center">
                  <p>{{ getFormattedNumber($item->total) }}</p>
                </td>
                <td class="text-center">
                  <p>{{ $item->job }}</p>
                </td>
                <td class="text-center">
                  <p>{{ $item->task }}</p>
                </td>
                <td class="text-center">
                  <p>{{ $item->site }}</p>
                </td>
                <td class="text-center">
                  <p>{{ $item->funding }}</p>
                </td>
                <td class="text-center">
                  <p>{{ $item->funding_line }}</p>
                </td>
              </tr>
            @endforeach
            <tr>
              <th colspan="5">TOTAL</th>
              <th>{{ $activitydesign->budgetitems->count() > 0 ? getFormattedNumber($activitydesign->budgetitems->pluck('total')->sum()) : "-" }}</th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
            </tr>
          </table>
        @endif
      </div>
      <div style="margin-left:25px; page-break-inside: avoid">
        <h5 style="margin-bottom:10px">VII. RISK MANAGEMENT</h5>
        @if ($activitydesign->risk || $activitydesign->mitigation_plan)
          <table border=1 style="table-layout: fixed; width: 100%" cellspacing=0 cellpadding=0 width="500">
            <tr>
              <th>Risks</th>
              <th>Mitigation Plan</th>
            </tr>
            <tr>
              <td><p> {!! $activitydesign->risk !!}</p></td>
              <td><p> {!! $activitydesign->mitigation_plan !!}</p></td>
            </tr>
          </table>
        @endif
      </div>
       @if($activitydesign->annexes->count() > 0)
        <div style="page-break-inside: avoid">
          <h5 style="margin-left:25px; color: darkred;">Annexes</h5>
          <table class="center" style="table-layout: fixed; width: 100%" border=1 cellspacing=0 cellpadding=0 width="500">
            <tr>
              <th>Document Title</th>
              <th>Link</th>
            </tr>
            @foreach($activitydesign->annexes as $annex)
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
            <td width="30%"><p>Prepared by:</p></td>
            @if($activitydesign->status=='endorsed' || $activitydesign->status=='approved')
            <td width="30%"><p>Activity Approved by:</p></td>
            @endif
            @if($activitydesign->status=='approved')
            <td width="30%"><p>Budget Approved by:</p></td>
            @endif
          </tr>
          <tr>
            <td><b>{{ strtoupper($activitydesign->requester->full_name) }}</b></td>
            @if($activitydesign->status=='endorsed' || $activitydesign->status=='approved')
            <td><b>{{ $activitydesign->endorsedby ? $activitydesign->endorsedby->fullname : $activitydesign->approvedby->fullname }}</b></td>
            @endif
            @if($activitydesign->status=='approved')
            <td><b>{{ $activitydesign->approvedby->fullname }}</b></td>
            @endif
          </tr>
          <tr>
            <td>{{ $activitydesign->requester->position }}</td>
            @if($activitydesign->status=='endorsed' || $activitydesign->status=='approved')
            <td>{{ $activitydesign->endorsedby ? $activitydesign->endorsedby->position : $activitydesign->approvedby->position }}</td>
            @endif
            @if($activitydesign->status=='approved')
            <td>{{ $activitydesign->approvedby->position }}</td>
            @endif
          </tr>
          <tr>
            <td>{{ $activitydesign->submission_date ? date('F j, Y', strtotime($activitydesign->submission_date)) : '' }}</td>
            @if($activitydesign->status=='endorsed' || $activitydesign->status=='approved')
            <td>{{ date('F j, Y', strtotime($activitydesign->endorsed_date)) }}</td>
            @endif
            @if($activitydesign->status=='approved')
            <td>{{ date('F j, Y', strtotime($activitydesign->approved_date)) }}</td>
            @endif
          </tr>
        </table>
      </div>
      <hr>
      @if($activitydesign->status=='approved')
        <div style="page-break-inside: avoid;">
          <div style="margin-top:25px;text-align: center;">
            <img src="data:image/png;base64, {{ base64_encode($qr) }} "><br>
            <p>
              Approved by {{ $activitydesign->endorsedby ? $activitydesign->endorsedby->fullname : $activitydesign->approvedby->fullname }}
              {{ $activitydesign->endorsed_date ? " on ".date('F j, Y', strtotime($activitydesign->endorsed_date)) : "" }}
            </p>
            <p>  
            @if($activitydesign->endorsedby)
              Approved by {{ $activitydesign->approvedby->fullname }}
               {{ $activitydesign->approved_date ? " on ".date('F j, Y', strtotime($activitydesign->approved_date)) : "" }}
            @endif
            </p>
               
          </div>
          <p style="margin-top:5px; color: gray;text-align: center;">THIS IS AN OFFICIALLY GENERATED ACTIVITY DESIGN.</p>
        </div>
      @endif
      
  </main>
</body>
</html>