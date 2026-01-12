@extends('layouts.user_type.pelayanan')

@section('css_script_bottom')
<link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
@endsection

@section('js_script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('assets/plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('assets/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/plugins/daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<script src="{{asset('assets/js/komisi/form.js')}}"></script>

<script>
$(document).ready(function () {
    $("#tahun").on("change", function () {
        var selectedYear = $(this).val();

        // Buat permintaan Ajax ke backend untuk mengambil kode anggaran berdasarkan tahun yang dipilih
        $.ajax({
            url: "/get-kode-anggaran", // Gantilah dengan URL rute di backend Anda
            type: "GET",
            data: { tahun: selectedYear },
            success: function (data) {
                // Hapus opsi yang ada
                $("#kode_anggaran").find('option').remove().end();
                $("#kode_anggaran").append('<option value="">--- Pilih ---</option>');

                // Tambahkan opsi kode anggaran berdasarkan respons Ajax
                for (var i = 0; i < data.length; i++) {
                    $("#kode_anggaran").append('<option value="' + data[i].id + '">' + data[i].kode_anggaran + ' - ' + data[i].nama_anggaran + '</option>');
                }
            },
            error: function () {
                console.log("Gagal mengambil data kode anggaran");
            }
        });
    });
});
</script>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('simpan.komisi.transaksi') }}">
                    <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />
                    <input type="hidden" name="id_komisi" value="{{ $komisi->id }}" />


                    {{-- @if($errors->any())
                    {{ implode('', $errors->all('<div>:message</div>')) }}
                    @endif --}}
                    {{-- NAMA KOMISI --}}
    
                    <div class="form-group"  style="width:500px; display: none;">
                        <label>Status</label>
                        <select name="status" class="form-control @error('status') is-invalid @enderror" id="status">
                            <option value="Pengeluaran">Pengeluaran</option>
                        </select>
                        {{-- @error('edulevel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror --}}
                    </div>

                    <div class="form-group" style="width:500px;">
                        <label>Tahun</label>
                        <select name="tahun" class="form-control @error('tahun') is-invalid @enderror" id="tahun">
                            <option value="">Pilih Tahun</option>
                            @php
                                $currentYear = date('Y');
                            @endphp
                            @for ($year = $currentYear; $year >= 2019; $year--)
                                <option value="{{ $year }}" {{ old('tahun') == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endfor
                        </select>
                        @if ($errors->has('tahun'))
                            <span id="tahun-error" class="error invalid-feedback">{{ $errors->first('tahun') }}</span>
                        @endif
                    </div>
    


                    {{-- Kode Anggaran --}}
                    <div class="form-group"  style="width:500px;"   >
                        <label>Kode Anggaran</label>
                        <select name="id_MA" class="form-control @error('id_MA') is-invalid @enderror" id="kode_anggaran">
                            <option value="">--- Pilih ---</option>

                            @foreach ($kode as $item)
                                <option value="{{ $item->id }}"{{ old('id_MA') == $item->id ? 'selected' : null }} >{{ $item->kode_anggaran }} - {{$item->nama_anggaran}}</option>
           
                            @endforeach         
                            @if($errors->has('id_MA'))
                                <span id="id-MA-error" class="error invalid-feedback">{{ $errors->first('id_MA') }}</span>
                            @endif
                        </select>
                        {{-- @error('edulevel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror --}}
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

                    <div class="form-group"  style="width:500px;"   >
                        <label>Waktu</label>
                        <input type="text" name="waktu" class="form-control @error('waktu') is-invalid @enderror" id="waktu" value="{{ old('waktu') }}" placeholder="Masukkan Waktu Perkiraan Kegiatan">
                        @if($errors->has('waktu'))
                            <span id="waktu-error" class="error invalid-feedback">{{ $errors->first('waktu') }}</span>
                        @endif
                    </div>




                    <label for="rabg">RABG</label>
                    <div class="input-group" style="width:500px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp</span>
                        </div>
                        <input type="text" name="rabg" class="form-control @error('rabg') is-invalid @enderror jumlah"  value="{{ old('rabg') }}" placeholder="Masukkan Jumlah RABG">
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
                        <input type="text" name="rabg_perubahan" class="form-control @error('rabg_perubahan') is-invalid @enderror jumlah"  value="{{ old('rabg_perubahan') }}" placeholder="Masukkan Jumlah RABG Perubahan">
                        @if($errors->has('rabg_perubahan'))
                            <span id="rabg-perubahan-error" class="error invalid-feedback">{{ $errors->first('rabg_perubahan') }}</span>
                        @endif
                        <div class="input-group-append">
                            <span class="input-group-text">,00</span>
                        </div>
                    </div>

                    {{-- JUMLAH ANGGARAN --}}
                    <label for="jumlah">Jumlah</label>
                    <div class="input-group" style="width:500px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp</span>
                        </div>
                        <input type="text" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror jumlah"  value="{{ old('jumlah') }}" id="jumlah" placeholder="Masukkan Jumlah ">
                            @if($errors->has('jumlah'))
                            <span id="jumlah-error" class="error invalid-feedback">{{ $errors->first('jumlah') }}</span>
                            @endif
                        <div class="input-group-append">
                            <span class="input-group-text">,00</span>
                        </div>
                    </div>
              
                                  


                    <div class="form-group"  style="width:500px;display: none;">
                        <label>Sumber</label>
                        <select name="asal_dana" class="form-control @error('asal_dana') is-invalid @enderror" id="asal_dana">
                            <option value="Swadaya">Swadaya</option>
                        </select>
                        {{-- @error('edulevel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror --}}
                    </div>

                    <div class="form-group"  style="width:500px;">
                        <label for="keterangan">Uraian</label>
                        <input type="text" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" value="{{ old('keterangan') }}" placeholder="Keterangan">
                        @if($errors->has('keterangan'))
                            <span id="keterangan-error" class="error invalid-feedback">{{ $errors->first('keterangan') }}</span>
                        @endif
                    </div>


                    <div class="form-group" style="width:600px;display: none;">
                        <label for="tanggal_entry" class="col-sm-10 col-form-label">Tanggal Entry</label>
                        <div class="input-group date col-sm-10" id="tanggal_entry" data-target-input="nearest">
                            <input type="text" class="form-control datetimepicker-input @error('tanggal_entry') is-invalid @enderror" name="tanggal_entry" value="{{ old('tanggal_entry', \Carbon\Carbon::now()->format('Y-m-d')) }}" data-target="#tanggal_entry"/>
                            @if($errors->has('tanggal_entry'))
                                <span id="tanggal-entry-error" class="error invalid-feedback">{{ $errors->first('tanggal_entry') }}</span>
                            @endif
                            <div class="input-group-append" data-target="#tanggal_entry" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group" style="width:600px; display: none;">
                        <label for="tanggal_transaksi" class="col-sm-10 col-form-label">Tanggal Transaksi</label>
                        <div class="input-group date col-sm-10" id="waktu_masuk" data-target-input="nearest">
                            <input type="text" class="form-control datetimepicker-input @error('tanggal_transaksi') is-invalid @enderror" name="tanggal_transaksi" value="{{ old('tanggal_transaksi', \Carbon\Carbon::now()->format('Y-m-d')) }}" data-target="#tanggal_transaksi"/>
                            @if($errors->has('tanggal_transaksi'))
                                <span id="tanggal-transaksi-error" class="error invalid-feedback">{{ $errors->first('tanggal_transaksi') }}</span>
                            @endif
                            <div class="input-group-append" data-target="#waktu_masuk" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group"  style="width:500px; display: none;">
                        <label for="penyerah">Dari</label>
                        <input type="text" name="penyerah" class="form-control @error('penyerah') is-invalid @enderror" id="penyerah" value="BENDAHARA" placeholder="Yang Menyerahkan Dana" readonly>
                        @if($errors->has('penyerah'))
                            <span id="penyerah-error" class="error invalid-feedback">{{ $errors->first('penyerah') }}</span>
                        @endif
                    </div>

                    <div class="form-group"  style="width:500px;display: none;">
                        <label for="penerima">Kepada</label>
                        <input type="text" name="penerima" class="form-control @error('penerima') is-invalid @enderror" id="penerima" value="BENDAHARA" placeholder="Yang Menerima Dana" readonly>
                        @if($errors->has('penerima'))
                            <span id="penerima-error" class="error invalid-feedback">{{ $errors->first('penerima') }}</span>
                        @endif
                    </div>
                    

                    <br>
                    <br>
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ url('/') }}" class="btn btn-danger">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

    
@endsection

