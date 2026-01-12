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
        // paging:true,
        pageLength:10,
        // ordering:false,
        searching:true,
        // scrollY: true,
        scrollX: true,
        scrollCollapse: true,
        // autoWidth:true,
        lengthMenu: [[5,10, 25, 50, 100, 200, 300, 400, 500, 1000, -1],
        [5,10, 25, 50, 100, 200, 300, 400, 500, 1000,  "All"]],
        // lengthChange:true,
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
    $(document).on('click', '.delete_kode', function(e) {
        e.preventDefault();
        var encryptedId = $(this).data('id');
        var url = "/kode/delete/" + encryptedId;
        
        Swal.fire({
            title: 'Anda yakin akan menghapus?',
            text: "Anda tidak akan dapat mengembalikan ini!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href =url;
            }
        });
    });



    

});


