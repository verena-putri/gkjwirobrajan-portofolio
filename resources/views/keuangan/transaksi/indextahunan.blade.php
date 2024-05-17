<div class="card col-12">
    <div class="card-header">
        <h3 class="card-title">Laporan Tahunan</h3>
    </div>

    <div class = "box d-flex col-9">
        <div class="col-md-4">
            <label>Tahun</label>
            <select id="year" class="form-control filter">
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
            <select id="anggaranKode" class="form-control filter">
             
            </select>
        </div>


    </div>


  
    <div class="card-body">
        <table class="table table-bordered order-column" id="tahunan">
            <thead>
                <tr>
                    
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Januari</th>
                    <th>Februari</th>
                    <th>Maret</th>
                    <th>April</th>
                    <th>Mei</th>
                    <th>Juni</th>
                    <th>Juli</th>
                    <th>Agustus</th>
                    <th>September</th>
                    <th>Oktober</th>
                    <th>November</th>
                    <th>Desember</th>
                    <th>RABG</th>
                    <th>RABG Perubahan</th>
                    <th>Komulatif</th>
                    <th>Realisasi%</th>
                </tr>
            </thead>
            
        </table>
    </div>

</div>
