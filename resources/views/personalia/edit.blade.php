@extends('layouts.user_type.auth')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
              
                <form method="POST" action="{{ route('update.personalia') }}">
                    <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />
                    <input type="hidden" name="id_personalia" value="{{ $data->id }}" />
                    <div class="form-group"  style="width:500px;">
                        <label for="nama_personalia">Nama Personalia</label>
                        <input type="text" name="nama_personalia" class="form-control  @error('nama_personalia') is-invalid @enderror" id="nama_personalia" value="{{ isset($data->nama_personalia) ? $data->nama_personalia : old('nama_personalia') }}" placeholder="Edit Nama Personalia">
                        @if($errors->has('nama_personalia'))
                            <span id="nama-anggota-error" class="error invalid-feedback">{{ $errors->first('nama_personalia') }}</span>
                        @endif
                    </div>
                    <div class="form-group"  style="width:500px;"   >
                        <label>Jabatan</label>
                        <input type="text" name="jabatan" class="form-control  @error('jabatan') is-invalid @enderror" id="jabatan" value="{{ isset($data->jabatan) ? $data->jabatan : old('jabatan') }}" placeholder="Edit Jabatan">
                        @if($errors->has('jabatan'))
                            <span id="jabatan-error" class="error invalid-feedback">{{ $errors->first('jabatan') }}</span>
                        @endif
                        {{-- @error('edulevel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror --}}
                    </div>
                    <div class="form-group"  style="width:500px;"   >
                        <label>Komisi</label>
                        <select name="id_komisi" class="form-control @error('id_komisi') is-invalid @enderror" id="nama_komisi">
                            <option >--- Pilih ---</option>

                            @foreach ($komisi as $item)
                                <option value="{{ $item->id }}"{{ old('id_komisi',$data->id_komisi) == $item->id ? 'selected' : null }} >{{ $item->nama_komisi }}</option>
           
                            @endforeach         
                            @if($errors->has('id_komisi'))
                                <span id="id-komisi-error" class="error invalid-feedback">{{ $errors->first('id_komisi') }}</span>
                            @endif
                        </select>
                        {{-- @error('edulevel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror --}}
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
