  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-dark" style="background-color:#002e43; font-size: 85%">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="navbar-brand">Humanity & Inclusion Philippines</a>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto mr-5">
      <li class="nav-item d-none d-sm-inline-block mr-5">
          <h4 class="profile-username text-center text-white">{{auth()->user()->fullname}}</h4>
          <p class="text-white mb-0">{{auth()->user()->position}}</p>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a class="nav-link btn btn-outline-primary btn-sm" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          {{ __('Logout') }}
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->