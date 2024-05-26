@extends('layouts.user_type.auth')


@section('content')
    

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('simpan.bidang') }}">
                    <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />
                    <div class="form-group"  style="width:500px;">
                        <label for="nama_bidang">Nama Bidang</label>
                        <input type="text" name="nama_bidang" class="form-control @error('nama_bidang') is-invalid @enderror" id="nama_bidang" value="{{ old('nama_bidang') }}" placeholder="Masukkan Nama Bidang">
                        @if($errors->has('nama_bidang'))
                            <span id="nama-bidang-error" class="error invalid-feedback">{{ $errors->first('nama_bidang') }}</span>
                        @endif
                    </div>

                    <div class="form-group"  style="width:500px;">
                        <label for="detail_tugas">Detail Tugas</label>
                        <textarea <input style="height:200px" name="detail_tugas" class="form-control @error('detail_tugas') is-invalid @enderror" id="detail_tugas" value="{{ old('detail_tugas') }}" placeholder="Masukkan Detail Tugas"></textarea>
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