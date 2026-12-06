<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>HI Portal | @yield('title')</title>
<link rel="icon" type="image/png" sizes="32x50" href="{{ asset('assets/HI_favicon.png') }}">
<!-- Fonts -->
<!--         <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet"> -->
<!-- Font Awesome Icons -->
{!! Html::style('plugins/fontawesome-free/css/all.min.css') !!}
<!-- icheck bootstrap -->
{!! Html::style('css/icheck-bootstrap.min.css') !!}
 <!-- Theme style -->
{!! Html::style('css/adminlte.css') !!}

<!-- Styles -->
<!-- 	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> -->
<link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

	{{-- {!! Html::style('css/styles.css') !!} --}}

<style>
  #loader{
    visibility:hidden;
  }
</style>

@yield('stylesheets')
