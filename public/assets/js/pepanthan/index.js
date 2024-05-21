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
    
    
        $('.pepanthan').DataTable({
            processing: true,
            serverSide: true,
            scrollX:true,
            ajax: {
                url:"api/pepanthan"
            },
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
                    data: 'nama_komisi',
                    searchable: true,
                    render: function (data, type, row) {
                        return data ? data : '_';
                    }
                },
                {
                    data: 'detail_tugas',
                    searchable: true,
                    render: function (data, type, row) {
                        return data ? data : '_';
                    }
                },
                {
                    data: 'visi_misi',
                    searchable: true,
                    render: function (data, type, row) {
                        return data ? data : '_';
                    }
                },
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]
        });
        $(document).on('click', '.delete_pepanthan', function(e) {
            e.preventDefault();
            var encryptedId = $(this).data('id');
            var url = "pepanthan/delete/" + encryptedId;
            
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
    
    