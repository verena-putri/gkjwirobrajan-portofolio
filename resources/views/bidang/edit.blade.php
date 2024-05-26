@extends('layouts.user_type.auth')

@section('content')
    
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('update.bidang') }}">
                    <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />
                    <input type="hidden" name="id_bidang" value="{{ $data->id }}" />
                    <div class="form-group"  style="width:500px;">
                        <label for="nama_bidang">Nama Bidang</label>
                        <input type="text" name="nama_bidang" class="form-control  @error('nama_bidang') is-invalid @enderror" id="nama_bidang" value="{{ isset($data->nama_bidang) ? $data->nama_bidang : old('nama_bidang') }}" placeholder="Edit Nama Bidang">
                        @if($errors->has('nama_bidang'))
                            <span id="nama-bidang-error" class="error invalid-feedback">{{ $errors->first('nama_bidang') }}</span>
                        @endif
                    </div>

                    
                    {{-- <div class="form-group"  style="width:500px;">
                        <label for="detail_tugas">Detail Tugas</label>
                        <textarea <input type="text" style="height:200px" name="detail_tugas" class="form-control  @error('detail_tugas') is-invalid @enderror" id="detail_tugas" value="{{ isset($data->id_bidang) ? $data->detail_tugas : old('detail_tugas') }}" placeholder="Edit Detail Tugas"></textarea>
                        @if($errors->has('detail_tugas'))
                            <span id="detail-tugas-error" class="error invalid-feedback">{{ $errors->first('detail_tugas') }}</span>
                        @endif
                    </div> --}}

                    <div class="form-group" style="width: 500px;">
                        <label for="detail_tugas">Detail Tugas</label>
                        <textarea style="height: 200px" name="detail_tugas" class="form-control @error('detail_tugas') is-invalid @enderror" id="detail_tugas" placeholder="Edit Detail Tugas">{{ isset($data->detail_tugas) ? $data->detail_tugas : old('detail_tugas') }}</textarea>
                        @if($errors->has('detail_tugas'))
                            <span id="detail-tugas-error" class="error invalid-feedback">{{ $errors->first('detail_tugas') }}</span>
                        @endif
                    </div>
                    




                    <br>
                    <br>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('/bidang') }}" class="btn btn-danger">Batalkan</a>
                </form>
            </div>
        </div>
    </div>
</div>

    
@endsection