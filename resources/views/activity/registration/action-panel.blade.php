<div class="row">
  @if((auth()->user()->hasPermission('activity-registration') && auth()->user()->id==$activity->user_id) || auth()->user()->hasPermission('all-access'))
    <div class="col">
      <div class="info-box">
        <a class="info-box-icon bg-primary" type="button" data-toggle="modal" data-target="#registerModal"><i class="fa-brands fa-wpforms"></i></a>
        <div class="info-box-content">
          <span class="info-box-text">LINKS</span>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="info-box">
        <a class="info-box-icon bg-primary" type="button" data-toggle="modal" data-target="#addParticipantModal"><i class="fas fa-user-plus"></i></a>
        <div class="info-box-content">
          <span class="info-box-text">ADD INDIVIDUAL PARTICIPANT</span>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="info-box">
        <a class="info-box-icon bg-primary" type="button" data-toggle="modal" data-target="#addLocationModal"><i class="fas fa-map-marked-alt"></i></a>
        <div class="info-box-content">
          <span class="info-box-text">ADD PARTICIPANT BY LOCATION</span>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="info-box">
        <a class="info-box-icon bg-primary" type="button" data-toggle="modal" data-target="#downloadAttendanceModal"><i class="fas fa-file-download"></i></a>
        <div class="info-box-content">
          <span class="info-box-text">DOWNLOAD ATTENDANCE TEMPLATE</span>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="info-box">
        <a type="button" class="info-box-icon bg-danger deleteAllParticipant" id="{{$activity->id}}"
            role="button" data-toggle="tooltip" data-placement="left" title="Remove" onclick="event.preventDefault();if(confirm('Are you sure you want to remove all participants?')){document.getElementById('activity-delform').submit();}"><i class="fas fa-users-slash"></i></a>
        <form id="activity-delform" action="{{ route('activity.participant.all-delete') }}" method="POST" style="display: none;"><input type="hidden" name="id" value="{{ $activity->id }}" />@csrf</form>
        <div class="info-box-content">
          <span class="info-box-text">CLEAR PARTICIPANTS LIST</span>
        </div>
      </div>
    </div>
  @endif
</div>

<div class="row">
  <div class="col">
    <div class="description-block border-right">
      <h2>{{ $activity->participants->count() }}</h2>
      <span class="description-text text-bold">PARTICIPANTS</span><br><br>
      <span class="text-bold">{{ $activity->participants->where('gender_id',1)->count() }} MALE | {{ $activity->participants->where('gender_id',2)->count() }} FEMALE</span>
      <h5>{{ $activity->activitydesign->level ? mb_strtoupper($activity->activitydesign->level).' LEVEL' : ''  }}</h5>
      <hr>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-sm-3 col-6">
    <div class="description-block border-right">
      <h2>{{ $activity->participants->unique('region_id')->count() }}</h2>
      <span class="description-text text-bold">REGIONS</span>
    </div>
  </div>

  <div class="col-sm-3 col-6">
    <div class="description-block border-right">
      <h2>{{ $activity->participants->unique('province_id')->count() }}</h2>
      <span class="description-text text-bold">PROVINCES</span>
    </div>
  </div>

  <div class="col-sm-3 col-6">
    <div class="description-block border-right">
      <h2>{{ $activity->participants->unique('city_id')->count() }}</h2>
      <span class="description-text text-bold">CITIES</span>
    </div>
  </div>

  <div class="col-sm-3 col-6">
    <div class="description-block">
      <h2>{{ $activity->participants->unique('barangay_id')->count() }}</h2>
      <span class="description-text text-bold">BARANGAYS</span>
    </div>
  </div>
</div>

<div class="modal fade" id="registerModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Links</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="container">
          <div class="row portal-wrapper">
            <div class="col-md-12">
               <div class="form-group row">
                  <div class="col">
                    <ul class="list-group">
                      @if($activity->pre_test)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                          Pre-Test
                          <a class="btn btn-info btn-sm" href="{{ route('activity.qr', ['id' => Hashids::encode($activity->id), 'link' => 'pre_test']) }}" target="_blank"><i class="fa fa-qrcode"></i> QR Code</a>
                        </li>
                      @endif
                      @if($activity->post_test)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                          Post-Test
                          <a class="btn btn-info btn-sm" href="{{ route('activity.qr', ['id' => Hashids::encode($activity->id), 'link' => 'post_test']) }}" target="_blank"><i class="fa fa-qrcode"></i> QR Code</a>
                        </li>
                      @endif
                      @if($activity->tna)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                          TNA
                          <a class="btn btn-info btn-sm" href="{{ route('activity.qr', ['id' => Hashids::encode($activity->id), 'link' => 'tna']) }}" target="_blank"><i class="fa fa-qrcode"></i> QR Code</a>
                        </li>
                      @endif
                      @if($activity->registration)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                          Registration
                          <a class="btn btn-info btn-sm" href="{{ route('activity.qr', ['id' => Hashids::encode($activity->id), 'link' => 'registration']) }}" target="_blank"><i class="fa fa-qrcode"></i> QR Code</a>
                        </li>
                      @endif
                    </ul>
                    @if(!$activity->pre_test && !$activity->post_test && !$activity->tna && $activity->registration)
                      <p>NO AVAILABLE LINK</p>
                    @endif
                  </div>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="addParticipantModal" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Add Participant</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="addParticipantForm" action="{{ route('activity.registration.store') }}" enctype="multipart/form-data" method="post">
        {{ Form::hidden('activity_id', $activity->id) }}
        @csrf
        <div class="modal-body">
          <div class="container">
            <div class="row portal-wrapper">
              <div class="col-md-12">
                <select class="form-control js-data-example-ajax"  id="addParticipant" name="participant_id" required>
                </select>
                 <small><a href="{{ route('participant.create') }}" target="_blank">Create Participant</a></small>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary btn-md"><i class="fas fa-user-plus mr-1"></i> Add Participant</button>
        </div>
      </form>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>


