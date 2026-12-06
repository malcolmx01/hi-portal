  <!-- Main Footer -->
  <footer class="login-footer py-1">
    <!-- To the right -->
    <div class="float-right d-none d-sm-inline">
     	<img src='/assets/usaid_logo.png' id='usaid_logo' height="40px" style="margin-right: 20px; margin-left: 20px">
  		<img src='/assets/rti_logo.png' id='rti_logo' height="31px">
    </div>
    <!-- Default to the left -->
    <small>
        <b>{{!empty(auth()->user()->roles[0]->name) ? auth()->user()->roles[0]->display_name.' - ' : ''}} @yield('title') Page</b><br>
         HI is an independent and impartial aid organisation working in situations of poverty and exclusion, conflict and disaster. We work alongside people with disabilities and vulnerable populations, taking action and bearing witness in order to respond to their essential needs, improve their living conditions and promote respect for their dignity and fundamental rights. Copyright © HI Philippines {{ now()->year }}. All Rights Reserved.
 	  </small>

  </footer>
 	</div>