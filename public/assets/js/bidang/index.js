$(document).ready(function(){

    // Add Data
        if (addSuccess) {
            toastr.success(addSuccess)
        }
    // Update Data
        if (successMsg) {
            toastr.success(successMsg)
        }
    //  Delete Data
        if (deleteMsg) {
            toastr.error(deleteMsg)
        }
    
    
        $('.bidang').DataTable({
            responsive:true,
            processing: true,
            serverSide: true,
            lengthMenu: [[10, 25, 50, 100, 200, 300, 400, 500, 1000, -1],
            [10, 25, 50, 100, 200, 300, 400, 500, 1000,  "All"]],
            // scrollX:true,
            ajax:{
                url:"api/bidang"
            },
            columns: [
                {data: 'no', name: 'no'},
                {
                    data: 'nama_bidang',
                    searchable: true,
                    render: function (data, type, row) {
                        return data ? data : '_';
                    }
                },
                {
                    data: 'detail_tugas',
                    searchable: true,
                    render: function (data, type, row) {
                        return data ? data : '_';
                    }
                },
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]
        });

        
    });


