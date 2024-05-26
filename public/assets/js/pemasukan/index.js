$(document).ready(function(){
    let tahun = $("#tahun").val()
    let kodeanggaran = $("#kode-anggaran").val()
    const table = $('.pemasukan').DataTable({

        processing: true,
        serverSide: true,
        searching: false,
        ordering:false,
        scrollX: true,
        scrollCollapse: true,
        ajax:{
            url: "/api/keuangan/detail",
            data:
             function(d){
                d.tahun = tahun;
                d.kodeanggaran = kodeanggaran;
                return d
                
            },
        },
        columns: [
            {data: 'no', name: 'no'},
            {data: 'nama_komisi', name: 'nama_komisi'},
            {data: 'kode_anggaran', name: 'kode_anggaran'},
            {data: 'nama_pemasukan', name: 'nama_pemasukan'},
            {data: 'waktu', name:'waktu'},
            {data: 'rabg', name:'rabg'},
            {data: 'rabg_perubahan',name:'rabg_perubahan'},
            {data: 'jumlah', name: 'jumlah'},
            {data: 'persentase',name:'persentase'},
            {data: 'tahun', name: 'tahun'},
            {data: 'action',name:'action', orderable: false, searchable: false}
        ],
        dom: 'Blfrtip',
        columnDefs: [
            {
                targets: [1],
                className: true
            }
        ],
        buttons: [
            {
                extend: 'colvis',
                columns: ':not(.noVis)'
            },
           
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: ':visible:not(:last-child)', 
                    modifier: {
                        columnVisibility: ':not(:last-child)' 
                    }
                }
            },
            {
                extend: 'pdfHtml5',
                exportOptions: {
                    columns: ':visible:not(:last-child)', 
                    modifier: {
                        columnVisibility: ':not(:last-child)' 
                    }
                },
                customize: function(doc) {
                    doc.pageOrientation = 'landscape';
                },
            }
        ]

    });

    // .buttons().container().insertBefore('.dataTables_filter');
    $("#tahun, #kodeanggaran").on('change',function(){
        tahun = $("#tahun").val()
        kodeanggaran = $("#kodeanggaran").val()
        table.ajax.reload(null,false)
    })
    $("#tahun").on('change', function() {
        tahun = $("#tahun").val();    
        $.ajax({
            url: '/get-kode', 
            method: 'GET',
            data: {tahun: tahun},
            success: function(response) {
                $('#kodeanggaran').empty().append('<option value="">Semua</option>');
    
                $.each(response, function(index, item) {
                    let optionText = item.kode_anggaran + ' - ' + item.nama_anggaran;
                    $('#kodeanggaran').append('<option value="' + item.id + '">' + optionText + '</option>');
                });
    
                table.ajax.reload(null, false);         
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        }); 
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
