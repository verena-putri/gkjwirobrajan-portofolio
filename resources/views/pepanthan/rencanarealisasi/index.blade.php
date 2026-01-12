<div class="card col-12">
    <div class="card-header">
        <h3 class="card-title">Informasi Rencana dan Realisasi Pepanthan</h3>
    </div>

    <div class="content-header">
        <div class="container-fluid">
            <div class="row">
            
                <div class="col-sm-6">
                    <a  href={{ route('pepanthan.rencanarealisasi')  }}>
                        <button type="button" class="btn btn-outline-primary btn-block col-3" style="width: 200px;">
                            <i class="fa fa-plus">
                                </i> Tambah
                        </button>
                        <br>
                    </a>
                </div>
            </div>
        </div>
    </div>
  
    <div class="card-body">
        
            <table class="table rencanarealisasi-pepanthan table-hover" style="border:2px solid rgb(159, 199, 197); overflow-x:auto;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pepanthan</th>
                        <th>Nama Kegiatan</th>
                        <th>Waktu</th>
                        <th>Keterangan</th>
                        <th>Tahun</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
    </div>
  </div>