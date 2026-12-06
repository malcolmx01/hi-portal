<div class="row">
  @role('superadministrator')
    <div class="col-12 col-sm-6 col-md-3">
      <div class="info-box mb-1">
        <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-users-cog"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Users</span>
          <span class="info-box-number">{{ explode(".", getFormattedNumber($users))[0] }}</span>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
    <div class="col-12 col-sm-6 col-md-3">
      <div class="info-box mb-1">
        <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-server"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Pending Jobs</span>
          <span class="info-box-number">{{ explode(".", getFormattedNumber($jobs))[0] }}</span>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
  @endrole
  @role('superadministrator|meal-manager|meal-officer|activity-manager')
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box mb-1">
      <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-handshake"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Ongoing Projects</span>
        <span class="info-box-number">{{ explode(".", getFormattedNumber($projects->count()))[0] }}</span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box mb-1">
      <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-users"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Participants/Beneficiaries</span>
        <span class="info-box-number">{{ explode(".", getFormattedNumber($participants))[0] }}</span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box mb-1">
      <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-chalkboard-teacher"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Ongoing Activities</span>
        <span class="info-box-number">{{ explode(".", getFormattedNumber($activities))[0] }}</span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box mb-1">
      <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-calendar-alt"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Activity Designs</span>
        <span class="info-box-number">{{ explode(".", getFormattedNumber($activitydesigns))[0] }}</span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box mb-1">
      <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-file-invoice"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Activity Reports</span>
        <span class="info-box-number">{{ explode(".", getFormattedNumber($activityreports))[0] }}</span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  @endrole
</div>