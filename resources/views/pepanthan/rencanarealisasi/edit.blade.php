@extends('layouts.user_type.auth')


@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                
                <form method="POST" action="{{ route('rencanarealisasi.pepathanSave') }}">
                    <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />
                    <input type="hidden" name="id_rencana_realisasi" value="{{ $rencanarealisasi->id }}" />

                    {{-- @if($errors->any())
                    {{ implode('', $errors->all('<div>:message</div>')) }}
                    @endif --}}
                    <div class="form-group col-md-6" >
                        <label>Pepanthan</label>
                        <select name="id_pepanthan" class="form-control @error('id_pepanthan') is-invalid @enderror" id="nama_pepanthan">
                            <option value="">--- Pilih ---</option>

                            @foreach ($pepanthan as $item)
                                <option value="{{ $item->id }}" {{ (isset($rencanarealisasi->id_pepanthan) ? ($rencanarealisasi->id_pepanthan == $item->id) : (old('id_pepanthan') == $item->id)) ? 'selected' : '' }}>{{ $item->nama_pepanthan }}</option>
           
                            @endforeach         
                            @if($errors->has('id_pepanthan'))
                                <span id="id-pepanthan-error" class="error invalid-feedback">{{ $errors->first('id_pepanthan') }}</span>
                            @endif
                        </select>
                        {{-- @error('edulevel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror --}}
                    </div>
                    <div class="form-group col-md-6">
                        <label for="nama_kegiatan">Nama Kegiatan</label>
                        <input type="text" name="nama_kegiatan" class="form-control @error('nama_kegiatan') is-invalid @enderror" id="nama_kegiatan" value="{{  isset($rencanarealisasi->nama_kegiatan) ? $rencanarealisasi->nama_kegiatan :old('nama_kegiatan') }}" placeholder="Masukkan Nama Kegiatan">
                        @if($errors->has('nama_kegiatan'))
                            <span id="nama-kegiatan-error" class="error invalid-feedback">{{ $errors->first('nama_kegiatan') }}</span>
                        @endif
                    </div>
                    <div class="form-group col-md-6" >
                        <label>Waktu</label>
                        <input type="text" name="waktu" class="form-control @error('waktu') is-invalid @enderror" id="waktu" value="{{ isset($rencanarealisasi->waktu) ? $rencanarealisasi->waktu :  old('waktu') }}" placeholder="Masukkan Waktu">
                        @if($errors->has('waktu'))
                            <span id="waktu-error" class="error invalid-feedback">{{ $errors->first('waktu') }}</span>
                        @endif
                    </div>
                    <div class="form-group col-md-6" >
                        <label>Keterangan</label>
                        <input type="text" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" value="{{  isset($rencanarealisasi->keterangan) ? $rencanarealisasi->keterangan : old('keterangan') }}" placeholder="Masukkan Keterangan">
                        @if($errors->has('keterangan'))
                            <span id="keterangan-error" class="error invalid-feedback">{{ $errors->first('keterangan') }}</span>
                        @endif
                    </div>
                    <div class="form-group col-md-6">
                        <label for="">Tahun</label>
                        <select class="form-control" id="tahun" name="tahun">
                            <option value="">Pilih tahun</option>
                            <?php
                            $tahun_rera = date("Y");
                            $old_tahun = isset($rencanarealisasi->tahun) ? $rencanarealisasi->tahun : '';

                            
                            for ($tahun = $tahun_rera; $tahun >= 2019; $tahun--) {
                                $selected = ($tahun == $old_tahun) ? 'selected' : '';

                            echo "<option value='$tahun' $selected>$tahun</option>";
                            }
                            ?>
                         </select>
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
