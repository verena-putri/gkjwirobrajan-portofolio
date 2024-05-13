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
    let table = $('.detail_komisi').DataTable({
        processing: true,
        serverSide: true,
        responsive: true, // Aktifkan responsif
        scrollX: false, // Matikan scroll-x
        autoWidth: false, // Nonaktifkan otomatis lebar tabel
        fixedColumns: {
            leftColumns: 1, // Jumlah kolom yang akan tetap di sebelah kiri saat di-scroll
        },
        ajax: {
            url: '/api/detail/komisi',
            data: function(d){
                d.year_detail = $('#year_detail').val();
                d.komisi_name = $('#komisi_name').val();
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
            {data: 'waktu', name:'waktu'}
        ]
    });

    $('#year_detail').change(function(){
        table.ajax.reload(); 
    });
    
    $('#komisi_name').change(function(){
        table.ajax.reload(); 
    });
});