<div class="modal fade" id="addLocationModal" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Add Participant by Location</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="addLocationParticipantForm" action="{{ route('activity.registration-location.store') }}" enctype="multipart/form-data" method="post">
        {{ Form::hidden('activity_id', $activity->id) }}
        @csrf
        <div class="modal-body">
          <div class="container">
            <div class="row portal-wrapper">
              <div class="col-md-12">
                 <div class="form-group row">
                    <label for="region" class="col-md-4 col-form-label">Region</label>
                    <div class="col-md-8">
                      @if($activity->region_id)
                        <p class="form-control" readonly>{{ $activity->region->short_name }}</p>
                        <input type="text" id="region" name="region_id" value="{{ $activity->region_id }}" hidden>
                      @else
                        <select class="form-control" id="region" name="region_id" required>
                          <option value="">Select region</option>
                            @foreach ($regions as $region)
                              <option value="{{ $region->id }}" {{ $activity->region_id==$region->id ? ' selected' : '' }}>{{ $region->short_name }}</option>
                            @endforeach
                        </select>
                      @endif
                    </div>
                  </div>
                  @if($activity->region_id)
                    <div class="form-group row">
                      <label for="province" class="col-md-4 col-form-label">Province</label>
                      <div class="col-md-8">
                        @if($activity->province_id)
                          <p class="form-control" readonly>{{ $activity->province->name }}</p>
                          <input type="text" id="province" name="province_id" value="{{ $activity->province_id }}" hidden>
                        @else
                          <select class="form-control" id="province" name="province_id">
                            <option value="">Select province</option>
                              @foreach ($activity->region->provinces as $province)
                                <option value="{{ $province->id }}" {{ $activity->province_id==$province->id ? ' selected' : '' }}>{{ $province->name }}</option>
                              @endforeach
                          </select>
                        @endif
                      </div>
                    </div>
                  @endif
                  @if($activity->province_id)
                    <div class="form-group row">
                      <label for="city" class="col-md-4 col-form-label">City/Municipality</label>
                      <div class="col-md-8">
                        @if($activity->city_id)
                          <p class="form-control" readonly>{{ $activity->city->name }}</p>
                          <input type="text" id="city" name="city_id" value="{{ $activity->city_id }}" hidden>
                        @else
                          <select class="form-control" id="city" name="city_id">
                            <option value="">Select city/municipality</option>
                            @foreach ($activity->province->cities as $city)
                              <option value="{{ $city->id }}" {{ $activity->city_id==$city->id ? ' selected' : '' }}>{{ $city->name }}</option>
                            @endforeach
                          </select>
                        @endif
                      </div>
                    </div>
                  @endif
                  @if($activity->city_id)
                    <div class="form-group row">
                      <label for="barangay" class="col-md-4 col-form-label">Barangay</label>
                      <div class="col-md-8">
                        @if($activity->barangay_id)
                          <p class="form-control" readonly>{{ $activity->barangay->name }}</p>
                          <input type="text" id="barangay" name="barangay_id" value="{{ $activity->barangay_id }}" hidden>
                        @else
                          <select class="form-control" id="barangay" name="barangay_id" {{ $activity->barangay_id ? ' disabled' : '' }}>
                            <option value="">Select barangay</option>
                            @foreach ($activity->city->barangays as $barangay)
                              <option value="{{ $barangay->id }}" {{ $activity->barangay_id==$barangay->id ? ' selected' : '' }}>{{ $barangay->name }}</option>
                            @endforeach
                          </select>
                        @endif
                      </div>
                    </div>
                  @endif
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary btn-md"><i class="fa-solid fa-users mr-1"></i> Add Participants</button>
        </div>
      </form>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="downloadAttendanceModal" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Download Attendance Template</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="container">
          <div class="row portal-wrapper">
            <div class="col-md-12">
               <div class="form-group row">
                  <div class="col">
                    <ul class="list-group">
                      <li class="list-group-item d-flex justify-content-between align-items-center">
                        By Region
                        <a class="btn btn-primary btn-sm" href="{{route('attendance.template.download', ['id' => $activity->id, 'level' => 'region'])}}"><i class="fas fa-file-download mr-1"></i> Download</a>
                      </li>
                      <li class="list-group-item d-flex justify-content-between align-items-center">
                        By Province
                        <a class="btn btn-primary btn-sm" href="{{route('attendance.template.download', ['id' => $activity->id, 'level' => 'province'])}}"><i class="fas fa-file-download mr-1"></i> Download</a>
                      </li>
                      <li class="list-group-item d-flex justify-content-between align-items-center">
                        By City/Municipality
                        <a class="btn btn-primary btn-sm" href="{{route('attendance.template.download',['id' => $activity->id, 'level' => 'city'])}}"><i class="fas fa-file-download mr-1"></i> Download</a>
                      </li>
                      <li class="list-group-item d-flex justify-content-between align-items-center">
                        By Barangay
                        <a class="btn btn-primary btn-sm" href="{{route('attendance.template.download',['id' => $activity->id, 'level' => 'barangay'])}}"><i class="fas fa-file-download mr-1"></i> Download</a>
                      </li>
                      <li class="list-group-item d-flex justify-content-between align-items-center">
                        No Grouping
                        <a class="btn btn-primary btn-sm" href="{{route('attendance.template.download', ['id' => $activity->id, 'level' => 'national'])}}"><i class="fas fa-file-download mr-1"></i> Download</a>
                      </li>
                    </ul>
                  </div>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>