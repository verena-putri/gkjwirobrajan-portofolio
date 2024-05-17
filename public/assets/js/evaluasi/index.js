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
    
    
        let table = $('.evaluasi').DataTable({
            processing: true,
            serverSide: true,
            scrollX: true,
            scrollCollapse: true,
            ajax: {
                url:"api/evaluasi",
                data: function(d){
                    d.tahun_evaluasi = $('#tahun_evaluasi').val(); // Ambil nilai tahun_kode saat ini
                    d.id_komisi      = $('#id_komisi').val();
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
                    data: 'hasil_evaluasi',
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

        $('#id_komisi').change(function(){
            table.ajax.reload(); // Reload tabel saat nilai dropdown berubah
        });
        $('#tahun_evaluasi').change(function(){
            table.ajax.reload(); // Reload tabel saat nilai dropdown berubah
        });
        $(document).on('click', '.delete', function(e) {
            e.preventDefault();
            var encryptedId = $(this).data('id');
            var url = "/evaluasi/delete/" + encryptedId;
            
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
    
    