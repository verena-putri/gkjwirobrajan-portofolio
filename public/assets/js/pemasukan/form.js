$(document).ready(function(){
    $('.select2').select2({
        theme: 'bootstrap4'
    });

    $('#waktu_masuk').datetimepicker({
        format: 'DD-MM-YYYY',
    });
    $('#tanggal_entry').datetimepicker({
        format: 'DD-MM-YYYY',
    });
});



