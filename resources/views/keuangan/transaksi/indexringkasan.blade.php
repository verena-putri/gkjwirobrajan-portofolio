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
            <select id="kode-anggaran" class="form-control filter">

            </select>
        </div>
    </div>
    
    <div class="card-body">
        <table class="table table-bordered order-column pemasukan">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Komisi</th>
                    <th>Kode Anggaran</th>
                    <th>Nama Pemasukan</th>
                    <th>Jumlah</th>
                    <th>Waktu</th>
                    <th>RABG</th>
                    <th>RABG Perubahan</th>
                    <th>Persentase</th>
                    <th>Tahun</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>

</div>
