@extends('layouts.main')

@section('title', "Participant Profile")

@section('stylesheets')

  {!! Html::style('css/datepicker.min.css') !!}
  {!! Html::style('css/jquery.steps.css') !!}

  <style type="text/css">
    a[href="#cancel"] {
       background-color: #5a6268 !important;
    }

    ul[role="tablist"] {
      display: none;
    }

    a[href="#previous"] {
     display: none !important;
    }

    a[href="#next"] {
     display: none !important;
    }

  </style>

@endsection

@section('breadcrumb')
<div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
      <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
      <li class="breadcrumb-item active">Participant Profile</li>
    </ol>
</div><!-- /.col -->
@endsection

@section('content')
  <div class="row">
    <div class="col-12"><br>
      <div class="card">
          <div class="overlay" id="loader">
            <div class="m-loader mr-4">
              <svg class="m-circular" viewBox="25 25 50 50">
                <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="4" stroke-miterlimit="10"/>
              </svg>
            </div>
            <h3 class="l-text">Loading</h3>
          </div>
          <h5 class="card-header">Participant Profile
          </h5>
          <div class="card-body">
            <form class="form-register" id="storeProfile" method="post" enctype="multipart/form-data" action="{{ route('participant.update', $participant->id) }}">
              @csrf
              @method('PUT')
                <div>
                  <h3>PERSONAL INFO</h3>
                  <section>
                    <div class="row">
                      <div class="col-md-7">
                        <div class="card">
                          <h5 class="card-header">Personal Info</h5>
                          <div class="card-body">
                            <div class="row">
                              <div class="col">
                                <label for="firstname" class="reqMark">First name</label>
                                <input type="text" class="form-control" id="firstname" name="first_name" value="{{ $participant->first_name }}" placeholder="First name" required>
                              </div>
                              <div class="col">
                                <label for="middlename">Middle name</label>
                                <input type="text" class="form-control" id="middlename" name="middle_name" value="{{ $participant->middle_name }}" placeholder="Middle name">
                              </div>
                              <div class="col">
                                <label for="lastname" class="reqMark">Last name</label>
                                <input type="text" class="form-control" id="lastname" name="last_name" value="{{ $participant->last_name }}" placeholder="Last name" required>
                              </div>
                              <div class="col-md-2">
                                <label for="ext_name">Ext. name</label>
                                <input type="text" class="form-control" id="ext_name" name="extension_name" value="{{ $participant->extension_name }}" placeholder="Sr., Jr., III">
                              </div>
                            </div>
                            <hr>
                            <div class="form-group row">
                              <div class="col-md-6">
                                <label for="project" class="col-form-label">Project</label>
                                <select class="form-control" id="project" name="project_id">
                                  <option value="">Select project</option>
                                    @foreach ($projects as $project)
                                      <option value="{{ $project->id }}" {{$participant->project_id==$project->id ? ' selected' : ''}}>{{ $project->short_name }}</option>
                                    @endforeach
                                </select>
                              </div>
                              <div class="col-md-6">
                                <label for="participant_type" class="col-form-label reqMark">Participant Type</label>
                                <select class="form-control" id="participant_type" name="participant_type_id" required>
                                  <option value="">Select type</option>
                                    @foreach ($participant_types as $type)
                                      <option value="{{ $type->id }}" {{$participant->participant_type_id==$type->id ? ' selected' : ''}}>{{ $type->name }}</option>
                                    @endforeach
                                </select>
                              </div>
                            </div>
                            <div class="form-group row">
                              <div class="col-md-6">
                                <label for="region" class="col-form-label reqMark">Region</label>
                                <select class="form-control" id="region" name="region_id" required>
                                  <option value="">Select region</option>
                                  @foreach ($regions as $region)
                                    <option value="{{ $region->id }}" {{$participant->region_id==$region->id ? ' selected' : ''}}>{{ $region->short_name }}</option>
                                  @endforeach
                                </select>
                              </div>
                              <div class="col-md-6">
                                <label for="province" class="col-form-label reqMark">Province</label>
                                <select class="form-control" id="province" name="province_id" required>
                                  <option value="">Select province</option>
                                  @foreach ($participant->region->provinces as $province)
                                    <option value="{{ $province->id }}" {{$participant->province_id==$province->id ? ' selected' : ''}}>{{ $province->name }}</option>
                                  @endforeach
                                </select>
                              </div>
                            </div>
                            <div class="form-group row">
                              <div class="col-md-6">
                                <label for="city" class="col-form-label">City/Municipality</label>
                                <select class="form-control" id="city" name="city_id">
                                  <option value="">Select city/municipality</option>
                                  @foreach ($participant->province->cities as $city)
                                    <option value="{{ $city->id }}" {{$participant->city_id==$city->id ? ' selected' : ''}}>{{ $city->name }}</option>
                                  @endforeach
                                </select>
                              </div>
                              <div class="col-md-6">
                                <label for="barangay" class="col-form-label">Barangay</label>
                                <select class="form-control" id="barangay" name="barangay_id">
                                  <option value="">Select barangay</option>
                                  @foreach ($participant->city->barangays as $barangay)
                                    <option value="{{ $barangay->id }}" {{$participant->barangay_id==$barangay->id ? ' selected' : ''}}>{{ $barangay->name }}</option>
                                  @endforeach
                                </select>
                              </div>
                            </div>
                            <div class="form-group row">
                              <div class="col">
                                <label for="representative_name" class="col-form-label">Representative Name</label>
                                <input type="text" class="form-control" id="representative_name" placeholder="Enter Name" name="representative_name" value="{{ $participant->representative_name }}">
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-5">
                        <div class="card">
                          <h5 class="card-header">Other Info</h5>
                          <div class="card-body">
                            <div class="form-group row">
                              <div class="col">
                                <label for="sex" class="reqMark">Sex</label>
                                <select class="form-control"  id="sex" name="gender_id" required>
                                  <option value="">Please select...</option>
                                  <option value="1" {{ $participant->gender_id==1 ? ' selected' : ''}}>Male</option>
                                  <option value="2" {{$participant->gender_id==2 ? ' selected' : ''}}>Female</option>
                                </select>
                              </div>
                              <div class="col">
                                <label for="dob">Date of Birth</label>
                                <input type="text" class="form-control" id="dob" name="birth_date" value="{{ $participant->dob ? $participant->dob : '' }}" placeholder="mm/dd/yyyy">
                              </div>
                            </div>
                            <div class="form-group row">
                              <div class="col">
                                <label for="age">Age</label>
                                <input type="text" class="form-control" id="age" name="age" placeholder="Enter age" min="0" maxlength="3" value="{{ $participant->age }}">
                              </div>
                              <div class="col">
                                <label for="mobileNumber">Mobile</label><br>
                                <span id="mobileNumberError" style="color: DarkRed; font-weight: bold;"></span>
                                <input type="text" class="form-control" id="mobileNumber" name="cellno" placeholder="Enter mobile number" maxlength="11" onkeypress="return MobileIsNumeric(event);" value="{{ $participant->cellno }}">
                              </div>
                            </div>
                            <div class="form-group row">
                              <div class="col">
                                <label for="office" class="col-form-label">Office/Org</label>
                                <input type="text" class="form-control" id="office" placeholder="Enter Office/Org" name="office" value="{{ $participant->office }}">
                              </div>
                            </div>
                            <div class="form-group row">
                              <div class="col">
                                <label for="designation" class="col-form-label">Designation</label>
                                <input type="text" class="form-control" id="designation" placeholder="Enter Designation" name="designation" value="{{ $participant->designation }}">
                              </div>
                            </div>
                            <div class="form-group row">
                              <div class="col">
                                <label for="disability_type" class="col-form-label">Disability/Impairment Type</label>
                                <select class="form-control" id="disability_type" name="disability_type_id">
                                  <option value="">Select type</option>
                                    @foreach ($disability_types as $type)
                                      <option value="{{ $type->id }}" {{$participant->disability_type_id==$type->id ? ' selected' : ''}}>{{ $type->name." (".$type->short_name.")" }}</option>
                                    @endforeach
                                </select>
                              </div>
                              <div class="col">
                                <label for="disability_cause" class="col-form-label">Disability/Impairment Cause</label>
                                <select class="form-control" id="disability_cause" name="disability_cause">
                                  <option value="">Select cause</option>
                                    @foreach ($disability_causes as $cause)
                                      <option value="{{ $cause->name }}" {{$participant->disability_cause==$cause->name ? ' selected' : ''}}>{{ $cause->name }}</option>
                                    @endforeach
                                </select>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="card">
                          <h5 class="card-header">Number of <b>Female</b> HH Member</h5>
                            <div class="card-body">
                              <div class="form-group row">
                                <div class="col-md-2">
                                  <label for="hh_f_5">0-5 years</label>
                                  <input type="text" class="form-control" id="hh_f_5" name="hh_f_5" min="0" max="100" value="{{ $participant->hh_f_5 }}">
                                </div>
                                <div class="col-md-2">
                                  <label for="hh_f_6">6-17 years</label>
                                  <input type="text" class="form-control" id="hh_f_6" name="hh_f_6" min="0" max="100" value="{{ $participant->hh_f_6 }}">
                                </div>
                                <div class="col-md-2">
                                  <label for="hh_f_18">18-49 years</label>
                                  <input type="text" class="form-control" id="hh_f_18" name="hh_f_18" min="0" max="100" value="{{ $participant->hh_f_18 }}">
                                </div>
                                <div class="col-md-2">
                                  <label for="hh_f_50">50-59 years</label>
                                  <input type="text" class="form-control" id="hh_f_50" name="hh_f_50" min="0" max="100" value="{{ $participant->hh_f_50 }}">
                                </div>
                                <div class="col-md-3">
                                  <label for="hh_f_60">60 years & above</label>
                                  <input type="text" class="form-control" id="hh_f_60" name="hh_f_60" min="0" max="100" value="{{ $participant->hh_f_60 }}">
                                </div>
                              </div>
                            </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="card">
                          <h5 class="card-header">Number of <b>Male</b> HH Member</h5>
                            <div class="card-body">
                              <div class="form-group row">
                                <div class="col-md-2">
                                  <label for="hh_m_5">0-5 years</label>
                                  <input type="text" class="form-control" id="hh_m_5" name="hh_m_5" min="0" max="100" value="{{ $participant->hh_m_5 }}">
                                </div>
                                <div class="col-md-2">
                                  <label for="hh_m_6">6-17 years</label>
                                  <input type="text" class="form-control" id="hh_m_6" name="hh_m_6" min="0" max="100" value="{{ $participant->hh_m_6 }}">
                                </div>
                                <div class="col-md-2">
                                  <label for="hh_m_18">18-49 years</label>
                                  <input type="text" class="form-control" id="hh_m_18" name="hh_m_18" min="0" max="100" value="{{ $participant->hh_m_18 }}">
                                </div>
                                <div class="col-md-2">
                                  <label for="hh_m_50">50-59 years</label>
                                  <input type="text" class="form-control" id="hh_m_50" name="hh_m_50" min="0" max="100" value="{{ $participant->hh_m_50 }}">
                                </div>
                                <div class="col-md-3">
                                  <label for="hh_m_60">60 years & above</label>
                                  <input type="text" class="form-control" id="hh_m_60" name="hh_m_60" min="0" max="100" value="{{ $participant->hh_m_60 }}">
                                </div>
                              </div>
                            </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col">
                        <div class="card">
                          <h5 class="card-header">HH Vulnerability</h5>
                            <div class="card-body">
                              <div class="form-group row">
                                <div class="col-md-3 form-group clearfix">
                                  <div class="icheck-primary d-inline">
                                    <input type="checkbox" id="v_hh_female" name="v_hh_female" value="1" {{ $participant->v_hh_female > 0 ? 'checked' : '' }}>
                                    <label for="v_hh_female">
                                      <i class="fas fa-female"></i> Female-headed HH
                                    </label>
                                  </div>
                                </div>
                                <div class="col-md-3 form-group clearfix">
                                  <div class="icheck-primary d-inline">
                                    <input type="checkbox" id="v_old" name="v_old" value="1" {{ $participant->v_old > 0 ? 'checked' : '' }}>
                                    <label for="v_old">
                                      <i class="fas fa-blind"></i> Older Person
                                    </label>
                                  </div>
                                </div>
                                <div class="col-md-3 form-group clearfix">
                                  <div class="icheck-primary d-inline">
                                    <input type="checkbox" id="v_child" name="v_child" value="1" {{ $participant->v_child > 0 ? 'checked' : '' }}>
                                    <label for="v_child">
                                      <i class="fas fa-child"></i> Children-headed HH
                                    </label>
                                  </div>
                                </div>
                                <div class="col-md-3 form-group clearfix">
                                  <div class="icheck-primary d-inline">
                                    <input type="checkbox" id="v_osy" name="v_osy" value="1" {{ $participant->v_osy > 0 ? 'checked' : '' }}>
                                    <label for="v_osy">
                                      <i class="fas fa-child-reaching"></i> Out-of-school Youth
                                    </label>
                                  </div>
                                </div>
                                <div class="col-md-3 form-group clearfix">
                                  <div class="icheck-primary d-inline">
                                    <input type="checkbox" id="v_medical" name="v_medical" value="1" {{ $participant->v_medical > 0 ? 'checked' : '' }}>
                                    <label for="v_medical">
                                      <i class="fas fa-head-side-cough"></i> Severe Medical Condition
                                    </label>
                                  </div>
                                </div>
                                <div class="col-md-3 form-group clearfix">
                                  <div class="icheck-primary d-inline">
                                    <input type="checkbox" id="v_ip" name="v_ip" value="1" {{ $participant->v_ip > 0 ? 'checked' : '' }}>
                                    <label for="v_ip">
                                      <i class="fas fa-users"></i> Indigenous People (IP)
                                    </label>
                                  </div>
                                </div>
                                <div class="col-md-3 form-group clearfix">
                                  <div class="icheck-primary d-inline">
                                    <input type="checkbox" id="v_solo_parent" name="v_solo_parent" value="1" {{ $participant->v_solo_parent > 0 ? 'checked' : '' }}>
                                    <label for="v_solo_parent">
                                      <i class="fas fa-user-minus"></i> Solo Parent
                                    </label>
                                  </div>
                                </div>
                                <div class="col-md-3 form-group clearfix">
                                  <div class="icheck-primary d-inline">
                                    <input type="checkbox" id="v_lactating" name="v_lactating" value="1" {{ $participant->v_lactating > 0 ? 'checked' : '' }}>
                                    <label for="v_lactating">
                                      <i class="fas fa-baby-carriage"></i> Pregnant / Lactating Women
                                    </label>
                                  </div>
                                </div>
                              </div>
                            </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col">
                        <div class="card">
                          <h5 class="card-header">WASHINGTON GROUP OF QUESTIONS (WGQ)</h5>
                            <div class="card-body">
                              <div class="row">
                                <div class="col-md-4">
                                  <label for="wgq_seeing" class="col-form-label">ViSSS: Do you have difficulty seeing, even if wearing glasses? </label>
                                  <select class="form-control" id="wgq_seeing" name="wgq_seeing">
                                    <option value="">Select</option>
                                      @foreach ($wgq_chocies as $chocie)
                                        <option value="{{ $chocie->id }}" {{ $participant->wgq_seeing==$chocie->id ? 'selected' : '' }}>{{ $chocie->name." - ".$chocie->id  }}</option>
                                      @endforeach
                                  </select>
                                </div>
                                <div class="col-md-4">
                                  <label for="wgq_hearing" class="col-form-label">HEARSS: Do you have difficulty hearing, even if using a hearing aid? </label>
                                  <select class="form-control" id="wgq_hearing" name="wgq_hearing">
                                    <option value="">Select</option>
                                      @foreach ($wgq_chocies as $chocie)
                                        <option value="{{ $chocie->id }}" {{ $participant->wgq_hearing==$chocie->id ? 'selected' : '' }}>{{ $chocie->name." - ".$chocie->id  }}</option>
                                      @endforeach
                                  </select>
                                </div>
                                <div class="col-md-4">
                                  <label for="wgq_mobility" class="col-form-label">MOBSS: Do you have difficulty walking or climbing steps? </label>
                                  <select class="form-control" id="wgq_mobility" name="wgq_mobility">
                                    <option value="">Select</option>
                                      @foreach ($wgq_chocies as $chocie)
                                        <option value="{{ $chocie->id }}" {{ $participant->wgq_mobility==$chocie->id ? 'selected' : '' }}>{{ $chocie->name." - ".$chocie->id  }}</option>
                                      @endforeach
                                  </select>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-4">
                                  <label for="wgq_cognitive" class="col-form-label">COGSS: Do you have difficulty remembering or concentrating? </label>
                                  <select class="form-control" id="wgq_cognitive" name="wgq_cognitive">
                                    <option value="">Select</option>
                                      @foreach ($wgq_chocies as $chocie)
                                        <option value="{{ $chocie->id }}" {{ $participant->wgq_cognitive==$chocie->id ? 'selected' : '' }}>{{ $chocie->name." - ".$chocie->id  }}</option>
                                      @endforeach
                                  </select>
                                </div>
                                <div class="col-md-4">
                                  <label for="wgq_selfcare" class="col-form-label">SCSS: Do you have difficulty (with self-care such as) washing all over or dressing? </label>
                                  <select class="form-control" id="wgq_selfcare" name="wgq_selfcare">
                                    <option value="">Select</option>
                                      @foreach ($wgq_chocies as $chocie)
                                        <option value="{{ $chocie->id }}" {{ $participant->wgq_selfcare==$chocie->id ? 'selected' : '' }}>{{ $chocie->name." - ".$chocie->id  }}</option>
                                      @endforeach
                                  </select>
                                </div>
                                <div class="col-md-4">
                                  <label for="wgq_communication" class="col-form-label">COMSS: Using your usual (customary) language, do you have difficulty communicating, (for example understanding others or others understanding you)? </label>
                                  <select class="form-control" id="wgq_communication" name="wgq_communication">
                                    <option value="">Select</option>
                                      @foreach ($wgq_chocies as $chocie)
                                        <option value="{{ $chocie->id }}" {{ $participant->wgq_communication==$chocie->id ? 'selected' : '' }}>{{ $chocie->name." - ".$chocie->id  }}</option>
                                      @endforeach
                                  </select>
                                </div>
                              </div>
                            </div>
                        </div>
                      </div>
                    </div>
                  </section>
                </div>
            </form>
          </div>
      </div>
    </div>
  </div>

