

<style>
    table {
        border-collapse: collapse;
        border-spacing: 0;
        width: 9000px;
        
     
    }

    th, td{
        text-align: left;
        padding: 8px;
        border:1px solid rgb(159, 199, 197);
    }

    table thead th{
        width: 5px;
    }


    #kode-header, #kode-sticky {
        position: sticky;
        left: 0;
        background-color:  #ffffff;
        z-index: 1;

    }
    #jenis-header, #jenis-sticky {
        position: sticky;
        left: 53px;
        background-color:  #ffffff;
        z-index: 2;

    }
    .table.dataTable thead th, .table.dataTable tbody td {
    border-right: 1px solid  rgb(159, 199, 197) !important;
    }




</style>
<div class="card col-12">
    <div class="card-header">
        <h3 class="card-title">Laporan Mingguan</h3>
    </div>

    <div class = "box d-flex col-9">
        <div class="col-md-4">
            <label>Tahun</label>
            <select id="tahun_mingguan" class="form-control">
                <?php
                $earliest_year = 2019;
                foreach (range(date('Y'), $earliest_year) as $x) {
                    print '<option value="'.$x.'">'.$x.'</option>';
                }
                ?>
            </select>
        </div>
    </div>

    <div class="card-body">
        <div style="border:2px solid rgb(159, 199, 197);  overflow-x:auto;">
            <table id="mingguan">
                <thead>
                    <tr>
                      
                    </tr>
                </thead>
                <tbody>
                    <tr>
    
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                
                    </tr>
                </tfoot>
            </table>

        </div>
     
    </div>


</div>
