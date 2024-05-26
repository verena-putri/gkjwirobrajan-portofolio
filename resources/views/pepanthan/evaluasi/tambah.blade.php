@extends('layouts.user_type.auth')


@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                
                <form method="POST" action="{{ route('pepanthan.evaluasi.simpan') }}">
                    <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />
                    {{-- @if($errors->any())
                    {{ implode('', $errors->all('<div>:message</div>')) }}
                    @endif --}}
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
                    <div class="form-group col-md-6">
                        <label for="hasil_evaluasi">Hasil Evaluasi</label>
                        <textarea type="text" name="hasil_evaluasi" class="form-control @error('hasil_evaluasi') is-invalid @enderror" id="hasil_evaluasi" value="{{ old('hasil_evaluasi') }}" placeholder="Masukkan Evaluasi Kegiatan"></textarea>
                        @if($errors->has('hasil_evaluasi'))
                            <span id="hasil-evaluasi-error" class="error invalid-feedback">{{ $errors->first('hasil_evaluasi') }}</span>
                        @endif
                    </div>

                    <div class="form-group col-md-6">
                        <label for="">Tahun Evaluasi</label>
                        <select class="form-control" id="tahun_evaluasi" name="tahun_evaluasi">
                            <option value="">Pilih tahun</option>
                            <?php
                            $tahun_evaluasi = date("Y");
                            
                            for ($tahun = $tahun_evaluasi; $tahun >= 2019; $tahun--) {
                            echo "<option value='$tahun'>$tahun</option>";
                            }
                            ?>
                         </select>
                    </div>
                    <br>
                    <br>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('/pepanthan') }}" class="btn btn-danger">Batalkan</a>
                </form>
            </div>
        </div>
    </div>
</div>

    
@endsection
