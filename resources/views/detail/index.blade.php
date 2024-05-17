@extends('layouts.user_type.auth')
@section('css_script_bottom')
<link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">

<style>
  table.dataTable th {
  font-size: 14px;
  text-align: center;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
}
table.dataTable td {
  font-size: 14px;
  text-align: justify;
  white-space: pre-wrap;
  word-wrap: normal;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
}
.col-md-4{
    margin-right: 10px;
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
<script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
<script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{asset('assets/js/detail_komisi/index.js')}}"></script>
    
@endsection
@section('content')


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
                        <select id="year_detail" class="form-control year_detail">
                            <?php
                            $earliest_year = 2019;
                            foreach (range(date('Y'), $earliest_year) as $x) {
                                print '<option value="'.$x.'">'.$x.'</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="komisi_name">Komisi</label>
                        <select name="komisi_name" class="form-control @error('komisi_name') is-invalid @enderror" id="komisi_name">
                            <option value="">SEMUA</option>
                            @foreach ($komisi as $item)
                                <option value="{{ $item->id }}"{{ old('id_komisi') == $item->id ? 'selected' : null }}>{{ $item->nama_komisi }}</option>
                            @endforeach
                            @if($errors->has('komisi_name'))
                                <span id="komisi-name-error" class="error invalid-feedback">{{ $errors->first('komisi_name') }}</span>
                            @endif
                        </select>
                    </div>
                </div>
            
                <table class="table table-bordered order-column detail_komisi">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Komisi</th>
                            <th>Kode Anggaran</th>
                            <th>Nama Pemasukan</th>
                            <th>Jumlah</th>
                            <th>Waktu</th>
                            <th>RABG</th>
                            <th>RABG Perubahan</th>
                            <th>Persentase</th>
                    
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
    
@endsection