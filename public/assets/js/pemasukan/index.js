$(document).ready(function(){


    if (addSuccess) {
        toastr.success(addSuccess)
    }

    // Delete Data
    if (deleteMsg) {
        toastr.error(deleteMsg)
    }

    let tahun = $("#tahun").val()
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
            {data: 'tahun', name: 'tahun'}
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
    $(".filter").on('change',function(){
        tahun = $("#tahun").val()
        table.ajax.reload(null,false)
    })

});
