@extends('layouts.user_type.auth')
@section('css_script_bottom')
<style>
    .heading1{
        font-family: 'Times New Roman', Times, serif;
        font-weight: 20px;
        text-align: center;
    }
    
</style>
@endsection

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">LAPORAN</h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
    </div>
</div>

<div class="col-15" id="printSurat">
    <div class="card mx-auto" style="width: 100%;">
        <div class="card-body ">
            
      
            <div class="bab1">
                <h1 class="heading1"><strong>BAB. 1</strong></h1>
                <h1 class="heading1"><strong>REALISASI KEGIATAN KOMISI DAN BEBADAN </strong></h1>
            @if(isset($bidang))
                @foreach($bidang as $bidangData)
                <h2><strong>{{ $bidangData->nama_bidang }}</strong></h2>
                    @if(count($bidangData->komisi) > 0)
                        <ul>
                            @foreach($bidangData->komisi as $komisi)
                                <li>{{ $komisi->nama_komisi }}</li>
                                <!-- Di sini, Anda dapat menampilkan data lain yang sesuai dengan tahun -->
                            @endforeach
                        </ul>
                    @endif
                @endforeach
            @endif
         
            </div>
        </div>
    </div>
</div>

@endsection