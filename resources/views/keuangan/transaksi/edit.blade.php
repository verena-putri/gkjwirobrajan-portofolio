<?php
use Carbon\Carbon;

$tanggal_transaksi = isset($dataidTersier->tanggal_transaksi) ? Carbon::parse($dataidTersier->tanggal_transaksi)->locale('id')->translatedFormat('d F Y') : old('tanggal_transaksi');
?>
@extends('layouts.user_type.auth')
@section('css_script_bottom')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<style>
       .icon-kalender {
        position: relative;
        top: 7px;
        margin-left: -20px;
        cursor: pointer;
    }
</style>

@endsection

@section('js_script')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<script src="{{ asset('assets/plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('assets/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/plugins/daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<script src="{{ asset('assets/js/pemasukan/form.js')}}"></script>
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

{{-- Penanggalan dalam bahasa indonesia --}}
<script>
    $(document).ready(function(){
        // Set tanggal entry sebagai tanggal saat ini
        var currentDate = new Date();
        var formattedDate = currentDate.getDate() + ' ' + getMonthName(currentDate.getMonth()) + ' ' + currentDate.getFullYear();
        $("#tanggal_entry").val(formattedDate);
    
        $("#tanggal_entry").prop('readonly', true);
    
        $("#tanggal_transaksi").datepicker({
            dateFormat: 'dd MM yy',
            dayNames: ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
            dayNamesMin: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
            monthNames: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
            monthNamesShort: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            firstDay: 0,
            prevText: '&#x3c;Sebelumnya',
            nextText: 'Selanjutnya&#x3e;',
            changeMonth: true,
            changeYear: true,
            onClose: function(selectedDate) {
                $("#tanggal_transaksi").datepicker("option", "dateFormat", "dd MM yy");
            },
        });
    
        $("#icon-kalender").click(function() {
            $("#tanggal_entry").datepicker("show");
        });
        $("#calender-icon").click(function() {
            $("#tanggal_transaksi").datepicker("show");
        });
    
        function getMonthName(monthIndex) {
            var monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            return monthNames[monthIndex];
        }
    });
</script>




<script>
    $(document).ready(function () {
        $("#kode_anggaran, #darikepada, #jumlah").change(function () {
            var selectedKodeAnggaran = $("#kode_anggaran option:selected").text();
            var selectKode = $("#kode_anggaran option:selected").data('id-komisi');

            var jumlahInput = $('#jumlah').val();
            var nama = $('#darikepada').val();
            $('#id_komisi').val(selectKode);

            // Periksa karakter awal dari opsi yang dipilih
            if (selectedKodeAnggaran.startsWith('M')) {
                $('#uang_masuk').val(jumlahInput);
                $('#penyerah').val(nama);
                $('#penerima').val("GKJ Wirobrajan");
                $('#status').val('Pemasukan');
            } else if (selectedKodeAnggaran.startsWith('K')) {
                $('#uang_keluar').val(jumlahInput);
                $('#penyerah').val("GKJ Wirobrajan");
                $('#penerima').val(nama);
                $('#status').val("Pengeluaran");
            } 
        });

        // Trigger change event saat halaman dimuat agar nilai 'old' diaplikasikan
        $("#kode_anggaran").change();
    });
</script>

@endsection


