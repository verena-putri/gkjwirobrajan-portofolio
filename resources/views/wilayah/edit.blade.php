@extends('layouts.user_type.auth')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('simpan.wilayah') }}">
                    <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />
                    <input type="hidden" name="id_komisi" value="{{ $data->id }}" />
                    <div class="form-group"  style="width:500px;">
                        <label for="nama_komisi">Nama Komisi</label>
                        <input type="text" name="nama_komisi" class="form-control  @error('nama_komisi') is-invalid @enderror" id="nama_komisi" value="{{ isset($data->nama_komisi) ? $data->nama_komisi : old('nama_komisi') }}" placeholder="Edit Nama Komisi">
                        @if($errors->has('nama_komisi'))
                            <span id="nama-komisi-error" class="error invalid-feedback">{{ $errors->first('nama_komisi') }}</span>
                        @endif
                    </div>
                    
                    <div class="form-group"  style="width:500px;">
                        <label for="detail_tugas">Detail Tugas</label>
                        <textarea <input type="text" style="height:200px" name="detail_tugas" class="form-control  @error('detail_tugas') is-invalid @enderror" id="detail_tugas" value="{{ isset($data->detail_tugas) ? $data->detail_tugas : old('detail_tugas') }}" placeholder="Edit Detail Tugas">{{ isset($data->detail_tugas) ? $data->detail_tugas : old('detail_tugas')}}</textarea>
                        @if($errors->has('detail_tugas'))
                            <span id="detail-tugas-error" class="error invalid-feedback">{{ $errors->first('detail_tugas') }}</span>
                        @endif
                    </div>

                    <div class="form-group"  style="width:500px;">
                        <label for="visi_misi">Visi Misi</label>
                        <textarea <input type="text" style="height:200px" name="visi_misi" class="form-control  @error('visi_misi') is-invalid @enderror" id="visi_misi" value="{{ isset($data->visi_misi) ? $data->visi_misi : old('visi_misi') }}" placeholder="Edit Visi Misi">{{ isset($data->visi_misi) ? $data->visi_misi : old('visi_misi')}}</textarea>
                        @if($errors->has('visi_misi'))
                            <span id="visi-misi-error" class="error invalid-feedback">{{ $errors->first('visi_misi') }}</span>
                        @endif
                    </div>


                    <br>
                    <br>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('/wilayah') }}" class="btn btn-danger">Batalkan</a>
                </form>
            </div>
        </div>
    </div>
</div>

    
@endsection
