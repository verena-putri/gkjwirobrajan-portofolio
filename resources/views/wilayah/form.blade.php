@extends('layouts.user_type.auth')


    @section('content')
    <div class="row" >
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($errors->any())
                    {{ implode('', $errors->all('<div>:message</div>')) }}
                    @endif
                    <form method="POST" action="{{ route('wilayah.save') }}">
                        <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />

                        <div class="form-group"  style="width:500px;">
                            <label for="nama_komisi">Nama Wilayah</label>
                            <input type="text" name="nama_komisi" class="form-control col-md-5 @error('nama_komisi') is-invalid @enderror" id="nama_komisi" value="{{ old('nama_komisi') }}" placeholder="Masukkan Nama Wilayah">
                            @if($errors->has('nama_komisi'))
                                <span id="nama-komisi-error" class="error invalid-feedback">{{ $errors->first('nama_komisi') }}</span>
                            @endif
                        </div>
                        <div class="form-group"  style="width:500px;">
                            <label for="detail_tugas">Detail Tugas</label>
                            <textarea <input style="height:200px" name="detail_tugas" class="form-control @error('detail_tugas') is-invalid @enderror" id="detail_tugas" value="{{ old('detail_tugas') }}" placeholder="Masukkan Detail Tugas"></textarea>
                            @if($errors->has('detail_tugas'))
                                <span id="detail-tugas-error" class="error invalid-feedback">{{ $errors->first('detail_tugas') }}</span>
                            @endif
                        </div>
    
                        
                        <div class="form-group"  style="width:500px;">
                            <label for="visi_misi">Visi Misi</label>
                            <textarea <input type="text" style="height:200px" name="visi_misi" class="form-control  @error('visi_misi') is-invalid @enderror" id="visi_misi" value="{{old('visi_misi') }}" placeholder="Masukan Visi Misi"></textarea>
                            @if($errors->has('visi_misi'))
                                <span id="visi-misi-error" class="error invalid-feedback">{{ $errors->first('visi_misi') }}</span>
                            @endif
                        </div>
                        <br>
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <a href="{{ url('/wilayah') }}" class="btn btn-danger">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endsection
