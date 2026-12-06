  <!-- Main Footer -->
  <footer class="main-footer py-1">
    <!-- Default to the left -->
    <small>
        <b>{{!empty(auth()->user()->roles[0]->name) ? auth()->user()->roles[0]->display_name.' - ' : ''}} @yield('title') Page</b><br>
        Copyright © Humanity & Inclusion {{ now()->year }}. All Rights Reserved.
 	  </small>

  </footer>
 	</div>