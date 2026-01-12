@extends('layouts.user_type.auth')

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
}
table.dataTable td {
  font-size: 18px;
  text-align: justify;
  white-space: pre-wrap;
  word-wrap: normal;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
} */
.table.dataTable thead th, .table.dataTable tbody td {
    border-right: 1px solid  rgb(159, 199, 197) !important;
}
</style>
@endsection

@section('js_script')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    var successMsg = "{{ session()->get('success') }}";
    var deleteMsg = "{{ session()->get('deleted') }}";
    var addSuccess = "{{ session()->get('Success') }}";
</script>
<script src="{{ asset('assets/plugins/toastr/toastr.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{asset('assets/js/kode/index.js')}}"></script>
{{-- <script>
    $(document).ready(function() {
        var table = $('.bidang').DataTable({
            // konfigurasi DataTables Anda
        });
    
        // Fungsi untuk menambahkan tooltip pada teks yang terpotong
        $('.bidang tbody').on('mouseover', 'td:nth-child(3)', function () {
            var cell = table.cell(this);
            if (cell.data().length > 50) {
                $(this).attr('title', cell.data()); // Menambahkan teks lengkap sebagai tooltip
            } else {
                $(this).removeAttr('title'); // Menghapus tooltip jika tidak diperlukan
            }
        });
    });
    </script> --}}
    
@endsection

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">{{$title}}</h1>
            </div>
            <div class="col-sm-5">
                <a  href={{ route('tambah.kode')  }}>
                    <button type="button" class="btn btn-outline-primary btn-block col-3" style="width:200px">
                        <i class="fa fa-plus">
                            </i> Tambah
                    </button>
                    <br>

                </a>
            </div>
        </div>
    </div>
</div>

<div class="row" >
    <div class="col-12">
        <div class="card">
            <div class="card-body" >
                {{-- @if($errors->any())
                    {{ implode('', $errors->all('<div>:message</div>')) }}
                @endif --}}
                <div class = "box d-flex col-9" style="margin-bottom:10px;">
                    <div class="col-md-4">
                        <label>Tahun</label>
                        <select id="tahun_kode" class="form-control tahun_kode">
                            <?php
                            $earliest_year = 2019;
                            foreach (range(date('Y'), $earliest_year) as $x) {
                                print '<option value="'.$x.'">'.$x.'</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
            
                <table class="table table-hover kode" style="border:2px solid rgb(159, 199, 197);  overflow-x:auto;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Komisi</th>
                            <th>Nama Golongan</th>
                            <th>Kode anggaran</th>
                            <th>Nama Anggaran</th>
                            <th>Tahun Kode</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
    
@endsection