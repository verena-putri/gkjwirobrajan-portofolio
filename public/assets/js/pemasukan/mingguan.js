$(document).ready(function(){
    // $('th, td').css('border', '1px solid black');
    function createTable(data) {
        let tableHeader = '<thead><tr><th rowspan="2" id="kode-header">Kode</th><th rowspan="2" id="jenis-header">Jenis Persembahan</th>';
        let tbody = '<tbody>';

        let usedDates = [];
        let anggaranMap = new Map();

        for (const month in data.monthlyDates) {
            tableHeader += `<th colspan="${data.monthlyDates[month].length}">${month}</th>`;
        

            for (const week of data.monthlyDates[month]) {
                for (const detail of week.details) {
                    anggaranMap.set(detail.kode_anggaran, detail.nama_anggaran);
                }
            }
        }
        tableHeader += `<th style="width:200px" rowspan=2>Total</th>`;

        tableHeader += '</tr><tr>';

        for (const [kodeAnggaran, namaAnggaran] of anggaranMap.entries()) {
            tbody += `<tr><td id="kode-sticky">${kodeAnggaran}</td><td id="jenis-sticky">${namaAnggaran}</td>`;

            let total = 0;

            for (const month in data.monthlyDates) {
                for (const week of data.monthlyDates[month]) {
                    const endDate = week.end_date;

                    if (!usedDates.includes(endDate)) {
                        tableHeader += `<td>${endDate}</td>`;
                        usedDates.push(endDate);
                    }

                    let jumlah = week.details.find(d => d.kode_anggaran === kodeAnggaran)?.jumlah || 0;
                    jumlah = parseInt(jumlah, 10);
                    let jumlahFormatted = jumlah.toLocaleString();
                    
                    tbody += `<td>${jumlahFormatted}</td>`;
                    total += parseInt(jumlah, 10);
                    
                
                }
            }
            let formattedTotal = total.toLocaleString();
            tbody += `<td>Rp. ${formattedTotal}</td></tr>`;
        }

        tbody += '</tbody>';

        tableHeader += '</tr></thead>';
        $('#mingguan').html(tableHeader + tbody);
    }


    $('#tahun_mingguan').on('change', function() {
        const selectedYear = $(this).val();

        $.ajax({
            url: '/api/filter/mingguan',
            type: 'GET',
            dataType: 'json',
            scrollX:true,
            scrollY:true,
            data: { tahun_mingguan: selectedYear },
            success: function(data) {
                console.log('AJAX Success', data.monthlyDates);
                createTable(data);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('AJAX Error', textStatus, errorThrown);
            }
        });
    });
});