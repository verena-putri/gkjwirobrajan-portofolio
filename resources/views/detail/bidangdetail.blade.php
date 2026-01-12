@extends('pelayanan.main-layout.main-layout')

@section('css_script_bottom')
{{-- <link rel="stylesheet" href="{{ asset('plugins/toastr/toastr.min.css') }}"> --}}
{{-- <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}"> --}}

<link rel="stylesheet" href="{{ asset('admin-assets/plugins/fontawesome-free/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('admin-assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
<link rel="stylesheet" href="{{ asset('admin-assets/dist/css/adminlte.min.css') }}">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

@endsection

@section('content-header')
<div class="content-header">
    <div class="container-fluid">
     
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">{{$bidang->nama_bidang}}</h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>

    </div>
</div>
@endsection

@section('js_script')
{{-- <script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script> --}}
{{-- <script src="{{ asset('plugins/daterangepicker/daterangepicker.js') }}"></script> --}}
{{-- <script src="{{ asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script> --}}
{{-- <script src="{{ asset('jscript/pemasukan/form.js')}}"></script> --}}

<script src="{{ asset('admin-assets/plugins/jquery/jquery.min.js')}}"></script>
<script src="{{ asset('admin-assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{ asset('admin-assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
{{-- <script src="{{ asset('admin-assets/dist/js/adminlte.min.js')}}"></script> --}}
<script src="{{ asset('admin-assets/dist/js/demo.js')}}"></script>

@endsection

@section('body')

<section class="content">

  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <!-- Default box -->
        @foreach($komisi as $k)
        <div class="card">
          <div class="card-header">
            <h1 class="card-title">{{$k->nama_komisi}}</h1>
            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          <div class="card-body">
            <p style="text-align: justify; white-space: pre-wrap; word-wrap: normal;">{{$k->detail_tugas}}</p>
          </div>
          <!-- /.card-body -->
          <div class="card-footer text-right">
            <a href="{{ route('detail_komisi', ['id' => $k->id]) }}" class="btn btn-sm btn-primary">Detail</a>
          </div>
          <!-- /.card-footer-->
        </div>
        @endforeach
        <!-- /.card -->
      </div>
    </div>
  </div>
</section>
<!-- /.content -->
</div>     
@endsection

