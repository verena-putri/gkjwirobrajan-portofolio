@extends('layouts.user_type.auth')
@section('css_script_bottom')
<link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">

<style>



.bg-blue {
    background-color: rgb(126, 161, 248);
}
.bg-red {
    background-color: rgb(253, 118, 118);
}
label{
    font-size: 16px;
}
.nav-pills .nav-item .nav-link {
    background-color: transparent; /* Menghapus latar belakang pada semua tab */
}
.nav-pills .nav-item .nav-link.active {
    background-color: rgb(138, 171, 254); /* Warna latar belakang gelap */
}
.sticky{
    position: sticky;
    right: 0;
}
.red-background {
    background-color: rgb(248, 66, 0) !important;
    color:white;
}
.red-soft-background{
    background-color: rgb(103, 0, 0) !important;
    color:white;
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
<script src="{{ asset('assets/js/pemasukan/index.js')}}"></script>
<script src="{{ asset('assets/js/pemasukan/transaksi.js')}}"></script>
<script src="{{ asset('assets/js/pemasukan/tahunan.js')}}"></script>
<script src="{{ asset('assets/js/pemasukan/mingguan.js')}}"></script>


@endsection

@section('content')
<div class="content-header">
    <div class="container-fluid">
            <div class="row d-flex flex-row">
                <div class="col-sm-2 mr-10">
                    <a href="{{ route('tambah.pemasukan') }}">
                        <button type="button" class="btn btn-outline-primary btn-block col-11" style="width: 200px;">
                            <i class="fa fa-plus"></i> Tambah RABG
                        </button>
                    </a>
                </div>
                &nbsp;
                &nbsp;
                &nbsp;
                &nbsp;
                &nbsp;
                &nbsp;
              
                <div class="col-sm-2">
                    <a href="{{ route('add.trpemasukan') }}">
                        <button type="button" class="btn btn-outline-primary btn-block col-11" style="width: 200px;">
                            <i class="fa fa-plus"></i> Tambah Transaksi
                        </button>
                    </a>
                </div>
            </div>
   
        
    </div>
</div>

<div class="card card-solid">
    <div class="card-body">
        <div class="container-fluid">
            <div class="row">
                <div class="nav-wrapper position-relative ">
                    <ul class="nav nav-pills nav-fill p-1 text-white font-weight-bold" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link mb-0 px-0 py-1 active" data-bs-toggle="tab" href="#transaksi" role="tab" aria-controls="preview" aria-selected="true">
                                <i class="ni ni-money-coins text-sm me-2"></i> Transaksi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#laporan-tahunan" role="tab" aria-controls="code" aria-selected="false">
                                <i class="ni ni-money-coins text-sm me-2"></i> Laporan Tahunan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#laporan-mingguan" role="tab" aria-controls="code" aria-selected="false">
                                <i class="ni ni-money-coins text-sm me-2"></i> Laporan Mingguan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#laporan-ringkas" role="tab" aria-controls="code" aria-selected="false">
                                <i class="ni ni-money-coins text-sm me-2"></i> Laporan Ringkas
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="tab-content col-12" id="nav-tabContent">
                    <div class="tab-pane fade show active" id="transaksi" role="tabpanel" aria-labelledby="transaksi-tab"> 
                       @include('keuangan.transaksi.indextransaksi')
                    </div>

                    {{-- Laporan Tahunan --}}
                    <div class="tab-pane fade" id="laporan-tahunan" role="tabpanel" aria-labelledby="laporan-tahunan-tab"> 
                        @include('keuangan.transaksi.indextahunan')
                  
                    </div>

                    {{-- Laporan Mingguan --}}
                    <div class="tab-pane fade" id="laporan-mingguan" role="tabpanel" aria-labelledby="laporan-mingguan-tab"> 
                        @include('keuangan.transaksi.indexmingguan')
                    </div>


                    {{-- Laporan ringkas --}}
                    <div class="tab-pane fade" id="laporan-ringkas" role="tabpanel" aria-labelledby="laporan-ringkas-tab">
                       @include('keuangan.transaksi.indexringkasan')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

   
    
@endsection