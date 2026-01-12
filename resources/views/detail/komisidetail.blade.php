@extends('layouts.user_type.pelayanan')

@section('css_script_bottom')
<link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
<style>
  /* table.dataTable th {
  font-size: 18px;
  text-align: center;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
} */
table.dataTable td:nth-child(7) {
    width: 600px;
    text-align: justify;
    white-space: pre-wrap;
    word-wrap: normal;
    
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

</style>
@endsection

@section('js_script')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script> <!-- Tambahkan ini -->
<script>
    var successMsg = "{{ session()->get('success') }}";
    var deleteMsg = "{{ session()->get('deleted') }}";
    var addSuccess = "{{ session()->get('Success') }}";
</script>
<script src="{{ asset('assets/plugins/toastr/toastr.min.js') }}"></script>
<script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
<script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{asset('assets/js/pemasukan/detail.js')}}"></script>
<script src="{{asset('assets/js/personalia/detailpersonalia.js')}}"></script>
<script src="{{asset('assets/js/evaluasi/detail.js')}}"></script>

    
@endsection


@section('content')


<div class="card card-solid">
    <div class="card-body" style="background: rgb(126, 161, 248)">
      <div class="container-fluide">
        <div class="row">
          {{-- <div class="col-12 col-sm-6">
            <h3 class="my-3">INFORMASI LENGKAP {{$det_komisi->nama_komisi}}</h3>
            <hr>
            <h4>Tugas</h4>
            <div class="btn-group btn-group-toggle" data-toggle="buttons">
             <P style="text-align: justify; white-space: pre-wrap; word-wrap: normal;">{{$det_komisi->detail_tugas}}</P>
            </div> 
          </div> --}}

          <nav class="w-100">
            <div class="nav nav-tabs" id="product-tab" role="tablist">
              <a class="nav-item nav-link active" id="pemasukan-tab" data-toggle="tab" href="#pemasukan" role="tab" aria-controls="pemasukan" aria-selected="true">Transaksi</a>
              <a class="nav-item nav-link" id="personalia-tab" data-toggle="tab" href="#person" role="tab" aria-controls="personalia" aria-selected="false">Personalia</a>
              <a class="nav-item nav-link" id="evaluasi-tab" data-toggle="tab" href="#evaluasi" role="tab" aria-controls="evaluasi" aria-selected="false">Evaluasi</a>
            </div>
          </nav>
          <div class="tab-content col-12" id="nav-tabContent">
            <div class="tab-pane active show active col-12" id="pemasukan" role="tabpanel" aria-labelledby="pemasukan-tab">
              <div class="card col-12">
                <div class="card-header">
                  <h3 class="card-title">LAPORAN TRANSAKSI</h3>
                </div>
                <div class="box d-flex">
                  <div class="col-md-4">
                    <a href="{{ route('tambah.komisi.transaksi',['id'=>$det_komisi->id]) }}">
                      <button type="button" class="btn btn-outline-primary btn-block col-7 font-weight-bold" style="width: 200px;">
                        <i class="fa fa-plus"></i> Tambah
                      </button>
                    </a>
                  </div>
                </div>

                <div class = "box d-flex col-9" style="margin-bottom:10px;">
                  <div class="col-md-4">
                      <label>Tahun</label>
                      <select id="tahun_detail" class="form-control tahun_detail">
                          <?php
                          $earliest_year = 2019;
                          foreach (range(date('Y'), $earliest_year) as $x) {
                              print '<option value="'.$x.'">'.$x.'</option>';
                          }
                          ?>
                      </select>
                  </div>
                </div>
                
                <div class="card">
                  <div class="card-body">
                    <table class="table order-column detail" style="border:2px solid rgb(159, 199, 197); overflow-x:auto;">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Nama Komisi</th>
                          <th>Kode Anggaran</th>
                          <th>Keterangan</th>
                          <th>RABG</th>
                          <th>RABG Perubahan</th>
                          <th>Jumlah</th>
                          <th>Persentase</th>
                          <th>Asal Dana</th>
                          <th>Waktu</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                    </table>
                  </div>
                </div>
                
              </div>
            </div>


            {{-- Personalia --}}
            <div class="tab-pane" id="person" role="tab-panel" aria-labelledby="personalia-tab">
              @include('detail.personalia')
            </div>
  
            {{-- Evaluasi --}}
  
            <div class="tab-pane" id="evaluasi" role="tab-panel" aria-labelledby="evaluasi-tab">
              @include('detail.evaluasi')
            </div>
  
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
      