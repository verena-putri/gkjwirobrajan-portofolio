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
    
    
        let table = $('.detevaluasi').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                data: function(d){
                    d.tahun_evaluasi = $('#tahun_evaluasi').val();
                    d.table='detevaluasi';
                }
            },
            columns: [
                {data: 'no', name: 'no'},
                {data: 'hasil_evaluasi', name: 'hasil_evaluasi'},
                {data: 'tahun', name: 'tahun'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]
        });

        $('#tahun_evaluasi').change(function(){
            table.ajax.reload(); // Reload tabel saat nilai dropdown berubah
        });
    
    });
    
    