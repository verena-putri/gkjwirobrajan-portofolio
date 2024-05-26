@extends('layouts.user_type.auth')
@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="page-header">{{$title}}</h1>
            </div>
            <!-- /.col-lg-12 -->

            
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('update.kode') }}">
                    <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />
                    <input type="hidden" name="id_kode_anggaran" value="{{ $data->id }}" />
                    <div class="form-group"  style="width:500px;">
                        <label for="kode_anggaran">Kode Anggaran</label>
                        <input type="text" name="kode_anggaran" class="form-control  @error('kode_anggaran') is-invalid @enderror" id="kode_anggaran" value="{{ isset($data->kode_anggaran) ? $data->kode_anggaran : old('kode_anggaran') }}" placeholder="Edit Kode Anggaran">
                        @if($errors->has('kode_anggaran'))
                            <span id="kode-anggaran-error" class="error invalid-feedback">{{ $errors->first('kode_anggaran') }}</span>
                        @endif
                    </div>
                    <div class="form-group"  style="width:500px;">
                        <label for="nama_anggaran">Nama Anggaran</label>
                        <input type="text" name="nama_anggaran" class="form-control  @error('nama_anggaran') is-invalid @enderror" id="nama_anggaran" value="{{ isset($data->nama_anggaran) ? $data->nama_anggaran : old('nama_anggaran') }}" placeholder="Edit Nama Anggaran">
                        @if($errors->has('nama_anggaran'))
                            <span id="nama-anggaran-error" class="error invalid-feedback">{{ $errors->first('nama_anggaran') }}</span>
                        @endif
                    </div>
                    <div class="form-group"  style="width:500px;"   >
                        <label>Komisi</label>
                        <select name="id_komisi" class="form-control @error('id_komisi') is-invalid @enderror" id="nama_komisi">
                            <option value="">--- Pilih ---</option>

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

                    <div class="form-group"  style="width:500px;"   >
                        <label>Golongan</label>
                        <select name="id_golongan" class="form-control @error('id_golongan') is-invalid @enderror" id="nama_golongan">
                            <option value="">--- Pilih ---</option>

                            @foreach ($golongan as $item)
                                <option value="{{ $item->id }}"{{ old('id_golongan',$data->id_golongan) == $item->id ? 'selected' : null }} >{{ $item->nama_golongan }} - {{$item->status_golongan}}</option>
           
                            @endforeach         
                            @if($errors->has('id_golongan'))
                                <span id="id-golongan-error" class="error invalid-feedback">{{ $errors->first('id_golongan') }}</span>
                            @endif
                        </select>
                        {{-- @error('edulevel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror --}}
                    </div>

                    <div class="form-group"  style="width:500px;">
                        <label for="tahun_kode">Tahun Kode</label>
                        <select name="tahun_kode" class="form-control @error('tahun_kode') is-invalid @enderror" id="tahun_kode">
                            <option value="">Pilih Tahun</option>
                            @php
                                $currentYear = date('Y');
                                $selectedYear = old('tahun_kode') ? old('tahun_kode') : $currentYear;
                            @endphp
                            @for ($year = $currentYear; $year >= 2019; $year--)
                                <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endfor
                        </select>
                        @if ($errors->has('tahun_kode'))
                            <span id="tahun-error" class="error invalid-feedback">{{ $errors->first('tahun_kode') }}</span>
                        @endif
                    </div>

                    <br>
                    <br>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('/kode_anggaran') }}" class="btn btn-danger">Batalkan</a>
                </form>
            </div>
        </div>
    </div>
</div>

    
@endsection
