<div class="card col-12">
    <div class="card-header">
        <h3 class="card-title">Informasi Personalia Pepanthan</h3>
    </div>

    <div class="content-header">
        <div class="container-fluid">
            <div class="row">
            
                <div class="col-sm-6">
                    <a  href={{ route('pepanthan.personalia')  }}>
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
        
            <table class="table table-bordered order-column personalia_pepanthan table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pepanthan</th>
                        <th>Nama Personalia</th>
                        <th>Jabatan</th>
                        <th>Tahun Mulai Jabatan</th>
                        <th>Tahun Akhir Jabatan</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
    </div>
  </div>