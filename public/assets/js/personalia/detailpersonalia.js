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
    
    
        $('.detpersonalia').DataTable({
            processing: true,
            serverSide: true,
            // pageLength: 10,
            // scrollX: true,
            // scrollY:true,
            // scrollCollapse: true,
            ajax: {
                data: {
                    table: "detpersonalia" // Mengirim parameter 'table' dengan nilai 'detail'
                },
            },
            columns: [
                {data: 'no', name: 'no'},
                {data: 'jabatan', name: 'jabatan'},
                {data: 'nama_personalia', name: 'nama_personalia'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]
        });
    
    });
    
    