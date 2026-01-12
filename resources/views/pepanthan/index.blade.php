@extends('layouts.user_type.auth')

@section('css_script_bottom')
<link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">

<style>
/* .table{
    overflow-x: scroll;
    max-width: 100%;

}
table.dataTable th {
  font-size: 20px;
  width:50% !important;
  text-align: center;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
} */
table.dataTable td {
    /* width:100% !important; */
  /* font-size: 20px; */
  text-align: justify;
  white-space: pre-wrap;
  word-wrap: normal;
  /* width: 100px;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif; */
}
.table.dataTable thead th, .table.dataTable tbody td {
    border-right: 1px solid  rgb(159, 199, 197) !important;
}

.bg-blue {
    background-color: rgb(126, 161, 248);
}
.bg-red {
    background-color: rgb(253, 118, 118);
}
.nav-pills .nav-item .nav-link {
    background-color: transparent; /* Menghapus latar belakang pada semua tab */
}
.nav-pills .nav-item .nav-link.active {
    background-color: rgb(138, 171, 254); /* Warna latar belakang gelap */
}





</style>
@endsection

@section('js_script')

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="{{ asset('assets/plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('assets/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/plugins/daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<script>
    var successMsg = "{{ session()->get('success') }}";
    var deleteMsg  = "{{ session()->get('deleted') }}";
    var addSuccess = "{{ session()->get('Success') }}";
</script>
<script src="{{ asset('assets/plugins/toastr/toastr.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/plugins/jszip/jszip.min.js') }}"></script>
<script src="{{ asset('assets/plugins/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ asset('assets/plugins/pdfmake/vfs_fonts.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('assets/js/pepanthan/index.js')}}"></script>
<script src="{{ asset('assets/js/pepanthan/personalia.js')}}"></script>
<script src="{{ asset('assets/js/pepanthan/rera.js')}}"></script>
<script src="{{ asset('assets/js/pepanthan/evaluasi.js')}}"></script>
<script src="{{ asset('assets/js/pepanthan/helpers.js')}}"></script>


@endsection

@section('content')
<div class="card card-solid">
    <div class="card-body">
        <div class="container-fluid">
            <div class="row">
                <div class="nav-wrapper position-relative end-0">
                    <ul class="nav nav-pills nav-fill p-1" role="tablist">
                      <li class="nav-item">
                        <a class="nav-link mb-0 px-0 py-1 active" data-bs-toggle="tab" href="#pepanthan" role="tab" aria-controls="preview" aria-selected="true">
                        Pepanthan
                        </a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#personalia" role="tab" aria-controls="code" aria-selected="false">
                           Personalia
                        </a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#rera" role="tab" aria-controls="code" aria-selected="false">
                           Rencana dan Realisasi
                        </a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#evaluasi" role="tab" aria-controls="code" aria-selected="false">
                          Evaluasi
                        </a>
                      </li>
                      {{-- <li class="nav-item">
                        <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#laporan-keuangan" role="tab" aria-controls="code" aria-selected="false">
                           Laporan Keuangan
                        </a>
                      </li> --}}
                    </ul>
                </div>

                <div class="tab-content col-12" id="nav-tabContent">
                    {{-- PEPANTHAN --}}
                    <div class="tab-pane fade show active col-12" id="pepanthan" role="tabpanel" aria-labelledby="pepanthan-tab"> 
                      @include('pepanthan.informasi')
                    </div>

                    {{-- PERSONALIA --}}
                    <div class="tab-pane fade" id="personalia" role="tabpanel" aria-labelledby="personalia-tab"> 
                       @include('pepanthan.personalia.index')
                    </div>

                    {{-- RENCANA DAN REALISASI --}}
                    <div class="tab-pane fade" id="rera" role="tabpanel" aria-labelledby="rera-tab"> 
                      @include('pepanthan.rencanarealisasi.index')
                    </div>


                    {{-- EVALUASI --}}
                    <div class="tab-pane fade" id="evaluasi" role="tabpanel" aria-labelledby="evaluasi-tab">
                      @include('pepanthan.evaluasi.index')
                    </div>

                    {{-- LAPORAN KEUANGAN --}}
                    {{-- <div class="tab-pane fade" id="laporan-keuangan" role="tabpanel" aria-labelledby="laporan-keuangan-tab">
                        <h6>LAPORAN KEUANGAN TAB</h6>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
</div>


@endsection