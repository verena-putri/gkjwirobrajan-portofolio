$(document).ready(function(){

    
        $('.personalia_pepanthan').DataTable({
            processing: true,
            serverSide: true,
            scrollX: true,
            scrollY:true,
            scrollCollapse: true,
            ajax: {
                url:"api/personaliaPepanthan"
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
                    data: 'nama_personalia',
                    searchable: true,
                    render: function (data, type, row) {
                        return data ? data : '_';
                    }
                },
                {
                    data: 'jabatan',
                    searchable: true,
                    render: function (data, type, row) {
                        return data ? data : '_';
                    }
                },
                {
                    data: 'tahun_mulai_jabatan',
                    searchable: true,
                    render: function (data, type, row) {
                        return data ? data : '_';
                    }
                },
                {
                    data: 'tahun_akhir_jabatan',
                    searchable: true,
                    render: function (data, type, row) {
                        return data ? data : '_';
                    }
                },
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]
        });
        $(document).on('click', '.delete_personalia', function(e) {
            e.preventDefault();
            var encryptedId = $(this).data('id');
            var url = "personalia-pepanthan/delete/" + encryptedId;
            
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
    
    