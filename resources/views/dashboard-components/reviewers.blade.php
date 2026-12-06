
<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header bg-info">
        Activity Design Reviewers
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table m-0">
            <thead>
              <tr>
                <th>Category</th>
                <th>Reviewer</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($categories as $category)
                @foreach ($category->reviewers as $reviewer)
                  <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $reviewer->full_name }}</td>
                  </tr>
                @endforeach
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
