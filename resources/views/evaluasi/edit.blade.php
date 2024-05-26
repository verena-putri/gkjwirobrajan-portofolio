@extends('layouts.user_type.auth')


@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
              
                <form method="POST" action="{{ route('update.evaluasi') }}">
                    <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />
                    <input type="hidden" name="id_evaluasi" value="{{ $data->id }}" />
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
                    <div class="form-group" style="width:500px;">
                        <label for="hasil_evaluasi">Hasil Evaluasi</label>
                        <textarea style="height:200px" name="hasil_evaluasi" class="form-control @error('hasil_evaluasi') is-invalid @enderror" id="hasil_evaluasi" placeholder="Edit Hasil Evaluasi">{{ isset($data->hasil_evaluasi) ? $data->hasil_evaluasi : old('hasil_evaluasi') }}</textarea>
                        @if($errors->has('hasil_evaluasi'))
                            <span id="hasil-evaluasi-error" class="error invalid-feedback">{{ $errors->first('hasil_evaluasi') }}</span>
                        @endif
                    </div>
                    
                    <div class="form-group"  style="width:500px;"   >
                        <label>Tahun Evaluasi</label>
                        <select name="tahun" class="form-control @error('tahun') is-invalid @enderror" id="tahun">
                            <option value="">Pilih Tahun</option>
                            @php
                                $currentYear = date('Y');
                                $selectedYear = old('tahun') ? old('tahun') : $currentYear;
                            @endphp
                            @for ($year = $currentYear; $year >= 2019; $year--)
                                <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endfor
                        </select>                        
                        @if($errors->has('tahun'))
                            <span id="tahun-evaluasi-error" class="error invalid-feedback">{{ $errors->first('tahun') }}</span>
                        @endif
                        {{-- @error('edulevel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror --}}
                    </div>
   

                    <br>
                    <br>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('/evaluasi') }}" class="btn btn-danger">Batalkan</a>
                </form>
            </div>
        </div>
    </div>
</div>

    
@endsection
