$(document).ready(function(){
    let year = $('#year').val();
   
    const table = $('#tahunan').DataTable({
        processing: true,
        serverSide: true,
        // bAutoWidth: true,
        fixedColumns: {
            left: 2
        },
        scrollY: '300px',
        scrollX: true,
        // responsive: true,
        ajax: {
            url: '/api/filter/tahunan',
            data: function (d) {
                d.year = year;
                return d;
            }
        },
        columns: [
            {data: 'kode', name: 'kode', width: '10%'},
            {data: 'nama', name: 'nama', width: '10%'},
            {data: 'Januari', name: 'Januari'},
            {data: 'Februari', name: 'Februari'},
            {data: 'Maret', name: 'Maret'},
            {data: 'April', name: 'April'},
            {data: 'Mei', name: 'Mei'},
            {data: 'Juni', name: 'Juni'},
            {data: 'Juli', name: 'Juli'},
            {data: 'Agustus', name:'Agustus'},
            {data: 'September', name: 'September'},
            {data: 'Oktober', name: 'Oktober'},
            {data: 'November', name: 'November'},
            {data: 'Desember', name: 'Desember'},
            {data: 'rabg', name: 'rabg'},
            {data: 'rabg_perubahan', name: 'rabg_perubahan'},
            {data: 'komulatif', name: 'komulatif'},
            {data: 'persentase', name: 'persentase'},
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
                extend: 'copy',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'csv',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'excel',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'pdf',
                exportOptions: {
                    columns: ':visible',
                },
            }
        ]
    }).columns.adjust();

    $("#year").on('change', function(){
        year = $("#year").val();
        table.ajax.reload(null, false);
    });

    

});
