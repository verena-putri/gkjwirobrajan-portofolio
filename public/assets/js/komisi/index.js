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
    
    
        $('.komisi').DataTable({
            processing: true,
            serverSide: true,
            lengthMenu: [[10, 25, 50, 100, 200, 300, 400, 500, 1000, -1],
            [10, 25, 50, 100, 200, 300, 400, 500, 1000,  "All"]],
            scrollX: true,
            scrollY:true,
            scrollCollapse: true,
            ajax: "api/komisi",
            columns: [
                {data: 'no', name: 'no'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
                {
                    data: 'nama_komisi',
                    searchable: true,
                    render: function (data, type, row) {
                        return data ? data : '_';
                    }
                },
                {
                    data: 'nama_bidang',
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
                    data: 'status_golongan',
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
            ]
        });
        $(document).on('click', '.delete', function(e) {
            e.preventDefault();
            var encryptedId = $(this).data('id');
            var url = "/komisi/delete/" + encryptedId;
    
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
                    window.location.href = url;
                }
            });
        });
    
    });
    
    