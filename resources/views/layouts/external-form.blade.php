<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>HI Portal | @yield('title')</title>

    <!-- Styles -->
    @include('partials._home-head')
    <style type="text/css">
        html, body {
          padding-top: 10px;
          padding-bottom: 20px;
          font-size:90%;
        }

        .logo-row {
          width:100%;
        text-align:center;
        }
        .trinity-logo {
            height: 150px !important;
            width: auto;
            display:inline-block;
            margin: 0 auto;
        }

      @media only screen and (max-width: 576px) {

        .trinity-logo {
            height: 70px !important;
            width: auto;
            display:inline-block;
            margin: 0 auto;
        }

        }
    </style>
</head>
<body class="hold-transition layout-top-nav layout-footer-fixed login-page">
    <div  class="wrapper" id="app">
        <section class="row logo-row mt-1">
            <img class="trinity-logo" src='/assets/HI_logo.png'>
        </section>
        <main class="py-4">
            @yield('content')
        </main>
    </div>
    @include('partials._javascript')
    @yield('scripts')
</body>
</html>
