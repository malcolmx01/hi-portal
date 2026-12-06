@extends('layouts.external-form')

@section('title', "Activity Links QR")

@section('stylesheets')
  <style type="text/css">
    .form-signin {
      width: 100%;
      max-width: 450px;
      padding: 15px;
      margin: 0 auto;
      background-color: #FFFFFF;
    }

    .signin_header {
      background-color: #06038d !important;
      color: white;
      width: 100%;
      max-width: 450px;
      margin: 0 auto;
      padding: 5px;
      font-size: 18px;
    }
  </style>

@endsection

@section('content')
<div class="container" style="width:450px; height:100%">
  <div class="row text-center">
      <div class="signin_header">Scan QR Code</div>
      <div class="form-signin">
        @if(strlen($activity->activity_title) > 50) 
          {{$activity->activity_title}}
        @else
          <h3>{{$activity->activity_title}}</h3>
        @endif
        <hr>
        <h3>{{ strtoupper(str_replace("_","-",$link)) }}</h3>
        <br>
        {!! $qr !!}<br>
        <p class="mb-2 mt-0">{{ $activity->activity_code }}</p>
        <br>
        <button type="button" class="btn btn-block btn-outline-info btn-sm mb-2" data-toggle="modal" data-target="#modal-lg">
          View Link
        </button>
      </div>
  </div>
</div>

<div class="modal fade" id="modal-lg">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-info">
        <h4 class="modal-title">View Link</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
         <div class="row">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-prepend"><button type="button" class="btn btn-default btn-flat" id="copyUrl" data-clipboard-target="#url">Copy URL<i class="far fa-copy ml-2"></i></button></span>
            </div>
            <input type="text" class="form-control" id="url" placeholder="" value={{ $url }}>
          </div>
          <!-- /.row -->
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
@endsection

@section('scripts')
{!! Html::script('js/clipboard.min.js') !!}

<script type="text/javascript">
new ClipboardJS('#copyUrl');

</script>

@endsection