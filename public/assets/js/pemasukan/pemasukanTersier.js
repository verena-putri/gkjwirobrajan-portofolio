$(document).ready(function(){

 
    
    
        $('.pemasukanTersier').DataTable({
            processing: true,
            serverSide: true,
            lengthMenu: [[10, 25, 50, 100, 200, 300, 400, 500, 1000, -1],
                        [10, 25, 50, 100, 200, 300, 400, 500, 1000,  "All"]],
            scrollY: '500px',
            scrollX: true,
            scrollCollapse: true,
            ajax: '',
            columns: [
                {data: 'id', name: 'id'},
                {data: 'keterangan', name: 'keterangan'},
                {data: 'jumlah', name: 'jumlah'},
                {data: 'tanggal_transaksi',name:'tanggal_transaksi'},
                {data: 'penyerah',name:'penyerah'},
                {data: 'penerima', name: 'penerima'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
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
            ],
        })
        .buttons().container().insertBefore('.dataTables_filter');
    
    });
    
    