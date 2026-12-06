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
           background-color: #0077c8;
        }
        .wrapper {
            background-image: url({{ asset('assets/hi_bg.png') }});
            background-size: 100%;
        }

        .logo-row {
            background-color: #0077c8;
            padding-top: 10px;
            padding-bottom: 10px;
            width:auto;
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
            height: 50px !important;
            width: auto;
            display:inline-block;
            margin: 0 auto;
        }

    }

    </style>
</head>
<body class="hold-transition layout-top-nav layout-fixed">
            <section class="row logo-row mt-1">
            <img class="trinity-logo" src='/assets/HI_trans_logo.png'>
        </section>
    <div class="wrapper" id="app">
        <main class="py-1">
            @yield('content')
        </main>
    </div>
    @include('partials._javascript')
    {!! Html::script('js/bootstrap-show-password.min.js') !!}
    <script>
        $('div.alert').not('.alert-important').delay(5000).fadeOut(300);
        $(function () {
            $('[data-toggle="popover"]').popover()
        });
    </script>
    @yield('scripts')
</body>
</html>
