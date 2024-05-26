<style>
    /* table.dataTable th {
  font-size: 18px;
  text-align: center;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
}
table.dataTable td {
  font-size: 18px;
  text-align: justify;
  white-space: pre-wrap;
  word-wrap: normal;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
}
.table.dataTable :nth-child(2){
    text-align: center;
}
table .dataTable th td{
    width: auto;
} */
.table.dataTable thead th, .table.dataTable tbody td {
    border-right: 1px solid  rgb(159, 199, 197) !important;
}

</style>
<div class="card col-12">
    <div class="card-header">
        <h3 class="card-title">Laporan Transaksi Harian</h3>
    </div>

    <div class = "box d-flex">
        <div class="col-md-1 button">
            <label>Tahun</label>
            <select id="filtering-tahun" class="form-control col-md-12">
        
                <?php
                $earliest_year = 2019;
                $current_year = date('Y');
                foreach (range($current_year, $earliest_year) as $x) {
                    $selected = ($x == $current_year) ? 'selected' : ''; // Tandai tahun saat ini sebagai terpilih
                    print '<option value="'.$x.'" '.$selected.'>'.$x.'</option>';
                }
                ?>
            </select>
        </div>&nbsp;&nbsp;
        

        <div class = "col-md-3 button">
            <label>Kode Anggaran</label>
            <div class="input-group date col-sm-10 col-md-12">
                <select id="kode" class="form-control">
                    <option value="">Semua</option>
                        
                </select>
            </div>
        </div>&nbsp;&nbsp;

        
        <div class = "col-md-3 button" >
            <label>Tanggal Awal</label>
            <div class="input-group date col-sm-13" id="tanggal_awal">
                <input type ="date" class="form-control col-md-12 " id="tanggal-awal" data-target="#tanggal_awal"  />
            </div>
        </div>&nbsp;&nbsp;

        <div class = "col-md-3 button">
            <label>Tanggal Akhir</label>
            <div class="input-group date col-sm-13" id="tanggal_akhir">
                <input type ="date" class="form-control col-md-12" id="tanggal-akhir" data-target="#tanggal_akhir"  />
            </div>
        </div>&nbsp;&nbsp;

        <div class = "col-md-2 button">
            <label>Pencatat</label>
            <div class="input-group date col-sm-12">
                <select id="person-entry" class="form-control">
                    <option value="">Semua</option>
                    @foreach ($data as $item)
                    <option value="{{ $item->person_entry }}" data-id-tersier="{{ $item->person_entry }}" {{ old('id') == $item->person_entry ? 'selected' : null }} >{{ $item->person_entry }}</option>

                    @endforeach         
                    @if($errors->has('id_MA'))
                        <span id="id-MA-error" class="error invalid-feedback">{{ $errors->first('id_MA') }}</span>
                    @endif
                </select>
            </div>
        </div>
    </div>

    <div class = "box d-flex">
        <div class = "col-md-3 button">
            <label>Total Uang Keluar</label>
            <div class="input-group" style="margin-right:50px;" >
                <div class="input-group-prepend">
                    <span class="input-group-text">Rp</span>
                </div>
                <input type="text" id="totalkeluar" name="uang_masuk" class="form-control @error('uang_masuk') is-invalid @enderror uang_masuk"  value="{{ old('uang_masuk') }}" readonly placeholder="Uang Masuk ">
                @if($errors->has('uang_masuk'))
                    <span id="uang_masuk-error" class="error invalid-feedback">{{ $errors->first('uang_masuk') }}</span>
                @endif
                <div class="input-group-append">
                    <span class="input-group-text">,00</span>
                </div>
            </div>
        </div>&nbsp;&nbsp;

        <div class = "col-md-3 button">
            <label>Total Uang Masuk</label>
            <div class="input-group" style="margin-right:50px;" >
                <div class="input-group-prepend">
                    <span class="input-group-text">Rp</span>
                </div>
                <input type="text" id="totalmasuk" name="uang_masuk" class="form-control @error('uang_masuk') is-invalid @enderror uang_masuk"  value="{{ old('uang_masuk') }}" readonly placeholder="Uang Masuk ">
                @if($errors->has('uang_masuk'))
                    <span id="uang_masuk-error" class="error invalid-feedback">{{ $errors->first('uang_masuk') }}</span>
                @endif
                <div class="input-group-append">
                    <span class="input-group-text">,00</span>
                </div>
            </div>

        </div>&nbsp;&nbsp;

    </div>

    
    <div class="card-body">
        <div class="table-responsive-md">
             
            <table class="table transaksi table-hover" id="transaksi" style="border:2px solid rgb(159, 199, 197); overflow-x:auto;">
                <thead>
                        <th style="position: sticky; right: 0;">Tombol</th>
                        <th>No</th>
                        <th>Tanggal Entry</th>
                        <th>Tanggal Transaksi</th>
                        <th>Kode Anggaran</th>
                        <th>Keterangan Alokasi MA</th>
                        <th>Uraian</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Sumber Dari</th>
                        <th>Kepada</th>
                        <th>Entry</th>
                        {{-- <th>Dokumen</th> --}}
                        {{-- <th style="position: sticky; right: 0;"></th> --}}
                </thead>
            </table>


        </div>
       
    </div>
</div>