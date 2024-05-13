$(document).ready(function(){


    // Add Data
    if (addSuccess) {
        toastr.success(addSuccess)
    }

    // Delete Data
    if (deleteMsg) {
        toastr.error(deleteMsg)
    }

    // Inisialisasi DataTable dengan konfigurasi responsif
    let table = $('.detail').DataTable({
        processing: true,
        serverSide: true,
        responsive: true, // Aktifkan responsif
        scrollX: false, // Matikan scroll-x
        autoWidth: false, // Nonaktifkan otomatis lebar tabel
        fixedColumns: {
            leftColumns: 1, // Jumlah kolom yang akan tetap di sebelah kiri saat di-scroll
        },
        ajax: {
            data: function(d){
                d.tahun_detail = $('#tahun_detail').val();
                d.table='detail';
            }
        },
        columns: [
            {data: 'no', name: 'no'},
            {data: 'nama_komisi', name: 'nama_komisi'},
            {data: 'kode_anggaran', name: 'kode_anggaran'},
            {data: 'nama_pemasukan', name:'nama_pemasukan'},
            {data: 'rabg', name:'rabg'},
            {data: 'rabg_perubahan', name:'rabg_perubahan'},
            {data: 'jumlah', name:'jumlah'},
            {data: 'persentase', name:'persentase'},
            {data: 'asal_dana', name:'asal_dana'},
            {data: 'waktu', name:'waktu'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    });

    $('#tahun_detail').change(function(){
        table.ajax.reload(); // Reload tabel saat nilai dropdown berubah
    });
});

