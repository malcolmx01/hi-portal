@role('superadministrator|operation-manager|budget-manager')
<div class="row">
   <div class="col-md-6">
    <div class="card">
      <div class="card-body">
          <div class="table-responsive">
            <table class="table m-0">
              <thead>
              <tr>
                <th>Applications</th>
              </tr>
              <tbody>
              {{-- <tr>
                <td><a href="{{ route('timesheet.index') }}" target="_blank"><i class="fas fa-calendar-alt mr-1"></i> Timesheet</a></td>
              </tr>
              <tr>
                <td><a href="{{ route('leave-request.index') }}" target="_blank"><i class="fab fa-wpforms mr-1"></i> Leave Request</a></td>
              </tr> --}}
              <tr>
                <td><a href="{{ route('trip-report.index') }}" target="_blank"><i class="fas fa-suitcase-rolling mr-1"></i> Trip Report</a></td>
              </tr>
              <tr>
                <td><a href="{{ route('activity-plan.index') }}" target="_blank"><i class="fas fa-calendar mr-1"></i> Activity Plan</a></td>
              </tr>
               <tr>
                <td><a href="{{ route('activity-report.index') }}" target="_blank"> <i class="fas fa-file-alt mr-1"></i> Activity Report</a></td>
              </tr>
               <tr>
                <td><a href="{{ route('purchase-request.create') }}"> <i class="fas fa-file-invoice mr-1"></i> Purchase Request</a></td>
              </tr>
              </tbody>
            </table>
          </div>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
          <div class="table-responsive">
            <table class="table m-0">
              <thead>
              <tr>
                <th>Download User Guide</th>
              </tr>
              </thead>
              <tbody>
              <tr>
                <td><a href="{{ route('download-resources','trip-report') }}"><i class="fas fa-arrow-alt-circle-down"></i> Trip Report</a></td>
              </tr>
              <tr>
                <td><a href="{{ route('download-resources','activity-plan') }}"><i class="fas fa-arrow-alt-circle-down"></i> Activity Plan</a></td>
              </tr>
              <tr>
                <td><a href="{{ route('download-resources','activity-report') }}"><i class="fas fa-arrow-alt-circle-down"></i> Activity Report</a></td>
              </tr>
              <tr>
                <td>
                  <a href="https://drive.google.com/drive/folders/16p0UMi01ujXHLMNW5Ps1gMof8QRfzINO" target="_blank"><i class="fas fa-video"></i> Purchase Request Video Tutorials</a>
                </td>
              </tr>
              </tbody>
            </table>
          </div>
      </div>
    </div>
  </div>
</div>
@endrole