@extends('layouts.user_type.auth')
@section('js_script')

<script src="{{ asset('assets/js/pepanthan/helpers.js')}}"></script>
@endsection



@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('pepanthan.personalia.simpan') }}">
                    <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />
                    @if($errors->any())
                    {{ implode('', $errors->all('<div>:message</div>')) }}
                    @endif
                    <div class="form-group col-md-6">
                        <label for="nama_personalia">Nama Personalia</label>
                        <input type="text" name="nama_personalia" class="form-control @error('nama_personalia') is-invalid @enderror" id="nama_personalia" value="{{ old('nama_personalia') }}" placeholder="Masukkan Nama Personalia">
                        @if($errors->has('nama_personalia'))
                            <span id="nama-anggota-error" class="error invalid-feedback">{{ $errors->first('nama_personalia') }}</span>
                        @endif
                    </div>
                    <div class="form-group col-md-6" >
                        <label>Jabatan</label>
                        <input type="text" name="jabatan" class="form-control @error('jabatan') is-invalid @enderror" id="jabatan" value="{{ old('jabatan') }}" placeholder="Masukkan Jabatan">
                        @if($errors->has('jabatan'))
                            <span id="jenis-keanggotaan-error" class="error invalid-feedback">{{ $errors->first('jabatan') }}</span>
                        @endif
                    </div>
                    <div class="form-group col-md-6" >
                        <label>Pepanthan</label>
                        <select name="id_pepanthan" class="form-control @error('id_pepanthan') is-invalid @enderror" id="nama_pepanthan">
                            <option value="">--- Pilih ---</option>

                            @foreach ($pepanthan as $item)
                                <option value="{{ $item->id }}"{{ old('id_pepanthan') == $item->id ? 'selected' : null }} >{{ $item->nama_pepanthan }}</option>
           
                            @endforeach         
                            @if($errors->has('id_pepanthan'))
                                <span id="id-pepanthan-error" class="error invalid-feedback">{{ $errors->first('id_pepanthan') }}</span>
                            @endif
                        </select>
                        {{-- @error('edulevel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror --}}
                    </div>
                    <div class="row row-cols-1 row-cols-md-4">
                        <div class="form-group">
                            <label for="">Tahun Awal Jabatan</label>
                            <select class="form-control" id="tahun_mulai" name="tahun_mulai_jabatan">
                                <option value="">Pilih tahun awal jabatan</option>
                                <?php
                                // Mendapatkan tahun sekarang
                                $tahun_sekarang = date("Y");
                                
                                // Loop untuk tahun mulai dari 2014 hingga tahun sekarang
                                for ($tahun = $tahun_sekarang; $tahun >= 2014; $tahun--) {
                                echo "<option value='$tahun'>$tahun</option>";
                                }
                                ?>
                             </select>
                        </div>

                        <div class="form-group">
                            <label for="">Tahun Akhir Jabatan</label>
                            <select class="form-control" id="tahun_akhir" name="tahun_akhir_jabatan">
                                <option value="">Pilih tahun akhir jabatan</option>
                                <?php
                    
                                for ($tahun = $tahun_sekarang; $tahun >= 2014; $tahun--) {
                                  echo "<option value='$tahun'>$tahun</option>";
                                }
                                ?>
                              </select>
                            <div class="form-check">
                              <input name = "disableYear" value ="Sampai Sekarang" class="form-check-input" type="checkbox" id="disableYear">
                              <label class="form-check-label" for="disableYear">
                                  Sampai Sekarang
                              </label>
                            </div>
                        </div>
                    
                    </div>
                    {{-- <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var disableYearCheckbox = document.getElementById('disableYear');
                            var tahunMulaiJabatanSelect = document.getElementById('tahun_akhir');
                        
                            disableYearCheckbox.addEventListener('change', function() {
                                tahunMulaiJabatanSelect.disabled = this.checked;
                            });
                        
                            tahunMulaiJabatanSelect.addEventListener('change', function() {
                                disableYearCheckbox.disabled = this.value !== '';
                            });
                        
                            // Inisialisasi status saat halaman dimuat
                            tahunMulaiJabatanSelect.disabled = disableYearCheckbox.checked;
                            disableYearCheckbox.disabled = tahunMulaiJabatanSelect.value !== '';
                        });
                    </script> --}}
                        
       
                   
                   
                    <br>
                    <br>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('/personalia') }}" class="btn btn-danger">Batalkan</a>
                </form>
            </div>
        </div>
    </div>
</div>

    
@endsection
