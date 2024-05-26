$(document).ready(function(){
    function getKodeAnggaran(tahun) {
        $.ajax({
            url: '/get-kode-anggaran',
            method: 'GET',
            data: { tahun: tahun },
            success: function(response) {
                $('#kode').empty().append('<option value="">Semua</option>');
        
                $.each(response, function(index, item) {
                    let optionText = item.kode_anggaran + ' - ' + item.nama_anggaran;
                    $('#kode').append('<option value="' + item.id + '">' + optionText + '</option>');
                });
        
                table.ajax.reload(null, false);
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }
    


    // Delete Data
    if (deleteMsg) {
        toastr.error(deleteMsg)
    }

    let tahun_transaksi = $("#filtering-tahun").val();
    let tanggal_awal    = $("#tanggal-awal").val();
    let tanggal_akhir   = $("#tanggal-akhir").val();
    let person_entry    = $("#person-entry").val();
    let kode            = $("#kode").val();
    
    const table = $('.transaksi').DataTable({

        processing: true,
        serverSide: true,
        pageLength: 5,
        ordering:false,
        searching:false,
        // paging: true,
        lengthMenu: [[5,10, 25, 50, 100, 200, 300, 400, 500, 1000, -1],
                    [5,10, 25, 50, 100, 200, 300, 400, 500, 1000,  "All"]],
        lengthChange:true,
        scrollX: true,
        scrollY:true,
        scrollCollapse: true,
        ajax:{
            url: "/api/keuangan/transaksi",
            data:
             function(d){
                d.tahun_transaksi = tahun_transaksi;
                d.tanggal_awal    = tanggal_awal;
                d.tanggal_akhir   = tanggal_akhir;
                d.person_entry    = person_entry;
                d.kode            = $("#kode option:selected").val();

                return d
            },
            dataSrc: function (response) {
              
                let totalMasuk = response.totalMasuk;
                let totalKeluar = response.totalKeluar;
    
                
                $('#totalmasuk').val(totalMasuk);
                $('#totalkeluar').val(totalKeluar);
    

                return response.data;
            },
           
        },
        // autoWidth: true,
      
        columns: [
            {data: 'action', name: 'action'},
            {data: 'no', name: 'no'},
            {data: 'tanggal_entry', name: 'tanggal_entry'},
            {data: 'tanggal_transaksi', name: 'tanggal_transaksi'},
            {data: 'kode_anggaran', name: 'kode_anggaran'},
            {data: 'nama_pemasukan', name: 'nama_pemasukan'},
            {data: 'keterangan', name: 'keterangan'},
            {data: 'masuk', name: 'masuk'},
            {data: 'keluar', name: 'keluar'},
            {data: 'penyerah', name: 'penyerah'},
            {data: 'penerima', name:'penerima'},
            {data: 'person_entry', name: 'person_entry'},
            // {data: 'dokumen', name: 'dokumen'},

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
                    columns: ':visible:not(:first-child)', 
                    modifier: {
                        columnVisibility: ':not(:first-child)' 
                    }
                }
            },
            {
                extend: 'pdfHtml5',
                exportOptions: {
                    columns: ':visible:not(:first-child)', 
                    modifier: {
                        columnVisibility: ':not(:first-child)' 
                    }
               
                },
                customize: function(doc) {
                    doc.pageOrientation = 'landscape';
                },
            }
        ]

    });

    getKodeAnggaran(tahun_transaksi);
    // .buttons().container().insertBefore('.dataTables_filter');



    $("#filtering-tahun, #tanggal-awal, #tanggal-akhir,#person-entry, #kode" ).on('change',function(){
        tahun_transaksi = $("#filtering-tahun").val();
        tanggal_awal    = $("#tanggal-awal").val();
        tanggal_akhir   = $("#tanggal-akhir").val();
        person_entry    = $("#person-entry").val();
        kode            = $("#kode").val();
        table.ajax.reload(null,false)
    });

    $("#filtering-tahun").on('change', function() {
        tahun_transaksi = $(this).val();
        getKodeAnggaran(tahun_transaksi);
    
        // $.ajax({
        //     url: '/get-kode-anggaran', // Sesuaikan dengan endpoint yang sesuai di aplikasi Anda
        //     method: 'GET',
        //     data: {tahun: tahun_transaksi},
        //     success: function(response) {
        //         // Bersihkan dan tambahkan opsi baru ke elemen kode
        //         $('#kode').empty().append('<option value="">Semua</option>');
    
        //         // Tambahkan opsi berdasarkan data yang diterima dari server
        //         $.each(response, function(index, item) {
        //             // Menggabungkan kode_anggaran dan nama_anggaran dalam satu opsi
        //             let optionText = item.kode_anggaran + ' - ' + item.nama_anggaran;
        //             $('#kode').append('<option value="' + item.id + '">' + optionText + '</option>');
        //         });
    
        //         // Reload tabel setelah memperbarui dropdown kode
        //         table.ajax.reload(null, false);         
        //     },
        //     error: function(xhr, status, error) {
        //         console.error('Error:', error);
        //     }
        // }); 
    });

    $(document).on('click', '.delete', function(e) {
        e.preventDefault();
        var encryptedId = $(this).data('id');
        var url = "/transaksi/delete/" + encryptedId;
        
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
