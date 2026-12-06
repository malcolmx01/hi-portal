<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- Main CSS-->
        @include('partials._admin-head')
    </head>
    <body class="hold-transition sidebar-mini layout-fixed sidebar-collapse" style="font-size: 90%">

        <div class="wrapper">
            @include('partials._data-portal-nav')
            @include('partials._data-portal-sidebar')

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                <div class="bs-component">
                    @include('flash::message')
                </div>
                <!-- Main content -->
                <div class="content">
                  <div class="container-fluid">
                    @yield('content')
                  </div><!-- /.container-fluid -->
                </div>
                <!-- /.content -->
            </div>
            <!-- /.content-wrapper -->

            @include('partials._footer')

        </div>

        @include('partials._javascript')
        <script>
            
            new ClipboardJS('.btnCopy');

            $('div.alert').not('.alert-important').delay(10000).fadeOut(300);
            $(function () {
                $('[data-toggle="popover"]').popover()
            });
        </script>
        @yield('scripts')
        
    </body>
</html>
