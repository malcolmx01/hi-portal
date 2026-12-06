@extends('layouts.main')

@section('title', "Dashboard")

@section('stylesheets')
    {!! Html::style('css/dataTables.bootstrap4.min.css') !!}
@endsection

@section('content')

    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Dashboard</h1>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-9">
            <div class="card card-primary card-outline">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12">
                    @include('dashboard-components.boxes')
                  </div><!-- /.card-body -->
                </div>
              </div>
            </div>
            <hr>
            <div class="card card-primary card-outline">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    @include('dashboard-components.ongoing')
                  </div>
                  <div class="col-md-6">
                    @include('dashboard-components.upcoming')
                  </div>
                </div>
              </div>
            </div>
            <hr>
            <div class="card card-primary card-outline">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    @include('dashboard-components.reviewers')
                  </div>
                  <div class="col-md-6">
                    @include('dashboard-components.projects')
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            @include('dashboard-components.profile')
          </div>
        </div>
        <!-- /.row -->
        <br>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->


@endsection

@section('scripts')
    {!! Html::script('js/jquery.dataTables.min.js') !!}
    {!! Html::script('js/dataTables.bootstrap4.min.js') !!}
    <script type="text/javascript">
      $(document).ready(function() {

        $('.datatable').DataTable({"order": [],})

      });
  </script>
@endsection