@section('content')              
                    
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                @if($errors->any())
                {{ implode('', $errors->all('<div>:message</div>')) }}
                @endif
                <form method="POST" action="{{ route('submit.trpemasukan') }}">
                    <input type = 'hidden' name="_token" id="csrf-token" value="{{ Session::token() }}" />                  
                    <input type = 'hidden' name="id_transaksi" value="{{ $dataidTersier->id }}" />
                    <input type = 'hidden' name="id_pemasukan_sekunder"  value="{{$dataidTersier->id_pemasukan_sekunder}}" />
                    <input type = 'hidden' name="id_primer"   value="{{$dataprimer->id}}" />
                    {{-- penyerah KEGIATAN --}}

                    
                    <div class="form-group"  style="width:500px; display:none" >
                        <label for="id_komisi">id Komisi</label>
                        <input type="text" name="id_komisi" class="form-control @error('id_komisi') is-invalid @enderror" id="id_komisi" value="{{ isset($dataprimer->id_komisi) ? $dataprimer->id_komisi :  old('id_komisi') }}" placeholder="id_komisi">
                        @if($errors->has('id_komisi'))
                            <span id="id_komisi-error" class="error invalid-feedback">{{ $errors->first('id_komisi') }}</span>
                        @endif
                    </div>

                    <div  class="form-group"  style="width:500px; display:none">
                        <label>Status</label>
                        <select name="status" class="form-control @error('status') is-invalid @enderror" id="status">
                            <option  value="">--- Pilih ---</option>
                            <option value="Pemasukan"   {{old('status',$dataprimer->status) == "Pemasukan" ? 'selected':''}}>Pemasukan</option>
                            <option value="Pengeluaran" {{old('status',$dataprimer->status) == "Pengeluaran" ? 'selected':''}}>Pengeluaran</option>
                        </select>
                        
                    </div>

                    {{-- @error('edulevel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror --}}

                    <div class="form-group"  style="width:500px; display:none"   >
                        <label>Sumber</label>
                        <select name="asal_dana" class="form-control @error('asal_dana') is-invalid @enderror" id="asal_dana">
                        <option value="Majelis" {{old('asal_dana',$dataprimer->asal_dana) == "Majelis" ? 'selected':''}}>Majelis</option>
                        </select>
                    </div>


                    <div class="form-group" style="width:500px;" >
                        <label>Tahun</label>
                        <select name="tahun" class="form-control @error('tahun') is-invalid @enderror" id="tahun" disabled>
                            <option value="">Pilih Tahun</option>
                            @php
                                $currentYear = date('Y');
                                $selectedYear = old('tahun') ? old('tahun') : $currentYear;
                            @endphp
                            @for ($year = $currentYear; $year >= 2019; $year--)
                                <option value="{{ $year }}" {{ old('tahun',$dataprimer->tahun) == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endfor
                        </select>
                        @if ($errors->has('tahun'))
                            <span id="tahun-error" class="error invalid-feedback">{{ $errors->first('tahun') }}</span>
                        @endif
                    </div>

                    <div class="form-group" style="width:500px;">
                        <label for="tanggal_entry" class="col-sm-10 col-form-label">Tanggal Entry</label>
                        <div class="input-group date col-sm-10" data-target-input="nearest">
                            <input type="text" class="form-control" id="tanggal_entry" name="tanggal_entry">
                                <div  class="input-group-text" style="width:50px">
                                    <span id="icon-kalender"  class="fa fa-calendar"></span>
                                </div>    
                        </div>
                        
                    </div>

                    <div class="form-group" style="width:500px;">
                        <label for="tanggal_transaksi" class="col-sm-10 col-form-label">Tanggal Transaksi</label>
                        <div class="input-group date col-sm-10" data-target-input="nearest">
                            <input type="text" class="form-control" id="tanggal_transaksi" name="tanggal_transaksi" value="{{ $tanggal_transaksi }}">
                            <div  class="input-group-text" style="width:50px">
                                <span id="icon-kalender"  class="fa fa-calendar"></span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group"  style="width:500px;">
                        <label for="person_entry">Dibukukan Oleh</label>
                        <input type="text" name="person_entry" class="form-control @error('person_entry') is-invalid @enderror" id="person_entry" value="{{ isset($dataidTersier->person_entry) ? $dataidTersier->person_entry : old('person_entry')  }}" placeholder="Dibukukan Oleh:.....">
                        @if($errors->has('person_entry'))
                            <span id="person_entry-error" class="error invalid-feedback">{{ $errors->first('person_entry') }}</span>
                        @endif
                    </div>

            
                    <div class="form-group" style="width:500px;">
                        <label for="darikepada">Dari/Kepada</label>
                        <input type="text" name="darikepada" class="form-control @error('darikepada') is-invalid @enderror" id="darikepada" 
                               value="{{ old('darikepada', ($dataidTersier->penerima === 'GKJ Wirobrajan') ? $dataidTersier->penyerah :
                                                           (($dataidTersier->penyerah === 'GKJ Wirobrajan') ? $dataidTersier->penerima :
                                                           $dataidTersier->penerima)) }}" 
                               placeholder="Dari/ Kepada">
                        @if($errors->has('darikepada'))
                            <span id="darikepada-error" class="error invalid-feedback">{{ $errors->first('darikepada') }}</span>
                        @endif
                    </div>

                    <div class="form-group"  style="width:500px;">
                        <label for="keterangan">Uraian</label>
                        <input type="text" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" value="{{ isset($dataidTersier->keterangan) ? $dataidTersier->keterangan : old('keterangan')  }}" placeholder="Keterangan">
                        @if($errors->has('keterangan'))
                            <span id="keterangan-error" class="error invalid-feedback">{{ $errors->first('keterangan') }}</span>
                        @endif
                    </div>

                    {{-- JUMLAH ANGGARAN --}}
                    <label for="jumlah">Jumlah</label>
                    <div class="input-group" style="width:500px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp</span>
                        </div>
                        <input type="text" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror jumlah"  value="{{ isset($dataidTersier->jumlah) ? number_format($dataidTersier->jumlah, 0, ',', '.') : old('jumlah') }}" id="jumlah" placeholder="Masukkan Jumlah ">
                        @if($errors->has('jumlah'))
                            <span id="jumlah-error" class="error invalid-feedback">{{ $errors->first('jumlah') }}</span>
                        @endif
                        <div class="input-group-append">
                            <span class="input-group-text">,00</span>
                        </div>
                    </div>

                    

                    <div class="form-group"  style="width:500px;"   >
                        <label>Kode Anggaran</label>
                        <select name="id_MA" class="form-control @error('id_MA') is-invalid @enderror" id="kode_anggaran" disabled>
                            <option value="">--- Pilih ---</option>

                            @foreach ($kode as $item)
                                <option readonly value="{{ $item->id }}"{{ old('id_MA',$dataprimer->id_MA) == $dataprimer->id_MA ? 'selected' : null }}>{{ $item->kode_anggaran }}</option>
           
                            @endforeach         
                            @if($errors->has('id_MA'))
                                <span id="id-MA-error" class="error invalid-feedback">{{ $errors->first('id_MA') }}</span>
                            @endif
                        </select>
                    </div>

                    <div class="form-group"  style="width:500px;"   >
                        <label>Alokasi Mata Anggaran</label>
                        <select name="id_MA" class="form-control @error('id_MA') is-invalid @enderror" id="kode_anggaran" disabled>
                            <option value="">--- Pilih ---</option>

                            @foreach ($kode as $item)
                            <option readonly value="{{ $item->id }}"{{ old('id_MA',$dataprimer->id_MA) == $dataprimer->id_MA ? 'selected' : null }}>{{ $item->nama_anggaran }}</option>
           
                            @endforeach         
                            @if($errors->has('id_MA'))
                                <span id="id-MA-error" class="error invalid-feedback">{{ $errors->first('id_MA') }}</span>
                            @endif
                        </select>
                    </div>


                    <label for="uang_masuk">Uang Masuk</label>
                    <div class="input-group" style="width:500px;" >
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp</span>
                        </div>
                        <input type="text" id="uang_masuk" name="uang_masuk" class="form-control @error('uang_masuk') is-invalid @enderror uang_masuk"  value="{{ old('uang_masuk') }}" readonly placeholder="Uang Masuk ">
                        @if($errors->has('uang_masuk'))
                            <span id="uang_masuk-error" class="error invalid-feedback">{{ $errors->first('uang_masuk') }}</span>
                        @endif
                        <div class="input-group-append">
                            <span class="input-group-text">,00</span>
                        </div>
                    </div>


                    <label for="uang_keluar">Uang Keluar</label>
                    <div class="input-group" style="width:500px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp</span>
                        </div>
                        <input type="text" id="uang_keluar" name="uang_keluar" class="form-control @error('uang_keluar') is-invalid @enderror uang_keluar"  value="{{ old('uang_keluar') }}" readonly placeholder="Uang Keluar ">
                        @if($errors->has('uang_keluar'))
                            <span id="uang_keluar-error" class="error invalid-feedback">{{ $errors->first('uang_keluar') }}</span>
                        @endif
                        <div class="input-group-append">
                            <span class="input-group-text">,00</span>
                        </div>
                    </div>

                    <div class="form-group"  style="width:500px;">
                        <label for="penyerah">Dari</label>
                        <input type="text" name="penyerah" class="form-control @error('penyerah') is-invalid @enderror" id="penyerah" value="{{isset($dataidTersier->penyerah) ? $dataidTersier->penyerah : old('penyerah')  }}" readonly placeholder="Yang Menyerahkan Dana">
                        @if($errors->has('penyerah'))
                            <span id="penyerah-error" class="error invalid-feedback">{{ $errors->first('penyerah') }}</span>
                        @endif
                    </div>

                    <div class="form-group"  style="width:500px;">
                        <label for="penerima">Kepada</label>
                        <input type="text" name="penerima" class="form-control @error('penerima') is-invalid @enderror" id="penerima"value="{{ isset($dataidTersier->penerima) ? $dataidTersier->penerima : old('penerima')  }}" readonly placeholder="Yang Menerima Dana">
                        @if($errors->has('penerima'))
                            <span id="penerima-error" class="error invalid-feedback">{{ $errors->first('penerima') }}</span>
                        @endif
                    </div>
                    {{-- <div class="mb-3 w-45">
                        <label for="formFileMultiple" class="form-label">Upload Bukti</label>
                        <input class="form-control" type="file" id="formFileMultiple" name="dokumen[]" multiple>
                    </div>
                    
                    <div>
                        @if(isset($dokumen) && count($dokumen) > 0)
                            <ul>
                                @foreach($dokumen as $file)
                                    <li>{{ $file }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p>Tidak ada file yang diunggah.</p>
                        @endif
                    </div> --}}
                  

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('/keuangan') }}" class="btn btn-danger">Batalkan</a>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection





