  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-light-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('home') }}" class="brand-link">
      <img src="/assets/HI_logo.png" alt="HI Large" class="brand-image">
      <span class="brand-text font-weight-light">HI Portal</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-1 pb-1 mb-1 d-flex">
        <div class="image">
          <img src="{{ asset('/assets/default.png') }}" class="img-circle elevation-2">
        </div>
        <div class="info text-center">
          {{ Auth::user()->project->short_name }}
          <br>
          <span class="badge badge-pill badge-primary">{{ auth()->user()->roles[0]->display_name }}</span>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <li class="nav-item">
              <a href="{{ route('home') }}" class="nav-link {{ session('side-nav') == 'nav-dashboard' ? "active" : "" }}">
                <i class="nav-icon fas fa-home"></i>
                <p>
                  Home
                </p>
              </a>
            </li>
          @permission('*-activity|all-access')
            <li class="nav-item">
              <a href="{{ route('activity.index') }}" class="nav-link {{ session('side-nav') == 'nav-activity' ? "active" : "" }}">
                <i class="nav-icon fas fa-chalkboard-teacher"></i>
                <p>
                  My Activities
                </p>
              </a>
            </li>
          @endpermission
          @permission('*-activity-design|all-access|approve-budget')
            <li class="nav-item has-treeview {{ session('side-nav') == 'nav-activity-design' || session('side-nav') == 'nav-activity-design-contributed' || session('side-nav') == 'nav-activity-design-approved' || session('side-nav') == 'nav-activity-design-review' || session('side-nav') == 'nav-activity-design-approval' ? "menu-open" : "" }}">
              <a href="#" class="nav-link {{ session('side-nav') == 'nav-activity-design' || session('side-nav') == 'nav-activity-design-contributed' || session('side-nav') == 'nav-activity-design-approved' || session('side-nav') == 'nav-activity-design-review' || session('side-nav') == 'nav-activity-design-approval' ? "active" : "" }}">
                <i class="nav-icon fas fa-calendar-alt"></i>
                <p>
                  Activity Design
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                @permission('create-activity-design|all-access')
                  <li class="nav-item">
                    <a href="{{ route('activity-design.index') }}" class="nav-link {{ session('side-nav') == 'nav-activity-design' ? "active" : "" }}">
                      <i class="far fa-circle nav-icon"></i>
                      <p>
                        My Activity Designs
                      </p>
                    </a>
                  </li>
                @endpermission
               <li class="nav-item">
                  <a href="{{ route('activity-design.contributor') }}" class="nav-link {{ session('side-nav') == 'nav-activity-design-contributor' ? "active" : "" }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>
                      Contributor
                    </p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ route('activity-design.approved') }}" class="nav-link {{ session('side-nav') == 'nav-activity-design-approved' ? "active" : "" }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>
                      Approved
                    </p>
                  </a>
                </li>
                @role('superadministrator|ad-reviewer')
                  <li class="nav-item">
                    <a href="{{ route('activity-design.for-review') }}" class="nav-link {{ session('side-nav') == 'nav-activity-design-review' ? "active" : "" }}">
                      <i class="far fa-circle nav-icon"></i>
                      <p>
                        For Review
                      </p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('activity-design.reviewed') }}" class="nav-link {{ session('side-nav') == 'nav-activity-design-reviewed' ? "active" : "" }}">
                      <i class="far fa-circle nav-icon"></i>
                      <p>
                        Reviewed
                      </p>
                    </a>
                  </li>
                @endrole
                @role('superadministrator|ad-approver|budget-approver')
                  <li class="nav-item">
                    <a href="{{ route('activity-design.for-approval') }}" class="nav-link {{ session('side-nav') == 'nav-activity-design-approval' ? "active" : "" }}">
                      <i class="far fa-circle nav-icon"></i>
                      <p>
                        For Approval
                      </p>
                    </a>
                  </li>
                @endrole
              </ul>
            </li>
          @endpermission
          @permission('*-activity-report|all-access|approve-budget')
            <li class="nav-item has-treeview {{ session('side-nav') == 'nav-activity-report' || session('side-nav') == 'nav-activity-report-contributor' || session('side-nav') == 'nav-activity-report-approved' || session('side-nav') == 'nav-activity-report-approval' || session('side-nav') == 'nav-activity-report-review' ? "menu-open" : "" }}">
              <a href="#" class="nav-link {{ session('side-nav') == 'nav-activity-report' || session('side-nav') == 'nav-activity-report-contributor' || session('side-nav') == 'nav-activity-report-approved' || session('side-nav') == 'nav-activity-report-approval' || session('side-nav') == 'nav-activity-report-review' ? "active" : "" }}">
                <i class="nav-icon fas fa-file-invoice"></i>
                <p>
                  Activity Report
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                @permission('create-activity-report|all-access')
                  <li class="nav-item">
                    <a href="{{ route('activity-report.index') }}" class="nav-link {{ session('side-nav') == 'nav-activity-report' ? "active" : "" }}">
                      <i class="far fa-circle nav-icon"></i>
                      <p>
                        My Activity Reports
                      </p>
                    </a>
                  </li>
                @endpermission
                <li class="nav-item">
                  <a href="{{ route('activity-report.contributor') }}" class="nav-link {{ session('side-nav') == 'nav-activity-report-contributor' ? "active" : "" }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>
                      Contributor
                    </p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ route('activity-report.approved') }}" class="nav-link {{ session('side-nav') == 'nav-activity-report-approved' ? "active" : "" }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>
                      Approved
                    </p>
                  </a>
                </li>
                @role('superadministrator|meal-manager|meal-officer')
                  <li class="nav-item">
                    <a href="{{ route('activity-report.for-review') }}" class="nav-link {{ session('side-nav') == 'nav-activity-report-review' ? "active" : "" }}">
                      <i class="far fa-circle nav-icon"></i>
                      <p>
                        For Review
                      </p>
                    </a>
                  </li>
                @endrole
                @role('superadministrator|ar-approver')
                  <li class="nav-item">
                    <a href="{{ route('activity-report.for-approval') }}" class="nav-link {{ session('side-nav') == 'nav-activity-report-approval' ? "active" : "" }}">
                      <i class="far fa-circle nav-icon"></i>
                      <p>
                        For Approval
                      </p>
                    </a>
                  </li>
                @endrole
              </ul>
            </li>
          @endpermission
          @permission('*-participant|all-access')
            <li class="nav-item">
              <a href="{{ route('participant.index') }}" class="nav-link {{ session('side-nav') == 'nav-participant' ? "active" : "" }}">
                <i class="nav-icon fas fa-users"></i>
                <p>
                  Participant Management
                </p>
              </a>
            </li>
          @endpermission
          @permission('*-project|all-access')
            <li class="nav-item">
              <a href="{{ route('project.index') }}" class="nav-link {{ session('side-nav') == 'nav-project' ? "active" : "" }}">
                <i class="nav-icon fas fa-handshake"></i>
                <p>
                  Project Management
                </p>
              </a>
            </li>
          @endpermission
          @role('superadministrator')
            <li class="nav-item has-treeview {{ (session('side-nav') == 'nav-user' || session('side-nav') == 'nav-role' || session('side-nav') == 'nav-permission') ? "menu-open" : "" }}">
              <a href="#" class="nav-link {{ (session('side-nav') == 'nav-user' || session('side-nav') == 'nav-role' || session('side-nav') == 'nav-permission') ? "active" : "" }}">
                <i class="nav-icon fas fa-users-cog"></i>
                <p>
                 User Management
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ route('user.index') }}" class="nav-link {{ session('side-nav') == 'nav-user' ? "active" : "" }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>
                      Users
                    </p>
                  </a>
                </li>
                  <li class="nav-item">
                    <a href="{{ route('role.index') }}" class="nav-link {{ session('side-nav') == 'nav-role' ? "active" : "" }}">
                      <i class="far fa-circle nav-icon"></i>
                      <p>
                        Roles
                      </p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('permission.index') }}" class="nav-link {{ session('side-nav') == 'nav-permission' ? "active" : "" }}">
                      <i class="far fa-circle nav-icon"></i>
                      <p>
                        Permissions
                      </p>
                    </a>
                  </li>
              </ul>
            </li>
            <li class="nav-item has-treeview">
              <a href="#" class="nav-link {{ (session('side-nav') == 'nav-activity-category' || session('side-nav') == 'nav-position' || session('side-nav') == 'nav-budget-threshold') ? "active" : "" }}">
                <i class="nav-icon fas fa-cogs"></i>
                <p>
                  Settings
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="/activity-category" class="nav-link {{ session('side-nav') == 'nav-activity-category' ? "active" : "" }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>
                      Activity Reviewer
                    </p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="/activity-approver" class="nav-link {{ session('side-nav') == 'nav-activity-approver' ? "active" : "" }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>
                      Activity Approver
                    </p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="/budget-threshold" class="nav-link {{ session('side-nav') == 'nav-budget-threshold' ? "active" : "" }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>
                      Budget Threshold
                    </p>
                  </a>
                </li>
              </ul>
            </li>
          @endrole

          {{-- @role('superadministrator')
              <li class="nav-item">
                <a href="{{ route('activity-log') }}" class="nav-link {{ session('side-nav') == 'nav-activity-log' ? "active" : "" }}">
                  <i class="nav-icon fas fa-file-alt"></i>
                  <p>
                    User Activity Log
                  </p>
                </a>
              </li>
            <li class="nav-item has-treeview">
              <a href="#" class="nav-link {{ (session('side-nav') == 'nav-institution' || session('side-nav') == 'nav-position') ? "active" : "" }}">
                <i class="nav-icon fas fa-cogs"></i>
                <p>
                  Settings
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="/institution" class="nav-link {{ session('side-nav') == 'nav-institution' ? "active" : "" }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>
                      Add Institution
                    </p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="/position" class="nav-link {{ session('side-nav') == 'nav-position' ? "active" : "" }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>
                      Add Position
                    </p>
                  </a>
                </li>
              </ul>
            </li>
          @endrole --}}

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>