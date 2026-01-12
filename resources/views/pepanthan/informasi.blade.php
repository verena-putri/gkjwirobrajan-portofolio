<div class="card col-12">
    <div class="card-header">
        <h3 class="card-title">INFORMASI PEPANTHAN</h3>
    </div>
    <div class="content-header">
        <div class="container-fluid">
            <div class="row">
            
                <div class="col-sm-6">
                    <a  href={{ route('pepanthan.tambah')  }}>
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
        
            <table class="table pepanthan table-hover" style="border:2px solid rgb(159, 199, 197); overflow-x:auto;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pepanthan</th>
                        <th>Wilayah</th>
                        <th>Tugas</th>
                        <th>Visi Misi</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
    </div>
</div>