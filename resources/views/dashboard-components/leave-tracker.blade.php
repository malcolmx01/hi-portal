<div class="row">
   <div class="col-md-12">
    <div class="card">
      <div class="card-header"><b>Your Leave Summary</b></div>
      <div class="card-body">
        @permission('view-leave-request|all-access')
          <div class="table-striped table-bordered table-responsive">
            <table class="table m-0">
              <thead>
              <tr>
                <th>Details</th>
                <th>Vacation Leave</th>
                <th>Sick Leave</th>
              </tr>
              <tbody>
                <tr>
                  <td>PTO days carryover</td>
                  <td>{{ getFormattedNumber(auth()->user()->employee->pto_carryover) }}</td>
                  <td>-</td>
                </tr>
                <tr>
                  <td>Monthly Accrual</td>
                  <td>{{ getFormattedNumber((date('m', strtotime(now()))-1)*1.67) }}</td>
                  <td>{{ getFormattedNumber(date('m', strtotime(now()))-1) }}</td>
                </tr>
                <tr>
                  <td>Total Leave Available</td>
                  <td>{{ getFormattedNumber(auth()->user()->employee->pto_carryover + (date('m', strtotime(now()))-1)*1.67) }}</td>
                  <td>{{ getFormattedNumber(date('m', strtotime(now()))-1) }}</td>
                </tr>
                <tr>
                  <td>Leave Taken</td>
                  <td>{{ getFormattedNumber(auth()->user()->employee->approvedvl) }}</td>
                  <td>{{ getFormattedNumber(auth()->user()->employee->approvedsl) }}</td>
                </tr>
                <tr>
                  <th>Leave Balance</th>
                  <th> {{ getFormattedNumber(auth()->user()->employee->vlbalance) }} </th>
                  <th>{{ getFormattedNumber(auth()->user()->employee->slbalance) }}</th>
                </tr>
              </tbody>
            </table>
          </div>
        @endpermission
      </div>
    </div>
  </div>
</div>