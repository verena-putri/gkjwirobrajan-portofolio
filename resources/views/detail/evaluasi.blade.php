<div class="card col-12">
    <div class="card-header">
        <h3 class="card-title">Evaluasi</h3>
    </div>

    <div class = "box d-flex col-9">
        <div class="col-md-4">
            {{-- <a href="{{ route('tambah.evaluasi')  }}"> --}}
                <button type="button" class="btn btn-outline-primary btn-block col-7" style="width: 200px;">
                    <i class="fa fa-plus">
                        </i> Tambah
                </button>
                <br>
            {{-- </a> --}}
        </div>
    </div>

    <div class = "box d-flex col-9" style="margin-bottom:10px;">
        <div class="col-md-4">
            <label>Tahun</label>
            <select id="tahun_evaluasi" class="form-control tahun_evaluasi">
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

        <table class="table table-bordered order-column detevaluasi" style="width:100%;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Hasil Evaluasi</th>
                    <th>Tahun</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>

</div>
