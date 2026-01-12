@extends('layouts.user_type.pelayanan')

@section('js_script')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="{{ asset('assets/plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('assets/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/plugins/daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<script src="{{asset('js/pemasukan/form.js')}}"></script>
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
                    <input type = 'hidden' name="id_transaksi" value="{{ $data_id_tersier->id }}" />
                    <input type = 'hidden' name="id_pemasukan_sekunder"  value="{{$data_id_tersier->id_pemasukan_sekunder}}" />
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
                        <option value="Swadaya" {{old('asal_dana',$dataprimer->asal_dana) == "Swadaya" ? 'selected':''}}>Swadaya</option>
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



                    
                    <div class="form-group" style="width:600px; display:none">
                        <label for="tanggal_entry" class="col-sm-10 col-form-label">Tanggal Entry</label>
                        <div class="input-group date col-sm-10" id="tanggal_entry" data-target-input="nearest">
                            <input type="text" class="form-control datetimepicker-input @error('tanggal_entry') is-invalid @enderror"  
                                   name="tanggal_entry" 
                                   value="{{ isset($data_id_tersier->tanggal_entry) ? \Carbon\Carbon::parse($data_id_tersier->tanggal_entry)->format('d-m-Y') : old('tanggal_entry') }}" 
                                   data-target="#tanggal_entry"/>
                            @if($errors->has('tanggal_entry'))
                                <span id="tanggal-entry-error" class="error invalid-feedback">{{ $errors->first('tanggal_entry') }}</span>
                            @endif
                            <div class="input-group-append" data-target="#tanggal_entry" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    </div>



                    <div class="form-group" style="width:600px;display:none">
                        <label for="tanggal_transaksi" class="col-sm-10 col-form-label">Tanggal Transaksi</label>
                        <div class="input-group date col-sm-10" id="waktu_masuk" data-target-input="nearest">
                            <input type="text" class="form-control datetimepicker-input @error('tanggal_transaksi') is-invalid @enderror"  
                                   name="tanggal_transaksi" 
                                   value="{{ isset($data_id_tersier->tanggal_transaksi) ? \Carbon\Carbon::parse($data_id_tersier->tanggal_transaksi)->format('d-m-Y') : old('tanggal_transaksi') }}" 
                                   data-target="#tanggal_transaksi"/>
                            @if($errors->has('tanggal_transaksi'))
                                <span id="tanggal-transaksi-error" class="error invalid-feedback">{{ $errors->first('tanggal_transaksi') }}</span>
                            @endif
                            <div class="input-group-append" data-target="#waktu_masuk" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    </div>
                    

                    <div class="form-group"  style="width:500px;display:none">
                        <label for="person_entry">Dibukukan Oleh</label>
                        <input type="text" name="person_entry" class="form-control @error('person_entry') is-invalid @enderror" id="person_entry" value="{{ isset($data_id_tersier->person_entry) ? $data_id_tersier->person_entry : old('person_entry')  }}" placeholder="Dibukukan Oleh:.....">
                        @if($errors->has('person_entry'))
                            <span id="person_entry-error" class="error invalid-feedback">{{ $errors->first('person_entry') }}</span>
                        @endif
                    </div>

            
                    <div class="form-group" style="width:500px;display:none">
                        <label for="darikepada">Dari/Kepada</label>
                        <input type="text" name="darikepada" class="form-control @error('darikepada') is-invalid @enderror" id="darikepada" 
                               value="{{ old('darikepada', ($data_id_tersier->penerima === 'GKJ Wirobrajan') ? $data_id_tersier->penyerah :
                                                           (($data_id_tersier->penyerah === 'GKJ Wirobrajan') ? $data_id_tersier->penerima :
                                                           $data_id_tersier->penerima)) }}" 
                               placeholder="Dari/ Kepada">
                        @if($errors->has('darikepada'))
                            <span id="darikepada-error" class="error invalid-feedback">{{ $errors->first('darikepada') }}</span>
                        @endif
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

                    <div class="form-group"  style="width:500px;">
                        <label for="keterangan">Uraian</label>
                        <input type="text" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" value="{{ isset($data_id_tersier->keterangan) ? $data_id_tersier->keterangan : old('keterangan')  }}" placeholder="Keterangan">
                        @if($errors->has('keterangan'))
                            <span id="keterangan-error" class="error invalid-feedback">{{ $errors->first('keterangan') }}</span>
                        @endif
                    </div>

                    <div class="form-group"  style="width:500px;"   >
                        <label>Waktu</label>
                        <input type="text" name="waktu" class="form-control @error('waktu') is-invalid @enderror" id="waktu" value="{{isset($dataprimer->waktu) ? $dataprimer->waktu : old('waktu') }}" placeholder="Masukkan Waktu Perkiraan Kegiatan">
                        @if($errors->has('waktu'))
                            <span id="waktu-error" class="error invalid-feedback">{{ $errors->first('waktu') }}</span>
                        @endif
                    </div>



                    <label for="rabg">RABG</label>
                    <div class="input-group" style="width:500px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp</span>
                        </div>
                        <input type="text" name="rabg" class="form-control @error('rabg') is-invalid @enderror jumlah"  value="{{ isset($datasekunder->rabg) ? number_format($datasekunder->rabg, 0, ',', '.') : old('rabg') }}" {{ $datasekunder->rabg != 0 ? 'readonly' : '' }} placeholder="Masukkan Jumlah RABG">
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
                        <input type="text" name="rabg_perubahan" class="form-control @error('rabg_perubahan') is-invalid @enderror jumlah"  value="{{ isset($datasekunder->rabg_perubahan) ? number_format($datasekunder->rabg_perubahan,0,',','.') : old('rabg_perubahan') }}" placeholder="Masukkan Jumlah RABG Perubahan">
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
                        <input type="text" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror jumlah"  value="{{ isset($data_id_tersier->jumlah) ? number_format($data_id_tersier->jumlah, 0, ',', '.') : old('jumlah') }}" id="jumlah" placeholder="Masukkan Jumlah ">
                        @if($errors->has('jumlah'))
                            <span id="jumlah-error" class="error invalid-feedback">{{ $errors->first('jumlah') }}</span>
                        @endif
                        <div class="input-group-append">
                            <span class="input-group-text">,00</span>
                        </div>
                    </div>

                    

                   


                    {{-- <label for="uang_masuk">Uang Masuk</label> --}}
                    <div class="input-group" style="width:500px;display:none" >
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


                    {{-- <label for="uang_keluar">Uang Keluar</label> --}}
                    <div class="input-group" style="width:500px;display:none">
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

                    <div class="form-group"  style="width:500px;display:none">
                        <label for="penyerah">Dari</label>
                        <input type="text" name="penyerah" class="form-control @error('penyerah') is-invalid @enderror" id="penyerah" value="{{isset($data_id_tersier->penyerah) ? $data_id_tersier->penyerah : old('penyerah')  }}" readonly placeholder="Yang Menyerahkan Dana">
                        @if($errors->has('penyerah'))
                            <span id="penyerah-error" class="error invalid-feedback">{{ $errors->first('penyerah') }}</span>
                        @endif
                    </div>

                    <div class="form-group"  style="width:500px;display:none">
                        <label for="penerima">Kepada</label>
                        <input type="text" name="penerima" class="form-control @error('penerima') is-invalid @enderror" id="penerima"value="{{ isset($data_id_tersier->penerima) ? $data_id_tersier->penerima : old('penerima')  }}" readonly placeholder="Yang Menerima Dana">
                        @if($errors->has('penerima'))
                            <span id="penerima-error" class="error invalid-feedback">{{ $errors->first('penerima') }}</span>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ url('/keuangan') }}" class="btn btn-danger">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection





