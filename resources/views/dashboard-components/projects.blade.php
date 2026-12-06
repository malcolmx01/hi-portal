<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header bg-info">
        Ongoing Projects
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table m-0">
            <thead>
              <tr>
                <th>Short Name</th>
                <th>Name</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($projects as $project)
                <tr>
                  <td>{{ $project->short_name }}</td>
                  <td>{{ $project->name }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>