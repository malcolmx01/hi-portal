@extends('layouts.login')

@section('title', "Reset Password")

@section('stylesheets')
  <style>
    
   .login-content {
      width: 30rem;
      margin: auto;
      opacity: 0.85;
    }

    .login-card-body {
      border-radius: 1rem !important;
    }
  </style>

@endsection

@section('content')
  <div class="container" style="height: 650px; width:auto;">
    <div class="card login-content">
        <div class="card-body login-card-body">
          <p class="login-box-msg">You forgot your password? Here you can easily retrieve a new password.</p>
          @if (session('status'))
              <div class="alert alert-success" role="alert">
                  {{ session('status') }}
              </div>
          @endif
          <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="input-group mb-3">
              <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Email Address">
              <div class="input-group-append">
                <div class="input-group-text">
                  <span class="fas fa-envelope"></span>
                </div>
              </div>
               @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="row">
              <div class="col-12">
                <button type="submit" class="btn btn-primary btn-block">Send Password Reset Link</button>
              </div>
              <!-- /.col -->
            </div>
          </form>

          <p class="mt-3 mb-1">
            <a href="{{ route('showlogin') }}">Login</a>
          </p>
        </div>
    <!-- /.login-card-body -->
    </div>
  </div>
@endsection
