@extends('layouts.user_type.auth')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                {{-- @if($errors->any())
                {{ implode('', $errors->all('<div>:message</div>')) }}
                @endif --}}
                <form method="POST" action ="{{route('pepanthan.simpan')}}">
                    <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />
                    <div class="form-group"  style="width:500px;">
                        <label for="nama_pepanthan">Nama Pepanthan</label>
                        <input type="text" name="nama_pepanthan" class="form-control @error('nama_pepanthan') is-invalid @enderror" id="nama_pepanthan" value="{{ old('nama_pepanthan') }}" placeholder="Masukkan Nama PEPANTHAN">
                        @if($errors->has('nama_pepanthan'))
                            <span id="nama-pepanthan-error" class="error invalid-feedback">{{ $errors->first('nama_pepanthan') }}</span>
                        @endif
                    </div>
                    <div class="form-group" style="width: 500px;">
                        <label>Wilayah</label><br>
                        <div class="row">
                            @php $count = 0; @endphp
                            @foreach ($komisi as $item)
                                @if ($count % 6 == 0 && $count != 0)
                                    </div><div class="row">
                                @endif
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="id_komisi[]" value="{{ $item->id }}" id="komisi{{ $item->id }}" {{ in_array($item->id, (array)old('id_komisi')) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="komisi{{ $item->id }}">
                                            {{ $item->nama_komisi }}
                                        </label>
                                    </div>
                                </div>
                                @php $count++; @endphp
                            @endforeach
                        </div>
                        @error('id_komisi')
                            <span class="error invalid-feedback">{{ $message }}</span>
                        @enderror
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
                        <textarea <input style="height:200px" name="visi_misi" class="form-control @error('visi_misi') is-invalid @enderror" id="visi_misi" value="{{ old('visi_misi') }}" placeholder="Masukkan Visi Misi"></textarea>
                        @if($errors->has('visi_misi'))
                            <span id="visi-misi-error" class="error invalid-feedback">{{ $errors->first('visi_misi') }}</span>
                        @endif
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