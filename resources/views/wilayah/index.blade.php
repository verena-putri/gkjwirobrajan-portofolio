@extends('layouts.user_type.auth')

@section('css_script_bottom')
<link rel="stylesheet" href="{{ asset('admin-assets/plugins/toastr/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('admin-assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('admin-assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('admin-assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
@endsection
<style>
  /* table.dataTable th {
  font-size: 18px;
  text-align: center;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
} */
table.dataTable td {
  /* font-size: 18px; */
  text-align: justify;
  white-space: pre-wrap;
  word-wrap: normal;
  /* font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif; */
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
@section('js_script')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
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

<script src="{{ asset('assets/js/wilayah/index.js')}}"></script>    
<script>
    $(document).on('click', '.delete', function() {
    var id = $(this).data('id');
    var url = $(this).data('url') + '/' + id;
    
    // Tampilkan modal konfirmasi penghapusan jika diperlukan
    $('#deleteModal').modal('show');

    // Set action URL untuk form konfirmasi hapus
    $('#confirmDeleteForm').attr('action', url);
});

    
</script>
@endsection

@section('content')
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
 

      <div class="col-sm-5">
        <a href="{{ route('wilayah.tambah')  }}">
            <button type="button" class="btn btn-outline-primary btn-block col-3" style="margin-top: 10px">
                <i class="fa fa-plus">
                    </i> Tambah Wilayah
            </button>
        </a>
      </div>
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->


    <div class="row" >
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                  
                    <table class="table wilayah row-border order-column" style="border:2px solid rgb(159, 199, 197); overflow-x:auto;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tombol</th>
                                <th>Nama Wilayah</th>
                                <th>Detail Tugas</th>
                                <th>Visi Misi</th>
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
