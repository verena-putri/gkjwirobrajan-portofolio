$(document).ready(function(){

    
    $('.rencanarealisasi-pepanthan').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url:"api/rencanarealisasiPepanthan"
        },
        scrollX:true,
        columns: [
            {data: 'no', name: 'no'},
            {
                data: 'nama_pepanthan',
                searchable: true,
                render: function (data, type, row) {
                    return data ? data : '_';
                }
            },
            {
                data: 'nama_kegiatan',
                searchable: true,
                render: function (data, type, row) {
                    return data ? data : '_';
                }
            },
            {
                data: 'waktu',
                searchable: true,
                render: function (data, type, row) {
                    return data ? data : '_';
                }
            },
            {
                data: 'keterangan',
                searchable: true,
                render: function (data, type, row) {
                    return data ? data : '_';
                }
            },
            {
                data: 'tahun',
                searchable: true,
                render: function (data, type, row) {
                    return data ? data : '_';
                }
            },
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });
    $(document).on('click', '.delete_rera', function(e) {
        e.preventDefault();
        var encryptedId = $(this).data('id');
        var url = "rencana-realisasi-pepanthan/delete/" + encryptedId;
        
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

