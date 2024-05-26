@extends('layouts.user_type.auth')

@section('js_script')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script src="{{ asset('assets/js/pemasukan/form.js')}}"></script>
<script>
$(document).ready(function () {
    $("#tahun").on("change", function () {
        var selectedYear = $(this).val();
        $.ajax({
            url: "/get-kode-anggaran", 
            type: "GET",
            data: { tahun: selectedYear },
            success: function (data) {
                $("#kode").find('option').remove().end();
                $("#kode").append('<option value="">--- Pilih ---</option>');

                for (var i = 0; i < data.length; i++) {
                    $("#kode").append('<option value="' + data[i].id + '" data-id-komisi="' + data[i].id_komisi + '">' + data[i].kode_anggaran + ' - ' + data[i].nama_anggaran + '</option>');
                }

            },
            error: function () {
                console.log("Gagal mengambil data kode anggaran");
            }
        });
    });
});
</script>
<script>
    $(document).ready(function () {
        $("#kode").change(function () {
            var selectedKodeAnggaran = $("#kode option:selected").text();
            var selectKode = $("#kode option:selected").data('id-komisi');
            console.log('select',selectedKodeAnggaran);
            console.log('id_komisi',selectKode);

     

            $('#id_komisi').val(selectKode);
            if (selectedKodeAnggaran.startsWith('M') || selectedKodeAnggaran.startsWith('m')) {
                $('#status').val('Pemasukan');
            } else if (selectedKodeAnggaran.startsWith('K') || selectedKodeAnggaran.startsWith('k')) {
                $('#status').val("Pengeluaran");
            }

        });
    });
</script>


<script>
    $(document).ready(function () {
        $('.jumlah').on('input', function () {
            var value = $(this).val().replace(/[^0-9,]/g, '');

            var parts = value.split('.');

            if (parts.length > 1) {
                parts[1] = parts[1].substring(0, 2);
            }

            var formattedValue = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            if (parts.length > 1) {
                formattedValue += '.' + parts[1];
            }

            $(this).val(formattedValue);
        });
    });

    </script>

<script>
    $(document).ready(function () {
        function initializeKodeAnggaranOptions() {
            var selectedYear = $("#tahun").val();
                $.ajax({
                url: "/get-kode-anggaran", 
                type: "GET",
                data: { tahun: selectedYear },
                success: function (data) {
                    // Hapus opsi yang ada
                    $("#kode").find('option').remove().end();
                    $("#kode").append('<option value="">--- Pilih ---</option>');
                    for (var i = 0; i < data.length; i++) {
                        $("#kode").append('<option value="' + data[i].id + '" data-id-komisi="' + data[i].id_komisi + '">' + data[i].kode_anggaran + ' - ' + data[i].nama_anggaran + '</option>');
                    }

                },
                error: function () {
                    console.log("Gagal mengambil data kode anggaran");
                }
            });
        }
    
        initializeKodeAnggaranOptions();
            $("#tahun").on("change", function () {
            initializeKodeAnggaranOptions();
        });
    });
    </script>
    

@endsection
@section('content')


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
      

                <form method="POST" action="{{ route('simpan.pemasukan') }}">
                    <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />
                    @if($errors->any())
                    {{ implode('', $errors->all('<div>:message</div>')) }}
                    @endif
                    <div class="form-group"  style="width:500px; display:none;">
                        <label for="id_komisi">id Komisi</label>
                        <input type="text" name="id_komisi" class="form-control @error('id_komisi') is-invalid @enderror" id="id_komisi" value="{{ old('id_komisi') }}" placeholder="id_komisi">
                        @if($errors->has('id_komisi'))
                            <span id="id-komisi-error" class="error invalid-feedback">{{ $errors->first('id_komisi') }}</span>
                        @endif
                    </div>

                    <div  class="form-group"  style="width:500px; display:none;">
                        <label>Status</label>
                        <select name="status" class="form-control @error('status') is-invalid @enderror" id="status">
                            <option  value="">--- Pilih ---</option>
                            <option value="Pemasukan">Pemasukan</option>
                            <option value="Pengeluaran">Pengeluaran</option>
                        </select>
                        {{-- @error('edulevel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror --}}
                    </div>

                    <div class="form-group"  style="width:500px; display:none;">
                        <label>Sumber</label>
                        <select name="asal_dana" class="form-control @error('asal_dana') is-invalid @enderror" id="asal_dana">
                            <option value="Majelis">Majelis</option>
                        </select>
                    </div>

                
                    {{-- NAMA KOMISI --}}

                    <div class="form-group" style="width:500px;">
                        <label>Tahun</label>
                        <select name="tahun" class="form-control @error('tahun') is-invalid @enderror" id="tahun">
                            <option value="">Pilih Tahun</option>
                            @php
                                $currentYear = date('Y');
                                $selectedYear = old('tahun') ? old('tahun') : $currentYear;
                            @endphp
                            @for ($year = $currentYear; $year >= 2019; $year--)
                                <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endfor
                        </select>
                        @if ($errors->has('tahun'))
                            <span id="tahun-error" class="error invalid-feedback">{{ $errors->first('tahun') }}</span>
                        @endif
                    </div>
                    

                   
                    {{-- Kode Anggaran --}}
                    <div class="form-group"  style="width:500px;"   >
                        <label>Kode Anggaran</label>
                        <select name="id_MA" class="form-control @error('id_MA') is-invalid @enderror" id="kode">
                            <option value="">--- Pilih ---</option>
                            @foreach ($kode as $nilai)
                            <option value="{{ $nilai->id_komisi }}" data-id-komisi="{{ $nilai->id_komisi }}" {{ old('id_MA') == $nilai->id ? 'selected' : null }}>
                                {{ $nilai->kode_anggaran }} - {{ $nilai->nama_anggaran }}
                            </option>
                             @endforeach
                               
                            @if($errors->has('id_MA'))
                                <span id="id-MA-error" class="error invalid-feedback">{{ $errors->first('id_MA') }}</span>
                            @endif
                        </select>
                    </div>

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


                    <br>
                    <br>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('/keuangan') }}" class="btn btn-danger">Batalkan</a>
                </form>
            </div>
        </div>
    </div>
</div>

    
@endsection
