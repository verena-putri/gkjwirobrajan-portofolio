$(document).ready(function(){


    // Add Data
    if (addSuccess) {
        toastr.success(addSuccess)
    }

    // Delete Data
    if (deleteMsg) {
        toastr.error(deleteMsg)
    }

    let table = $('.detail_komisi').DataTable({
        processing: true,
        serverSide: true,
        responsive: true, 
        scrollX: false, 
        autoWidth: false, 
        fixedColumns: {
            leftColumns: 1, 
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
            {
                data: 'nama_komisi', 
                name: 'nama_komisi',
                searchable: true,
                render: function(data,type,row){
                    return data ? data : '_';
                } 
            },
            {
                data: 'kode_anggaran', 
                name: 'kode_anggaran',
                searchable: true,
                render: function(data,type,row){
                    return data ? data : '_';
                } 
            },
            {
                data: 'nama_pemasukan', 
                name:'nama_pemasukan',
                searchable: true,
                render: function(data,type,row){
                    return data ? data : '_';
                } 
            },
            {
                data: 'jumlah', 
                name:'jumlah',
                searchable: true,
                render: function(data,type,row){
                    return data ? data : '_';
                } 
            },
            {
                data: 'waktu', 
                name:'waktu',
                searchable: true,
                render: function(data,type,row){
                    return data ? data : '_';
                } 
            },
            {
                data: 'rabg', 
                name:'rabg',
                searchable: true,
                render: function(data,type,row){
                    return data ? data : '_';
                } 
            },
            {
                data: 'rabg_perubahan', 
                name:'rabg_perubahan',
                searchable: true,
                render: function(data,type,row){
                    return data ? data : '_';
                } 
            },
         
            {
                data: 'persentase', 
                name:'persentase',
                searchable: true,
                render: function(data,type,row){
                    return data ? data : '_';
                } 
            },
        
        ]
    });

    $('#year_detail').change(function(){
        table.ajax.reload(); 
    });
    
    $('#komisi_name').change(function(){
        table.ajax.reload(); 
    });
});

