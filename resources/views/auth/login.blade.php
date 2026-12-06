@extends('layouts.login')

@section('title', "Login")

@section('stylesheets')
    <link href="https://fonts.googleapis.com/css?family=Source+Sans|Lato|Roboto:100,300,400" rel="stylesheet">
    <style>
        
        .login-content {
          width: 30rem;
          margin: auto;
          opacity: 0.85;
        }
        .login-card-body {
            border-radius: 1rem !important;
        }

        .title {
            font-family: 'Source+Sans', sans-serif;
            font-weight: 100;
            font-size: 3rem;
            color: #fff;    
        }

    </style>

@endsection

@section('content')

    <div class="container" style="height: 650px; width:auto;">
        <div class="card login-content mt-5"> 
            <div class="card-body login-card-body">
                <p class="login-box-msg">{{ __('Login to start your session') }}</p>
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="input-group mb-3">
                      <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Email">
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

                    <div class="input-group mb-2">
                      <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" data-toggle="password" placeholder="Password">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fa fa-eye"></span>
                        </div>
                      </div>
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group row mb-1">
                        <div class="col-12">
                            <div class="icheck-primary">
                              <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                              <label for="remember">
                                Remember Me
                              </label>
                            </div>
                        </div>
                    </div>


                    <div class="form-group row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-lg btn-primary btn-block">
                                {{ __('LOGIN') }}
                            </button>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-md-12 text-center">
                            <p class="mb-0">Forgot your login information?
                            @if (Route::has('password.request'))
                                <a class="btn btn-link" href="{{ route('password.request') }}">
                                    {{ __('Reset Password') }}
                                </a>
                            @endif </p>
                        </div>
                    </div>
                </form>
                
            </div>
            
        </div>
    </div>


@endsection
