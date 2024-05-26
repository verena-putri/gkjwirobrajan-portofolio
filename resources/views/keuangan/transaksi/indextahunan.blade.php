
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
                $current_year = date('Y');
                foreach (range($current_year, $earliest_year) as $x) {
                    $selected = ($x == $current_year) ? 'selected' : ''; // Tandai tahun saat ini sebagai terpilih
                    print '<option value="'.$x.'" '.$selected.'>'.$x.'</option>';
                }
                ?>
            </select>
        </div>
     &nbsp;
     &nbsp;
        

        <div class="col-md-4">
            <label>Kode Anggaran</label>
            <select id="anggaranKode" class="form-control filter">
                <option value="">Semua</option>
            </select>
        </div>


    </div>


  
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="tahunan" style="border:2px solid rgb(159, 199, 197);  overflow-x:auto;">
                <thead>
                    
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
                    
                </thead>
                
            </table>
        

        </div>
     
    </div>

</div>
