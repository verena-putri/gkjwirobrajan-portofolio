$(document).ready(function(){
     // Add Data
     if (addSuccess) {
        toastr.success(addSuccess)
    }
// Update Data
    if (successMsg) {
        toastr.success(successMsg)
    }
//  Delete Data
    if (deleteMsg) {
        toastr.error(deleteMsg)
    }


    let table = $('.kode').DataTable({
        processing: true,
        serverSide: true,
        scrollY: '700px',
        scrollX: true,
        scrollCollapse: true,
        ajax: {
            url:"/api/kode",
            data: function(d){
                d.tahun_kode = $('#tahun_kode').val();
                return d;
            }
        },
        columns: [
            {data: 'no', name: 'no'},
            {
                data: 'nama_komisi',
                searchable: true,
                render: function (data, type, row) {
                    return data ? data : '_';
                }
            },
            {
                data: 'nama_golongan',
                searchable: true,
                render: function (data, type, row) {
                    return data ? data : '_';
                }
            },
            {
                data: 'kode_anggaran',
                searchable: true,
                render: function (data, type, row) {
                    return data ? data : '_';
                }
            },            
            {
                data: 'nama_anggaran',
                searchable: true,
                render: function (data, type, row) {
                    return data ? data : '_';
                }
            },            
            {
                data: 'tahun_kode',
                searchable: true,
                render: function (data, type, row) {
                    return data ? data : '_';
                }
            },
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });

    // Tambahkan event listener untuk perubahan nilai dropdown tahun
    $('#tahun_kode').change(function(){
        table.ajax.reload(); // Reload tabel saat nilai dropdown berubah
    });



    

});


