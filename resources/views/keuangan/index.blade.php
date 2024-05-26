@extends('layouts.user_type.auth')
@section('css_script_bottom')
<link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">

<style>
.tables{
    overflow-x: scroll;
    width: 50%;

}
table.dataTable th {
  font-size: 14px;
  /* width:50% !important; */
  text-align: center;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
}
table.dataTable td {
    /* width:100% !important; */
  font-size: 14px;
  text-align: justify;
  white-space: pre-wrap;
  word-wrap: normal;
  width: 100px;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
}
table .tables{
    width : 100px;
    
}
.bg-blue {
    background-color: rgb(126, 161, 248);
}
.bg-red {
    background-color: rgb(253, 118, 118);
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
                <div class="nav-wrapper position-relative">
                    <ul style="background-color:rgb(126, 161, 248);" class="nav nav-pills nav-fill p-1 text-white font-weight-bold" role="tablist">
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
                    <div class="tab-pane fade show active col-12" id="transaksi" role="tabpanel" aria-labelledby="transaksi-tab"> 
                        <div class="card col-12">
                            <div class="card-header">
                                <h3 class="card-title">Laporan Transaksi Harian</h3>
                            </div>

                            <div class = "box d-flex">
                                <div class="col-md-1 button">
                                    <label>Tahun</label>
                                    <select id="filtering-tahun" class="form-control col-md-12">
                                
                                        <?php
                                        $earliest_year = 2019;
                                        $current_year = date('Y');
                                        foreach (range($current_year, $earliest_year) as $x) {
                                            $selected = ($x == $current_year) ? 'selected' : ''; // Tandai tahun saat ini sebagai terpilih
                                            print '<option value="'.$x.'" '.$selected.'>'.$x.'</option>';
                                        }
                                        ?>
                                    </select>
                                </div>&nbsp;&nbsp;
                                

                                <div class = "col-md-3 button">
                                    <label>Kode Anggaran</label>
                                    <div class="input-group date col-sm-10 col-md-12">
                                        <select id="kode" class="form-control">
                                            <option value="">Semua</option>
                                                
                                        </select>
                                    </div>
                                </div>&nbsp;&nbsp;

                                
                                <div class = "col-md-3 button" >
                                    <label>Tanggal Awal</label>
                                    <div class="input-group date col-sm-13" id="tanggal_awal">
                                        <input type ="date" class="form-control col-md-12 " id="tanggal-awal" data-target="#tanggal_awal"  />
                                    </div>
                                </div>&nbsp;&nbsp;

                                <div class = "col-md-3 button">
                                    <label>Tanggal Akhir</label>
                                    <div class="input-group date col-sm-13" id="tanggal_akhir">
                                        <input type ="date" class="form-control col-md-12" id="tanggal-akhir" data-target="#tanggal_akhir"  />
                                    </div>
                                </div>&nbsp;&nbsp;

                                <div class = "col-md-2 button">
                                    <label>Pencatat</label>
                                    <div class="input-group date col-sm-12">
                                        <select id="person-entry" class="form-control">
                                            <option value="">Semua</option>
                                            @foreach ($data as $item)
                                            <option value="{{ $item->person_entry }}" data-id-tersier="{{ $item->person_entry }}" {{ old('id') == $item->person_entry ? 'selected' : null }} >{{ $item->person_entry }}</option>
                    
                                            @endforeach         
                                            @if($errors->has('id_MA'))
                                                <span id="id-MA-error" class="error invalid-feedback">{{ $errors->first('id_MA') }}</span>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class = "box d-flex">
                                <div class = "col-md-3 button">
                                    <label>Total Uang Keluar</label>
                                    <div class="input-group" style="margin-right:50px;" >
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="text" id="totalkeluar" name="uang_masuk" class="form-control @error('uang_masuk') is-invalid @enderror uang_masuk"  value="{{ old('uang_masuk') }}" readonly placeholder="Uang Masuk ">
                                        @if($errors->has('uang_masuk'))
                                            <span id="uang_masuk-error" class="error invalid-feedback">{{ $errors->first('uang_masuk') }}</span>
                                        @endif
                                        <div class="input-group-append">
                                            <span class="input-group-text">,00</span>
                                        </div>
                                    </div>
                                </div>&nbsp;&nbsp;

                                <div class = "col-md-3 button">
                                    <label>Total Uang Masuk</label>
                                    <div class="input-group" style="margin-right:50px;" >
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="text" id="totalmasuk" name="uang_masuk" class="form-control @error('uang_masuk') is-invalid @enderror uang_masuk"  value="{{ old('uang_masuk') }}" readonly placeholder="Uang Masuk ">
                                        @if($errors->has('uang_masuk'))
                                            <span id="uang_masuk-error" class="error invalid-feedback">{{ $errors->first('uang_masuk') }}</span>
                                        @endif
                                        <div class="input-group-append">
                                            <span class="input-group-text">,00</span>
                                        </div>
                                    </div>
                
                                </div>&nbsp;&nbsp;
        
                            </div>
                        
                            
                            <div class="card-body">
                                
                                    <table class="table table-bordered order-column transaksi table-hover" style="width:250%">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Tanggal Entry</th>
                                                <th>Tanggal Transaksi</th>
                                                <th>Kode Anggaran</th>
                                                <th>Keterangan Alokasi MA</th>
                                                <th>Uraian</th>
                                                <th>Masuk</th>
                                                <th>Keluar</th>
                                                <th>Sumber Dari</th>
                                                <th>Kepada</th>
                                                <th>Entry</th>
                                                {{-- <th>Dokumen</th> --}}
                                                <th></th>
                                            </tr>
                                        </thead>
                                    </table>
                
                            </div>
                        </div>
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