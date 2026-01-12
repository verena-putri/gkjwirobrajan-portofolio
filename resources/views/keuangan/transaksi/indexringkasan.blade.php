<div class="card col-12">
    <div class="card-header">
        <h3 class="card-title">Laporan Ringkas</h3>
    </div>

    <div class = "box d-flex col-9">
        <div class="col-md-4">
            <label>Tahun</label>
            <select id="tahun" class="form-control filter">
                <?php
                $earliest_year = 2019;
                foreach (range(date('Y'), $earliest_year) as $x) {
                    print '<option value="'.$x.'">'.$x.'</option>';
                }
                ?>
            </select>
        </div>
        &nbsp;
        &nbsp;
        <div class="col-md-4">
            <label>Kode Anggaran</label>
            <select id="kodeanggaran" class="form-control filter">
                <option value="">Semua</option>

            </select>
        </div>
    </div>
    
    <div class="card-body">
        <table class="table pemasukan" id="pemasukan" style="border:2px solid rgb(159, 199, 197); overflow-x:auto;">
            <thead>
                <tr>
                    <th>Button Fungsi RABG</th>
                    <th>No</th>
                    <th>Nama Komisi</th>
                    <th>Kode Anggaran</th>
                    <th>Nama Pemasukan</th>
                    <th>Waktu</th>
                    <th>RABG</th>
                    <th>RABG Perubahan</th>
                    <th>Jumlah</th>
                    <th>Persentase</th>
                    <th>Tahun</th>
               
                </tr>
            </thead>
        </table>
    </div>

</div>
