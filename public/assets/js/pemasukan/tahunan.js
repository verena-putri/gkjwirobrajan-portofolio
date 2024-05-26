$(document).ready(function(){
    let year = $("#year").val();
    let anggaranKode = $('#anggaranKode').val();
    let table;

    // Function to populate 'Kode Anggaran' dropdown
    function populateAnggaranKode(year) {
        $.ajax({
            url: '/get-data-kode', 
            method: 'GET',
            data: {year: year},
            success: function(response) {
                $('#anggaranKode').empty().append('<option value="">Semua</option>');
                $.each(response, function(index, item) {
                    let optionText = item.kode_anggaran + ' - ' + item.nama_anggaran;
                    $('#anggaranKode').append('<option value="' + item.id + '">' + optionText + '</option>');
                });
                // Reload DataTables
                if ($.fn.DataTable.isDataTable('.tahunan')) {
                    table.destroy();
                }
                initializeDataTables(year, anggaranKode);
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        }); 
    }

    // Function to initialize DataTables
    function initializeDataTables(year, anggaranKode) {
        table = $('#tahunan').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            ordering:false,
            scrollY: true,
            scrollX: true,
            scrollCollapse: true,
            ajax: {
                url: '/api/filter/tahunan',
                data: function (d) {
                    d.year = year;
                    d.anggaranKode = anggaranKode;
                    return d;
                }
            },
            autoWidth: true,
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
                    extend: 'excel',
                    exportOptions: {
                        columns: ':visible:not(:last-child)', 
                        modifier: {
                            columnVisibility: ':not(:last-child)' 
                        }
                    }
                },
                {
                    extend: 'pdf',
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
        }).columns.adjust();
    }

    // Call the functions when the specific tab is shown
    $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        // Periksa apakah tab yang ditampilkan adalah tab 'laporan-tahunan'
        if ($(e.target).attr('href') === '#laporan-tahunan') {
            populateAnggaranKode(year);
        }
    });

    // Event listener for year change
    $("#year").on('change',function(){
        year = $("#year").val();
        populateAnggaranKode(year);
    });

    // Event listener for anggaranKode change
    $("#anggaranKode").on('change',function(){
        anggaranKode = $("#anggaranKode").val();
        if ($.fn.DataTable.isDataTable('.tahunan')) {
            table.destroy();
        }
        initializeDataTables(year, anggaranKode);
    });
});
