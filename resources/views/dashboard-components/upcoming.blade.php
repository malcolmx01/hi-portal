  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header bg-warning">
          Upcoming Activities
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table m-0 datatable">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Date/s</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($upcoming as $activity)
                  <tr>
                    <td>
                      <a href="{{ route('activity-design.pdf', Hashids::encode($activity->activity_design_id)) }}" title="View Activity Design" target="_blank"> {{ $activity->activity_title }} </a>
                    </td>
                    <td>{{ $activity->dateRange() }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>