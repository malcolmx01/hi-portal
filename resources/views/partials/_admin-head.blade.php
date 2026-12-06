<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

<title>HI Portal | @yield('title')</title>

<link rel="icon" type="image/png" sizes="32x50" href="{{ asset('assets/HI_favicon.png') }}">

  <!-- Font Awesome Icons -->
  {!! Html::style('plugins/fontawesome-free-6/css/all.min.css') !!}
  <!-- icheck bootstrap -->
  {!! Html::style('css/icheck-bootstrap.min.css') !!}
  <!-- Theme style -->
  {!! Html::style('css/adminlte.css') !!}
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> --}}
  <style>
      #loader{
        visibility:hidden;
      }
    </style>

  @yield('stylesheets')
  
</head>