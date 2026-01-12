<div class="card col-12">
    <div class="card-header">
        <h3 class="card-title">Personalia</h3>
    </div>

    <div class = "box d-flex col-9">
        <div class="col-md-4">
            {{-- <a href="{{ route('tambah.personalia')  }}"> --}}
                <button type="button" class="btn btn-outline-primary btn-block col-7" style="width: 200px;">
                    <i class="fa fa-plus">
                        </i> Tambah
                </button>
                <br>
            {{-- </a> --}}
        </div>
    </div>

    <div class= "card">
        <div class="card-body">
            <table style="width: 100%" class="table table-bordered detpersonalia">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jabatan</th>
                        <th>Nama Personalia</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
   
</div>
