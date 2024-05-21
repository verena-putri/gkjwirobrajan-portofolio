
    document.addEventListener('DOMContentLoaded', function() {
        var disableYearCheckbox = document.getElementById('disableYear');
        var tahunMulaiJabatanSelect = document.getElementById('tahun_akhir');
    
        disableYearCheckbox.addEventListener('change', function() {
            tahunMulaiJabatanSelect.disabled = this.checked;
        });
    
        tahunMulaiJabatanSelect.addEventListener('change', function() {
            disableYearCheckbox.disabled = this.value !== '';
        });
    
        // Inisialisasi status saat halaman dimuat
        tahunMulaiJabatanSelect.disabled = disableYearCheckbox.checked;
        disableYearCheckbox.disabled = tahunMulaiJabatanSelect.value !== '';
    });


