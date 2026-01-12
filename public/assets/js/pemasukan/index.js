$(document).ready(function(){
    

    let tahun = $("#tahun").val()
    let kodeanggaran = $("#kodeanggaran").val()
    let table;
    console.log("Tahun Ringkasan",tahun);

    function populatekodeanggaran(tahun) {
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
                if ($.fn.DataTable.isDataTable('.pemasukan')) {
                    table.destroy();
                }
                initializeDataTables(tahun, kodeanggaran);
    
                // table.ajax.reload(null, false);         
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        }); 
    }
    function initializeDataTables(tahun, kodeanggaran) {

        table = $('#pemasukan').DataTable({

            processing: true,
            serverSide: true,
            searching: false,
            ordering:false,
            scrollX: true,
            scrollY: true,
            scrollCollapse: true,
            pageLength: 5,
            lengthMenu: [[5,10, 25, 50, 100, 200, 300, 400, 500, 1000, -1],
            [5,10, 25, 50, 100, 200, 300, 400, 500, 1000,  "All"]],
            lengthChange:true,

            ajax:{
                url: "/api/keuangan/detail",
                data:
                function(d){
                    d.tahun = tahun;
                    d.kodeanggaran = kodeanggaran;
                    return d
                    
                },
            },
            autoWidth:true,
            columns: [
                { data: 'action', name: 'action', orderable: false, searchable: false },
                { data: 'no', name: 'no' },
                { data: 'nama_komisi', name: 'nama_komisi' },
                { data: 'kode_anggaran', name: 'kode_anggaran' },
                { data: 'nama_pemasukan', name: 'nama_pemasukan' },
                { data: 'waktu', name: 'waktu' },
                { data: 'rabg', name: 'rabg' },
                { data: 'rabg_perubahan', name: 'rabg_perubahan' },
                { data: 'jumlah', name: 'jumlah' },
                { data: 'persentase', name: 'persentase' },
                { data: 'tahun', name: 'tahun' },
            ],
            createdRow: function (row, data, dataIndex) {
                var persentase = data.persentase;
            
                // Menambahkan kelas 'red-background' jika nilai persentase adalah '0.00%'
                if (persentase === '0.00%') {
                    $(row).find('td:eq(9)').addClass('red-background');
                } else if (persentase === '-'){
                    $(row).find('td:eq(9)').addClass('red-soft-background'); 
                }
                // else {
                //     $(row).find('td:eq(9)').removeClass('red-background'); // Menghapus kelas 'red-background' jika tidak '0.00%'
                // }
            },
            
            dom: 'Blfrtip',
            columnDefs: [
                {
                    targets: [1],
                    className: true
                },
                // {
                //     targets: [9], // Ganti '9' dengan indeks kolom 'persentase' yang benar
                //     className: 'red-background',
                // }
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
    }
    // populatekodeanggaran(tahun);
    $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        if ($(e.target).attr('href') === '#laporan-ringkas') {
            populatekodeanggaran(tahun);
        }
    });


 
    $("#tahun").on('change',function(){
        tahun = $("#tahun").val();
        populatekodeanggaran(tahun);
    });

    $("#kodeanggaran").on('change',function(){
        kodeanggaran = $("#kodeanggaran").val();
        if ($.fn.DataTable.isDataTable('.pemasukan')) {
            table.destroy();
        }
        initializeDataTables(tahun, kodeanggaran);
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
