$(document).ready(function(){


    if (addSuccess) {
        toastr.success(addSuccess)
    }

    // Delete Data
    if (deleteMsg) {
        toastr.error(deleteMsg)
    }

    let tahun = $("#tahun").val()
    let kodeanggaran = $("#kode-anggaran").val()
    const table = $('.pemasukan').DataTable({

        processing: true,
        serverSide: true,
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
            {data: 'jumlah', name: 'jumlah'},
            {data: 'waktu', name:'waktu'},
            {data: 'rabg', name:'rabg'},
            {data: 'rabg_perubahan',name:'rabg_perubahan'},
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
                extend: 'copyHtml5',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'csvHtml5',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'pdfHtml5',
                exportOptions: {
                    columns: ':visible',
                },
            }
        ]

    });

    // .buttons().container().insertBefore('.dataTables_filter');
    $("#tahun, #kode-anggaran").on('change',function(){
        tahun = $("#tahun").val()
        kodeanggaran = $("#kode-anggaran").val()
        table.ajax.reload(null,false)
    })
    $("#tahun").on('change', function() {
        tahun = $("#tahun").val();    
        $.ajax({
            url: '/get-kode', 
            method: 'GET',
            data: {tahun: tahun},
            success: function(response) {
                $('#kode-anggaran').empty().append('<option value="">Semua</option>');
    
                $.each(response, function(index, item) {
                    let optionText = item.kode_anggaran + ' - ' + item.nama_anggaran;
                    $('#kode-anggaran').append('<option value="' + item.id + '">' + optionText + '</option>');
                });
    
                table.ajax.reload(null, false);         
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        }); 
    });


});
