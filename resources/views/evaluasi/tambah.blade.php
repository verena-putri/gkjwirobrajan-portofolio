@extends('layouts.user_type.auth')

@section('css_script_bottom')
<link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
@endsection



@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                {{-- @if($errors->any())
                {{ implode('', $errors->all('<div>:message</div>')) }}
                @endif --}}
                <form method="POST" action="{{ route('simpan.evaluasi') }}">
                    <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />
                    <div class="form-group"  style="width:500px;"   >
                        <label>Komisi</label>
                        <select name="id_komisi" class="form-control @error('id_komisi') is-invalid @enderror" id="nama_komisi">
                            <option value="">--- Pilih ---</option>

                            @foreach ($komisi as $item)
                                <option value="{{ $item->id }}"{{ old('id_komisi') == $item->id ? 'selected' : null }} >{{ $item->nama_komisi }}</option>
           
                            @endforeach         
                            @if($errors->has('id_komisi'))
                                <span id="id-komisi-error" class="error invalid-feedback">{{ $errors->first('id_komisi') }}</span>
                            @endif
                        </select>
                        {{-- @error('hasil_evaluasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror --}}
                    </div>
                    <div class="form-group"  style="width:500px;">
                        <label for="hasil_evaluasi">Hasil Evaluasi</label>
                        <textarea <input type="text" style="height:200px" name="hasil_evaluasi" class="form-control @error('hasil_evaluasi') is-invalid @enderror" id="hasil_evaluasi" value="{{ old('hasil_evaluasi') }}" placeholder="Masukkan Hasil Evaluasi"></textarea>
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
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ url('/evaluasi') }}" class="btn btn-danger">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

    
@endsection
@section('js_script')
<script src="{{ asset('assets/plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('assets/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/plugins/daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<script src="{{ asset('assets/jscript/pemasukan/form.js')}}"></script>

@endsection