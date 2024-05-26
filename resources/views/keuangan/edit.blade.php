@extends('pelayanan.main-layout.main-layout')
@section('css_script_bottom')
<link rel="stylesheet" href="{{ asset('admin-assets/plugins/toastr/toastr.min.css') }}">
@endsection


@section('content-header')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h2 class="page-header">{{$title}}</h2>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="{{ route('pemasukan')}}">Transaksi</a></li>
                  <li class="breadcrumb-item active">Form Edit</li>
                </ol>
            </div>
            <!-- /.col-lg-12 -->
        </div>

    
    </div>
</div>
@endsection


@section('body')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <a href={{url('/transaksi_keuangan/add'.$idS->id)}} class="tambah btn btn-primary btn-sm">Tambah</a>
                <form method="POST" action="{{ route('updaterabg.pemasukan') }}">
                    <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />
                    <input name="id_pemasukan" value="{{ $data->id }}" />
                    <input name="id_sekunder"  value="{{ $idS->id }}" />
                    
                    <div class="form-group"  style="width:500px;">
                        <label for="id_komisi">id Komisi</label>
                        <input type="text" name="id_komisi" class="form-control @error('id_komisi') is-invalid @enderror" id="id_komisi" value="{{ isset($data->id_komisi) ? $data->id_komisi :  old('id_komisi') }}" placeholder="id_komisi">
                        @if($errors->has('id_komisi'))
                            <span id="id_komisi-error" class="error invalid-feedback">{{ $errors->first('id_komisi') }}</span>
                        @endif
                    </div>

                    <div class="form-group"  style="width:500px;"   >
                        <label>Sumber</label>
                        <select name="asal_dana" class="form-control @error('asal_dana') is-invalid @enderror" id="asal_dana">
                            <option value="">--- Pilih ---</option>
                            <option value="Majelis" {{ old('asal_dana',$idS->asal_dana) == 'Majelis' ? 'selected' : '' }}>Majelis</option>
                        </select>
                    </div>

                    <div type = "hidden" class="form-group"  style="width:500px;"   >
                        <label>Status</label>
                        <select name="status" class="form-control @error('status') is-invalid @enderror" id="status">
                            <option value="">--- Pilih ---</option>
                            <option value="Pemasukan"  {{ old('status',$data->status) == 'Pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                            <option value="Pengeluaran"  {{ old('status',$data->status) == 'Pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                        </select>
                        {{-- @error('edulevel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror --}}
                    </div>
      

                    {{-- Kode Anggaran --}}

                    <div class="form-group"  style="width:500px;"   >
                        <label>Kode Anggaran</label>
                        <select name="id_MA" class="form-control @error('id_MA') is-invalid @enderror" id="kode_anggaran">
                            <option value="">--- Pilih ---</option>

                            @foreach ($kode as $item)
                                <option value="{{ $item->id }}"{{ old('id_MA', $data->id_MA) == $item->id ? 'selected' : null }} >{{ $item->kode_anggaran }} - {{$item->nama_anggaran}}</option>
           
                            @endforeach         
                            @if($errors->has('id_MA'))
                                <span id="id-MA-error" class="error invalid-feedback">{{ $errors->first('id_MA') }}</span>
                            @endif
                        </select>
                        {{-- @error('edulevel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror --}}
                    </div>

                    <div class="form-group"  style="width:500px;"   >
                        <label>Tahun Masuk</label>
                        <input type="text" name="tahun" class="form-control @error('tahun') is-invalid @enderror" id="tahun" value="{{ isset($data->tahun) ? $data->tahun : old('tahun') }}" placeholder="Masukkan Tahun Pemasukan">
                        @if($errors->has('tahun'))
                            <span id="tahun-error" class="error invalid-feedback">{{ $errors->first('tahun') }}</span>
                        @endif
                    </div>

                   
                
                    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                    <script>
                    $(document).ready(function () {
                        $('.jumlah').on('input', function () {
                            // Hapus semua karakter kecuali angka dan titik desimal
                            var value = $(this).val().replace(/[^0-9,]/g, '');

                            // Pisahkan bagian desimal dan bilangan bulat
                            var parts = value.split('.');

                            if (parts.length > 1) {
                                // Jika ada bagian desimal, pastikan bagian desimal memiliki maksimal 2 digit
                                parts[1] = parts[1].substring(0, 2);
                            }

                            // Gabungkan kembali bilangan bulat dan desimal dengan format ribuan
                            var formattedValue = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');

                            if (parts.length > 1) {
                                formattedValue += '.' + parts[1];
                            }

                            // Update the input value with the formatted value
                            $(this).val(formattedValue);
                        });
                    });

                    </script>


                    

                    <div class="form-group"  style="width:500px;">
                        <label for="waktu">Waktu Rencana Anggaran</label>
                        <input type="text" name="waktu" class="form-control @error('waktu') is-invalid @enderror" id="waktu" value="{{ isset($idS->waktu) ? $idS->waktu : old('waktu') }}" placeholder="Masukkan Waktu Kegiatan">
                        @if($errors->has('waktu'))
                            <span id="waktu-error" class="error invalid-feedback">{{ $errors->first('waktu') }}</span>
                        @endif
                    </div>

                    <label for="rabg">RABG</label>
                    <div class="input-group" style="width:500px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp</span>
                        </div>
                        <input type="text" name="rabg" class="form-control @error('rabg') is-invalid @enderror jumlah" value="{{ isset($idS->rabg) ? number_format($idS->rabg, 0, ',', '.') : old('rabg') }}" {{ $idS->rabg != 0 ? 'readonly' : '' }} placeholder="Masukkan Jumlah RABG">
                        @if($errors->has('rabg'))
                            <span id="rabg-error" class="error invalid-feedback">{{ $errors->first('rabg') }}</span>
                        @endif
                        <div class="input-group-append">
                        <span class="input-group-text">,00</span>
                        </div>
                    </div>

                    <label for="rabg">RABG Perubahan</label>
                    <div class="input-group" style="width:500px;">
                        <div class="input-group-prepend">
                        <span class="input-group-text">Rp</span>
                        </div>
                        <input type="text" name="rabg_perubahan" class="form-control @error('rabg_perubahan') is-invalid @enderror jumlah" value="{{ isset($idS->rabg_perubahan) ? number_format($idS->rabg_perubahan, 0, ',', '.') : old('rabg_perubahan') }}" {{ $idS->rabg_perubahan != 0 ? 'readonly' : '' }} placeholder="Masukkan Jumlah RABG Perubahan">
                        @if($errors->has('rabg_perubahan'))
                            <span id="rabg-perubahan-error" class="error invalid-feedback">{{ $errors->first('rabg_perubahan') }}</span>
                        @endif
                        <div class="input-group-append">
                        <span class="input-group-text">,00</span>
                        </div>
                    </div>


             
                    <br>
                    <br>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('/keuangan') }}" class="btn btn-danger">Batalkan</a>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body" >
                {{-- @if($errors->any())
                    {{ implode('', $errors->all('<div>:message</div>')) }}
                @endif --}}
                <table class="table table-bordered order-column pemasukanTersier" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Keterangan</th>
                            <th>Jumlah</th>
                            <th>Tanggal Transaksi</th>
                            <th>Yang Menyerahkan</th>
                            <th>Yang Menerima</th>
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
@section('js_script')
<script src="{{ asset('admin-assets/plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/toastr/toastr.min.js') }}"></script>
<script src="{{asset('js/pemasukan/form.js')}}"></script>
<script src="{{asset('js/pemasukan/pemasukanTersier.js')}}"></script>
<script>
    var successMsg = "{{ session()->get('success') }}";
    var deleteMsg = "{{ session()->get('deleted') }}";
    var addSuccess = "{{ session()->get('Success') }}";
</script>


@endsection