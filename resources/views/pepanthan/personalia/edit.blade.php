@extends('layouts.user_type.auth')
@section('js_script')

<script src="{{ asset('assets/js/pepanthan/helpers.js')}}"></script>
@endsection



@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('personalia.pepathanSave') }}">
                    <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />
                    <input type="hidden" name="id_personalia" value="{{ $personalia->id }}" />

                    {{-- @if($errors->any())
                    {{ implode('', $errors->all('<div>:message</div>')) }}
                    @endif --}}
                    <div class="form-group col-md-6">
                        <label for="nama_personalia">Nama Personalia</label>
                        <input type="text" name="nama_personalia" class="form-control @error('nama_personalia') is-invalid @enderror" id="nama_personalia" value="{{ isset($personalia->nama_personalia) ? $personalia->nama_personalia : old('nama_personalia') }}" placeholder="Masukkan Nama Personalia">
                        @if($errors->has('nama_personalia'))
                            <span id="nama-anggota-error" class="error invalid-feedback">{{ $errors->first('nama_personalia') }}</span>
                        @endif
                    </div>
                    <div class="form-group col-md-6" >
                        <label>Jabatan</label>
                        <input type="text" name="jabatan" class="form-control @error('jabatan') is-invalid @enderror" id="jabatan" value="{{ isset($personalia->jabatan) ? $personalia->jabatan : old('jabatan') }}" placeholder="Masukkan Jabatan">
                        @if($errors->has('jabatan'))
                            <span id="jenis-keanggotaan-error" class="error invalid-feedback">{{ $errors->first('jabatan') }}</span>
                        @endif
                    </div>
                    <div class="form-group col-md-6" >
                        <label>Pepanthan</label>
                        <select name="id_pepanthan" class="form-control @error('id_pepanthan') is-invalid @enderror" id="nama_pepanthan">
                            <option value="">--- Pilih ---</option>
                            @foreach ($pepanthan as $item)
                                <option value="{{ $item->id }}" {{ (isset($personalia->id_pepanthan) ? ($personalia->id_pepanthan == $item->id) : (old('id_pepanthan') == $item->id)) ? 'selected' : '' }}>
                                    {{ $item->nama_pepanthan }}
                                </option>
                            @endforeach
                            @error('id_pepanthan')
                                <span id="id-pepanthan-error" class="error invalid-feedback">{{ $message }}</span>
                            @enderror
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
                                $tahun_sekarang = date("Y");

                                $old_tahun_mulai = isset($personalia->tahun_mulai_jabatan) ? $personalia->tahun_mulai_jabatan : '';

                                for ($tahun = $tahun_sekarang; $tahun >= 2014; $tahun--) {
                                    $selected = ($tahun == $old_tahun_mulai) ? 'selected' : '';
                                    echo "<option value='$tahun' $selected>$tahun</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="">Tahun Akhir Jabatan</label>
                            <select class="form-control" id="tahun_akhir" name="tahun_akhir_jabatan">
                                <option value="">Pilih tahun akhir jabatan</option>
                                <?php
                                $old_tahun_akhir = isset($personalia->tahun_akhir_jabatan) ? $personalia->tahun_akhir_jabatan : '';

                                for ($tahun = $tahun_sekarang; $tahun >= 2014; $tahun--) {
                                    $selected = ($tahun == $old_tahun_akhir) ? 'selected' : '';
                                    echo "<option value='$tahun' $selected>$tahun</option>";
                                }
                                ?>
                            </select>
                            <div class="form-check">
                                <input name="disableYear" value="Sampai Sekarang" class="form-check-input" type="checkbox" id="disableYear" <?php echo ($personalia->tahun_akhir_jabatan == 'Sampai Sekarang') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="disableYear">
                                    Sampai Sekarang
                                </label>
                            </div>
                        </div>
                    </div>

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
