@extends('layouts.home-main')

@section('title', "Verify Email Address")

@section('stylesheets')

  {!! Html::style('css/jquery.steps.css') !!}

  <style>
      ul[role="tablist"] {
        display: none;
    }
  </style>

@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="alert alert-success alert-dismissible alert-important">
              <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
              <h5><i class="icon fas fa-check"></i> Congratulations!</h5>
              Your account has been successfully created. Welcome to DepEd's Professional Development Information System!
            </div>
            <div class="card">
                <div class="card-header">{{ __('Verify Your Email Address') }}</div>
                <div class="card-body">
                    <div id="message" style="padding: 5px;"></div>
                    @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                            {{ __('A fresh verification link has been sent to your email address.') }}
                        </div>
                    @endif
                    Hi {{ucfirst(auth()->user()->first_name)}},
                    <br><br>
                    {{ __('Before proceeding, please check your email for a verification link.') }}
                    {{ __('If you did not receive the email') }}, <a href="{{ route('verification.resend') }}">{{ __('click here to request another') }}</a>.


                    <div class="row mt-3 mb-4">
                         <div class="col-md-3">
                            <b>Your Email Address:</b>
                        </div>
                        <div class="col-md-4" id="current_email">
                            {{auth()->user()->email}}
                        </div>
                    </div>
                    <div class="row mt-3 mb-4">
                        <div class="col-md-6">
                            <button class="btn btn-outline-primary" type="button" data-toggle="modal" data-target="#change-email"><i class="fas fa-edit mr-1"></i>Click here to change your email address</button>
                        </div>
                      @if(auth()->user()->hasRole('participant'))
                        <div class="col-md-4">
                            <a class="btn btn-outline-primary" href="{{ route('participant.activity.list') }}"><i class="fas fa-book mr-1"></i>Go to My Courses</a>
                        </div>
                      @endif
                    </div>
                       

                    For any questions or concerns please contact us at <b>pdis.neap@gmail.com</b>.
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="change-email" tabindex="-1" role="dialog">
   <div class="modal-dialog" role="document">
        <div class="modal-content">
                <div class="modal-header">
                     <h5 class="modal-title" id="exampleModalLabel">Change Email Address</h5>
                     <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true">&times;</span>
                     </button>
                </div>
            <div class="modal-body">
                <div class="container">
                    <form id="formChangeEmail">
                        <div>
                            <h3>Account Details</h3>
                            <section>
                                <div class="form-group row required">
                                  <label for="email" class="col-form-label">New Email Address</label>
                                  <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email Address" required>
                                </div>
                                <div class="form-group row required">
                                  <label for="confirm_email" class="col-form-label">Confirm Email Address</label>
                                  <input type="email" class="form-control" id="confirm_email" name="confirm_email" placeholder="Enter Email Address" required>
                                </div>
                                 <div class="row">
                                  <div class="col-md">
                                    <small>The email address will be your <b>username</b> for logging in to PDIS. Please be sure to use the <b>DepEd email</b> (ex. juan.delacruz@deped.gov.ph). If you don't have access to your DepEd email please use your personal email address instead.</small>
                                  </div>
                                </div>
                            </section>
                        </div>
                       
                    </form>
                </div>
            </div>
        </div>
   </div>
</div>
@endsection

@section('scripts')
  {!! Html::script('js/jquery.validate.js') !!}
  {!! Html::script('js/jquery.steps.js') !!}
  {!! Html::script('js/additional-methods.js') !!}

  <script>
    $(document).ready(function(){

      var form = $("#formChangeEmail");

      form.validate({
          errorPlacement: function errorPlacement(error, element) { element.before(error); },
          rules: {
            email: {
              pattern: /^[a-zA-Z0-9_.+-]+@(?:(?:[a-zA-Z0-9-]+\.)?[a-zA-Z]+\.)?(deped.gov.ph|gmail.com|yahoo.com)$/
            },
            confirm_email: {
                equalTo: "#email"
            }
          },
          messages: {
            email: {
                pattern: 'Invalid email domain (use deped.gov.ph, gmail.com or yahoo.com only)',
              },
            confirm_email: {
                equalTo: "Your 'Email Address' and 'Confirm Email Address' do not match"
            }
          }

      });

      form.children("div").steps({
          headerTag: "h3",
          bodyTag: "section",
          transitionEffect: "slideLeft",
          forceMoveForward: true,
          labels: {
                finish: 'Submit',
            },

          onStepChanging: function (event, currentIndex, newIndex)
          {
              form.validate().settings.ignore = ":disabled,:hidden";
              return form.valid();
          },
          onFinishing: function (event, currentIndex)
          {
              form.validate().settings.ignore = ":disabled";
              return form.valid();
          },
          onFinished: function (event, currentIndex)
          {
              form.submit();
              $('#change-email').modal('hide');
          }
      });

       $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });


    $(document).on('submit','#formChangeEmail', function(e){
          e.preventDefault();
            $.ajax({
                url: "{{ route('email.update') }}",
                type: 'POST',
                    data: $(this).serialize(),
                    success: function(data){
                    document.getElementById("current_email").innerHTML=data.email;
                    $('#message').fadeIn().html(data.message);
                      setTimeout(function() {
                        $('#message').fadeOut("slow");
                      }, 10000 );
                    }
            });
     });

    });


   
  </script>
@endsection