@endsection

@section('scripts')

  {!! Html::script('js/bootstrap-datepicker.min.js') !!}
  {!! Html::script('js/jquery.validate.js') !!}
  {!! Html::script('js/jquery.steps.js') !!}
  {!! Html::script('js/dynamicDropdown.js') !!}

  <script>
    $(document).ready(function(){
      var form = $("#storeProfile");
      form.validate({
          errorPlacement: function errorPlacement(error, element) { element.before(error); },
          messages: {
            
          }

      });

      form.children("div").steps({
          headerTag: "h3",
          bodyTag: "section",
          transitionEffect: "slideLeft",
          enablePagination: true,
          showFinishButtonAlways: true,
          enableCancelButton: true,

          onStepChanging: function (event, currentIndex, newIndex)
          {

            if (currentIndex > newIndex)
            {
                return true;
            }
              form.validate().settings.ignore = ":disabled,:hidden";
              return form.valid();
          },
          onCanceled: function (event) {

            window.location.href = "{{ route('participant.index') }}";  
            
          },
          onFinishing: function (event, currentIndex)
          {
              form.validate().settings.ignore = ":disabled,:hidden";
              return form.valid();
          },
          onFinished: function (event, currentIndex)
          {
              form.submit();
          }
      });

      $('#dob').datepicker({
          autoclose: true,
          format: 'mm/dd/yyyy',
      });

      $('#mobileNumber').on('input', function() {
      let mobileNumberValue = $(this).val();
      // Validate the mobile number
      if (validateMobileNumber(mobileNumberValue)) {
        $('#mobileNumberError').html('');
      } else {
        $('#mobileNumberError').html('Mobile number should contain only numbers.');
      }
    });

      var specialKeys = new Array();
      specialKeys.push(8); //Backspace

      function IsNumeric(e) {
        var keyCode = e.which ? e.which : e.keyCode
        var ret = ((keyCode >= 48 && keyCode <= 57) || specialKeys.indexOf(keyCode) != -1);
        return ret;
      }

      $('select[id="region"]').on('change', function() {
        let region = $(this).val();
        dropdown('/provinces/get/',region,'province');
      });

      $('select[id="province"]').on('change', function() {
        let province = $(this).val();
        dropdown('/cities/get/',province,'city');
      });

      $('select[id="city"]').on('change', function() {
        let region = $(this).val();
        dropdown('/barangays/get/',region,'barangay');
      });


    });


    function validateMobileNumber(mobileNumber) {

      if (mobileNumber === '') {
        return false;
      }

      if (/^[0-9]+$/.test(mobileNumber)) {
        return true;
      } else {
        return false;
      }
    }
  </script>
  
@endsection