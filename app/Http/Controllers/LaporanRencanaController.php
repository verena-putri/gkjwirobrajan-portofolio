<?php 
 //BIDANG 1
 $section->addText('Bidang I - KEESAAN',$titleFont);
 $section->addText('TUGAS BIDANG', $titleFont);

$bidang=Bidang::where('id',1)->get();

 foreach ($bidang as $tugasBidang) {
     $tugas = $tugasBidang->detail_tugas;
     $section->addText($tugas);
 }

 //BIDANG 1
 $nomor=1;
 foreach ($id_komisi_bidang1_list as $id_komisi) {

     $komisi=Komisi::where('id',$id_komisi)->get();

     foreach($komisi as $rowNamaKomisi){
         $section->addText('1' . '.' . $nomor . ' ' . $rowNamaKomisi->nama_komisi, $titleFont);
         $like = $rowNamaKomisi->nama_komisi;

         $komisiA=Personalia::where('id_komisi',$id_komisi)->get();

         $sub_no=1;
         $section->addText('1.'.$nomor.'.'.$sub_no.' '.'PERSONALIA TAHUN '.$tahun_laporan+1,$titleFont);
         

        foreach($komisiA as $personaliaBidang1Komisi){
         $jabatan = $personaliaBidang1Komisi['jabatan'];
         $nama = $personaliaBidang1Komisi['nama_personalia'];
             $section->addText($jabatan . ': ' . $nama);
        }
        $sub_no++;


        $section->addText('1.'.$nomor.'.'.$sub_no.' '.'Rencana Anggaran'.$rowNamaKomisi->nama_komisi.' Tahun '.+1,$titleFont);


        $tableStyle = [
         'borderSize' => 6,
         'borderColor' => '000000',
         'cellMargin' => 80,
         
         ];
     
         $tableStyleTopBottom = [
             'borderTopSize' => 6,
             'borderLeftSize' => 6,
             'borderBottomSize' => 6,
             'borderColor' => '000000',
             'cellMargin' => 80,
             
         ];
         $tableStyleTopBottomRight = [
             'borderTopSize' => 6,
             'borderBottomSize' => 6,
             'borderRightSize' => 6,
             'borderColor' => '000000',
             'cellMargin' => 80,
             
         ];
     
     
         $table = $section->addTable();
         $table->addRow();
         $table->addCell(2000,$tableStyle)->addText('No', ['bold' => true], ['alignment' => 'center']);
         $table->addCell(5000,$tableStyle)->addText('Kode', ['bold' => true], ['alignment' => 'center']);
         $table->addCell(5000,$tableStyle)->addText('Nama Kegiatan', ['bold' => true], ['alignment' => 'center']);
         $table->addCell(2000,$tableStyle)->addText('Waktu', ['bold' => true], ['alignment' => 'center']);
         $table->addCell(2000,$tableStyleTopBottom)->addText('Pengajuan', ['bold' => true], ['alignment' => 'center']);
         $table->addCell(2000,$tableStyleTopBottomRight)->addText('', ['alignment' => 'center']);
         $table->addCell(2000,$tableStyleTopBottom)->addText('Disetujui', ['bold' => true], ['alignment' => 'center']);
         $table->addCell(2000,$tableStyleTopBottomRight)->addText('');
     
     
         // Menghapus border atas pada sel pertama (No)
         $table->addRow();
         $table->addCell(2000,$tableStyle)->addText('');
         $table->addCell(5000,$tableStyle)->addText('');
         $table->addCell(2000,$tableStyle)->addText('');
         $table->addCell(2000,$tableStyle)->addText('');
         $table->addCell(5000,$tableStyle)->addText('Majelis', ['bold' => true], ['alignment' => 'center']);
         $table->addCell(5000,$tableStyle)->addText('Swadaya',  ['bold' => true],['alignment' => 'center']);
         $table->addCell(5000,$tableStyle)->addText('Majelis',  ['bold' => true],['alignment' => 'center']);
         $table->addCell(5000,$tableStyle)->addText('Swadaya',  ['bold' => true],['alignment' => 'center']);
     
         

         $no = 1;
         $anggaran = PemasukanPrimer::with('komisi','kode','pemasukanSekunder.pemasukanTersier','pemasukanSekunder')
             ->where('id_komisi', $id_komisi)
             ->where('tahun', +1)
             ->where('status','Pengeluaran')
             ->get();
         // $tes = $anggaran->kode;
         // dd($anggaran);

         
         $groupedAnggaran = [];
         
         foreach ($anggaran as $item) {
             $kode = optional($item->kode)->kode_anggaran;
             $nama = optional($item)->nama_kegiatan;
             // dd($kode);
         
             // Jika nama kegiatan belum ada dalam array, tambahkan sebagai kunci
             if (!isset($groupedAnggaran[$kode]) || !isset($groupedAnggaran[$nama] )) {
                 $groupedAnggaran[$kode] = $groupedAnggaran[$nama] = [
                     'nama_anggaran' => optional($item->kode)->nama_anggaran ?? '',
                     'kode_anggaran' => optional($item->kode)->kode_anggaran ?? '',
                     'nama_kegiatan' => optional($item)->nama_kegiatan ?? '',
                     'waktu' => $item->pemasukanSekunder['waktu'],
                     'rabgMajelis' => 0,
                     'rabgSwadaya' => 0,
                     'jumlahMajelis' => 0,
                     'jumlahSwadaya' => 0,
                 ];
             }
         
             // Tambahkan nilai berdasarkan asal dana dan jenis (rencana/realisasi) ke kunci yang sesuai
             if ($item->pemasukanSekunder['asal_dana'] == 'Majelis') {
                 $groupedAnggaran[$kode]['rabgMajelis'] = $item->pemasukanSekunder->rabg;
                 $groupedAnggaran[$kode]['jumlahMajelis'] += $item->pemasukanSekunder->rabg_perubahan;
             } elseif ($item->pemasukanSekunder['asal_dana'] == 'Swadaya') {
                 $groupedAnggaran[$kode]['rabgSwadaya'] += $item->pemasukanSekunder['rabg'];
                 $groupedAnggaran[$kode]['jumlahSwadaya'] += $item->pemasukanSekunder['rabg_perubahan'];
             }
         }
         
         // Setelah mengelompokkan data, Anda dapat membangun tabel
         foreach ($groupedAnggaran as &$kegiatan) {
             
             if (empty($kegiatan['nama_anggaran'])) {
                 $kegiatan['nama_anggaran'] = $kegiatan['nama_kegiatan'];
             }
             $table->addRow();
             $table->addCell(2000, $tableStyle)->addText($no,null,['alignment' => 'center']);
             $table->addCell(5000, $tableStyle)->addText($kegiatan['kode_anggaran'], null,['alignment' => 'center']);
             $table->addCell(8000, $tableStyle)->addText($kegiatan['nama_anggaran'], null,['alignment' => 'center']);
             $table->addCell(2000, $tableStyle)->addText($kegiatan['waktu'], null,['alignment' => 'center']);
         
             $table->addCell(2000, $tableStyle)->addText(number_format($kegiatan['rabgMajelis'], 0, ',', '.'), null, ['alignment' => 'center']);
             $table->addCell(2000, $tableStyle)->addText(number_format($kegiatan['rabgSwadaya'], 0, ',', '.'), null, ['alignment' => 'center']);
         
             $table->addCell(2000, $tableStyle)->addText(number_format($kegiatan['jumlahMajelis'], 0, ',', '.'), null, ['alignment' => 'center']);
             $table->addCell(2000, $tableStyle)->addText(number_format($kegiatan['jumlahSwadaya'], 0, ',', '.'), null, ['alignment' => 'center']);
         
             $no++;
         }
         
         $sub_no++;
         // unset($kegiatan);
         
    

       
 

     $nomor++;
 }


 //Bidang 2
 $section = $phpWord->addSection();
 $section->addText('2. Bidang II - KESAKSIAN DAN PELAYANAN',$titleFont);
 $section->addText('TUGAS BIDANG', $titleFont);

 $bidang=Bidang::where('id',2)->get();

 foreach ($bidang as $tugasBidang) {
     $tugas = $tugasBidang->detail_tugas;
     $section->addText($tugas);
 }

 $number = 1;

 foreach ($id_komisi_bidang2_list as $id_komisi) {

     $komisi=Komisi::where('id',$id_komisi)->get();

     foreach($komisi as $rowNamaKomisi){
         $section->addText('2' . '.' . $number . ' ' . $rowNamaKomisi->nama_komisi, $titleFont);
         $like = $rowNamaKomisi->nama_komisi;

         $komisiA=Personalia::where('id_komisi',$id_komisi)->get();

         $sub_no=1;
         $section->addText('2.'.$number.'.'.$sub_no.' '.'PERSONALIA TAHUN '.+1+1,$titleFont);
         

        foreach($komisiA as $personaliaBidang1Komisi){
         $jabatan = $personaliaBidang1Komisi['jabatan'];
         $nama = $personaliaBidang1Komisi['nama_personalia'];

             $section->addText($jabatan . ': ' . $nama);
             
        }
        $sub_no++;
        $section->addText('2.'.$number.'.'.$sub_no.' '.'Rencana Anggaran '.$rowNamaKomisi->nama_komisi.' Tahun '.+1+1,$titleFont);

       //Rencana dan Realisasi

    
       
     //    dd($anggaran);

  
          $tableStyle = [
         'borderSize' => 6,
         'borderColor' => '000000',
         'cellMargin' => 80,
         
         ];
     
         $tableStyleTopBottom = [
             'borderTopSize' => 6,
             'borderLeftSize' => 6,
             'borderBottomSize' => 6,
             'borderColor' => '000000',
             'cellMargin' => 80,
             
         ];
         $tableStyleTopBottomRight = [
             'borderTopSize' => 6,
             'borderBottomSize' => 6,
             'borderRightSize' => 6,
             'borderColor' => '000000',
             'cellMargin' => 80,
             
         ];
     
     
         $table = $section->addTable();
         $table->addRow();
         $table->addCell(2000,$tableStyle)->addText('No', ['bold' => true], ['alignment' => 'center']);
         $table->addCell(5000,$tableStyle)->addText('Kode', ['bold' => true], ['alignment' => 'center']);
         $table->addCell(5000,$tableStyle)->addText('Nama Kegiatan', ['bold' => true], ['alignment' => 'center']);
         $table->addCell(2000,$tableStyle)->addText('Waktu', ['bold' => true], ['alignment' => 'center']);
         $table->addCell(2000,$tableStyleTopBottom)->addText('Pengajuan', ['bold' => true], ['alignment' => 'center']);
         $table->addCell(2000,$tableStyleTopBottomRight)->addText('', ['alignment' => 'center']);
         $table->addCell(2000,$tableStyleTopBottom)->addText('Disetujui', ['bold' => true], ['alignment' => 'center']);
         $table->addCell(2000,$tableStyleTopBottomRight)->addText('');
     
     
         // Menghapus border atas pada sel pertama (No)
         $table->addRow();
         $table->addCell(2000,$tableStyle)->addText('');
         $table->addCell(5000,$tableStyle)->addText('');
         $table->addCell(2000,$tableStyle)->addText('');
         $table->addCell(2000,$tableStyle)->addText('');
         $table->addCell(5000,$tableStyle)->addText('Majelis', ['bold' => true], ['alignment' => 'center']);
         $table->addCell(5000,$tableStyle)->addText('Swadaya',  ['bold' => true],['alignment' => 'center']);
         $table->addCell(5000,$tableStyle)->addText('Majelis',  ['bold' => true],['alignment' => 'center']);
         $table->addCell(5000,$tableStyle)->addText('Swadaya',  ['bold' => true],['alignment' => 'center']);
     
       

         $no = 1;
         $anggaran = PemasukanPrimer::with('komisi','kode','pemasukanSekunder.pemasukanTersier','pemasukanSekunder')
             ->where('id_komisi', $id_komisi)
             ->where('tahun', +1)
             ->where('status','Pengeluaran')
             ->get();
         // $tes = $anggaran->kode;
         // dd($tes);

         
         $groupedAnggaran = [];
         
         foreach ($anggaran as $item) {
             $kode = optional($item->kode)->kode_anggaran;
             // dd($kode);
         
             // Jika nama kegiatan belum ada dalam array, tambahkan sebagai kunci
             if (!isset($groupedAnggaran[$kode])) {
                 $groupedAnggaran[$kode] = [
                     'nama_anggaran' => optional($item->kode)->nama_anggaran ?? '',
                     'kode_anggaran' => optional($item->kode)->kode_anggaran ?? '',
                     'nama_kegiatan' => optional($item)->nama_kegiatan ?? '',
                     'waktu' => $item->pemasukanSekunder['waktu'],
                     'rabgMajelis' => 0,
                     'rabgSwadaya' => 0,
                     'jumlahMajelis' => 0,
                     'jumlahSwadaya' => 0,
                 ];
             }
         
             // Tambahkan nilai berdasarkan asal dana dan jenis (rencana/realisasi) ke kunci yang sesuai
             if ($item->pemasukanSekunder['asal_dana'] == 'Majelis') {
                 $groupedAnggaran[$kode]['rabgMajelis'] = $item->pemasukanSekunder->rabg_perubahan;
                 if (!empty($item->pemasukanSekunder->pemasukanTersier)) {
                    $groupedAnggaran[$kode]['jumlahMajelis'] += $item->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $item->pemasukanSekunder->id)->sum('jumlah');
                 }
             } elseif ($item->pemasukanSekunder['asal_dana'] == 'Swadaya') {
                 $groupedAnggaran[$kode]['rabgSwadaya'] += $item->pemasukanSekunder['rabg_perubahan'];
                 if (!empty($item->pemasukanSekunder->pemasukanTersier)) {
                 $groupedAnggaran[$kode]['jumlahSwadaya'] += $item->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $item->pemasukanSekunder->id)->sum('jumlah');
                 }
             }
         }
         
         // Setelah mengelompokkan data, Anda dapat membangun tabel
         foreach ($groupedAnggaran as $kegiatan) {
             if (empty($kegiatan['nama_anggaran'])) {
                 $kegiatan['nama_anggaran'] = $kegiatan['nama_kegiatan'];
             }
             $table->addRow();
             $table->addCell(2000, $tableStyle)->addText($no,null,['alignment' => 'center']);
             $table->addCell(5000, $tableStyle)->addText($kegiatan['kode_anggaran'], null,['alignment' => 'center']);
             $table->addCell(8000, $tableStyle)->addText($kegiatan['nama_anggaran'], null,['alignment' => 'center']);
             $table->addCell(2000, $tableStyle)->addText($kegiatan['waktu'], null,['alignment' => 'center']);
         
             $table->addCell(2000, $tableStyle)->addText(number_format($kegiatan['rabgMajelis'], 0, ',', '.'), null, ['alignment' => 'center']);
             $table->addCell(2000, $tableStyle)->addText(number_format($kegiatan['rabgSwadaya'], 0, ',', '.'), null, ['alignment' => 'center']);
         
             $table->addCell(2000, $tableStyle)->addText(number_format($kegiatan['jumlahMajelis'], 0, ',', '.'), null, ['alignment' => 'center']);
             $table->addCell(2000, $tableStyle)->addText(number_format($kegiatan['jumlahSwadaya'], 0, ',', '.'), null, ['alignment' => 'center']);
         
             $no++;
         }
         $sub_no++;

          //Laporan Keuangan
          $section->addText('2.'.$number.'.'.$sub_no.' '.'Laporan Keuangan',$titleFont);
          $trans = PemasukanPrimer::with('komisi','kode','pemasukanSekunder.pemasukanTersier','pemasukanSekunder')
          ->where('id_komisi', $id_komisi)
          ->where('tahun', +1)
          ->where('id_MA',null)
          ->get();

       
          $table = $section->addTable();
          $table->addRow();
          $table->addCell(2000,$tableStyleTopBottom)->addText('Pemasukan', ['bold' => true], ['alignment' => 'center']);
          $table->addCell(2000,$tableStyleTopBottomRight)->addText('', ['alignment' => 'center']);
          $table->addCell(2000,$tableStyleTopBottom)->addText('Pengeluaran', ['bold' => true], ['alignment' => 'center']);
          $table->addCell(2000,$tableStyleTopBottomRight)->addText('');

          $table->addRow();
          $table->addCell(5000,$tableStyle)->addText('Uraian', ['bold' => true], ['alignment' => 'center']);
          $table->addCell(5000,$tableStyle)->addText('Jumlah',  ['bold' => true],['alignment' => 'center']);
          $table->addCell(5000,$tableStyle)->addText('Uraian',  ['bold' => true],['alignment' => 'center']);
          $table->addCell(5000,$tableStyle)->addText('Jumlah',  ['bold' => true],['alignment' => 'center']);

          // Inisialisasi variabel

          $uraian_pemasukan = [];
          $jumlah_pemasukan = [];
          $uraian_pengeluaran = [];
          $jumlah_pengeluaran = [];
          
          foreach ($trans as $trans_detail) {
              if ($trans_detail['status'] == 'Pemasukan') {
                  $uraian_pemasukan[] = $trans_detail['nama_kegiatan'];
                  $jumlah_pemasukan[] = $trans_detail->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $trans_detail->pemasukanSekunder->id)->sum('jumlah');
              } elseif ($trans_detail['status'] == 'Pengeluaran') {
                  $uraian_pengeluaran[] = $trans_detail['nama_kegiatan'];
                  $jumlah_pengeluaran[] = $trans_detail->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $trans_detail->pemasukanSekunder->id)->sum('jumlah');
              }
          }
          
          $maxCount = max(count($uraian_pemasukan), count($uraian_pengeluaran));
          
          for ($i = 0; $i < $maxCount; $i++) {
         
              $table->addRow();
              $table->addCell(2000, $tableStyle)->addText($uraian_pemasukan[$i] ?? '', ['alignment' => 'center']);
              
              $jumlahPemasukan = $jumlah_pemasukan[$i] ?? '';
              if (is_numeric($jumlahPemasukan)) {
                  $jumlahPemasukan = number_format($jumlahPemasukan, 0, ',', '.');
              }
              $table->addCell(2000, $tableStyle)->addText($jumlahPemasukan, null, ['alignment' => 'center']);
              
              $table->addCell(2000, $tableStyle)->addText($uraian_pengeluaran[$i] ?? '', ['alignment' => 'center']);
              
              $jumlahPengeluaran = $jumlah_pengeluaran[$i] ?? '';
              if (is_numeric($jumlahPengeluaran)) {
                  $jumlahPengeluaran = number_format($jumlahPengeluaran, 0, ',', '.');
              }
              $table->addCell(2000, $tableStyle)->addText($jumlahPengeluaran, null, ['alignment' => 'center']);
          }

     }
     $number++;
 }

 //  Bidang 3
  $section = $phpWord->addSection();
  $section->addText('3. Bidang III - PEMBINAAN WARGA GEREJA',$titleFont);
  $section->addText('TUGAS BIDANG', $titleFont);

  $bidang=Bidang::where('id',3)->get();

  foreach ($bidang as $tugasBidang) {
      $tugas = $tugasBidang->detail_tugas;
      $section->addText($tugas);
  }

  $versi = 1;

  foreach ($id_komisi_bidang3_list as $id_komisi) {

      $komisi=Komisi::where('id',$id_komisi)->get();

      foreach($komisi as $rowNamaKomisi){
          $section->addText('3' . '.' . $versi . ' ' . $rowNamaKomisi->nama_komisi, $titleFont);
          $like = $rowNamaKomisi->nama_komisi;

          $komisiA=Personalia::where('id_komisi',$id_komisi)->get();

          $sub_no=1;
          $section->addText('3.'.$versi.'.'.$sub_no.' '.'PERSONALIA TAHUN '.+1+1,$titleFont);
          

         foreach($komisiA as $personaliaBidang1Komisi){
          $jabatan = $personaliaBidang1Komisi['jabatan'];
          $nama = $personaliaBidang1Komisi['nama_personalia'];

              $section->addText($jabatan . ': ' . $nama);
              
         }
         $sub_no++;
         $section->addText('3.'.$versi.'.'.$sub_no.' '.'Rencana Anggaran '.$rowNamaKomisi->nama_komisi.' Tahun '.+1+1,$titleFont);

        //Rencana dan Realisasi

     
        
      //    dd($anggaran);

   
      $tableStyle = [
          'borderSize' => 6,
          'borderColor' => '000000',
          'cellMargin' => 80,
          
          ];
      
          $tableStyleTopBottom = [
              'borderTopSize' => 6,
              'borderLeftSize' => 6,
              'borderBottomSize' => 6,
              'borderColor' => '000000',
              'cellMargin' => 80,
              
          ];
          $tableStyleTopBottomRight = [
              'borderTopSize' => 6,
              'borderBottomSize' => 6,
              'borderRightSize' => 6,
              'borderColor' => '000000',
              'cellMargin' => 80,
              
          ];
      
      
          $table = $section->addTable();
          $table->addRow();
          $table->addCell(2000,$tableStyle)->addText('No', ['bold' => true], ['alignment' => 'center']);
          $table->addCell(5000,$tableStyle)->addText('Kode', ['bold' => true], ['alignment' => 'center']);
          $table->addCell(5000,$tableStyle)->addText('Nama Kegiatan', ['bold' => true], ['alignment' => 'center']);
          $table->addCell(2000,$tableStyle)->addText('Waktu', ['bold' => true], ['alignment' => 'center']);
          $table->addCell(2000,$tableStyleTopBottom)->addText('Rencana', ['bold' => true], ['alignment' => 'center']);
          $table->addCell(2000,$tableStyleTopBottomRight)->addText('', ['alignment' => 'center']);
          $table->addCell(2000,$tableStyleTopBottom)->addText('Realisasi', ['bold' => true], ['alignment' => 'center']);
          $table->addCell(2000,$tableStyleTopBottomRight)->addText('');
      
      
          // Menghapus border atas pada sel pertama (No)
          $table->addRow();
          $table->addCell(2000,$tableStyle)->addText('');
          $table->addCell(5000,$tableStyle)->addText('');
          $table->addCell(2000,$tableStyle)->addText('');
          $table->addCell(2000,$tableStyle)->addText('');
          $table->addCell(5000,$tableStyle)->addText('Majelis', ['bold' => true], ['alignment' => 'center']);
          $table->addCell(5000,$tableStyle)->addText('Swadaya',  ['bold' => true],['alignment' => 'center']);
          $table->addCell(5000,$tableStyle)->addText('Majelis',  ['bold' => true],['alignment' => 'center']);
          $table->addCell(5000,$tableStyle)->addText('Swadaya',  ['bold' => true],['alignment' => 'center']);
      
          

          $no = 1;
          $anggaran = PemasukanPrimer::with('komisi','kode','pemasukanSekunder.pemasukanTersier','pemasukanSekunder')
              ->where('id_komisi', $id_komisi)
              ->where('tahun', +1)
              ->where('status','Pengeluaran')
              ->get();
          // $tes = $anggaran->kode;
          // dd($tes);

          
          $groupedAnggaran = [];
          
          foreach ($anggaran as $item) {
              $kode = optional($item->kode)->kode_anggaran;
              // dd($kode);
          
              // Jika nama kegiatan belum ada dalam array, tambahkan sebagai kunci
              if (!isset($groupedAnggaran[$kode])) {
                  $groupedAnggaran[$kode] = [
                      'nama_anggaran' => optional($item->kode)->nama_anggaran ?? '',
                      'kode_anggaran' => optional($item->kode)->kode_anggaran ?? '',
                      'nama_kegiatan' => optional($item)->nama_kegiatan ?? '',
                      'waktu' => $item->pemasukanSekunder['waktu'],
                      'rabgMajelis' => 0,
                      'rabgSwadaya' => 0,
                      'jumlahMajelis' => 0,
                      'jumlahSwadaya' => 0,
                  ];
              }
              
          
              // Tambahkan nilai berdasarkan asal dana dan jenis (rencana/realisasi) ke kunci yang sesuai
              if ($item->pemasukanSekunder['asal_dana'] == 'Majelis') {
                 $groupedAnggaran[$kode]['rabgMajelis'] = $item->pemasukanSekunder->rabg_perubahan;
                 if (!empty($item->pemasukanSekunder->pemasukanTersier)) {
                     $groupedAnggaran[$kode]['jumlahMajelis'] += $item->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $item->pemasukanSekunder->id)->sum('jumlah');
                 }
             } elseif ($item->pemasukanSekunder['asal_dana'] == 'Swadaya') {
                 $groupedAnggaran[$kode]['rabgSwadaya'] += $item->pemasukanSekunder['rabg_perubahan'];
                 if (!empty($item->pemasukanSekunder->pemasukanTersier)) {
                     $groupedAnggaran[$kode]['jumlahSwadaya'] += $item->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $item->pemasukanSekunder->id)->sum('jumlah');
                 }
             }
          }
          
          // Setelah mengelompokkan data, Anda dapat membangun tabel
          foreach ($groupedAnggaran as $kegiatan) {
              if (empty($kegiatan['nama_anggaran'])) {
                  $kegiatan['nama_anggaran'] = $kegiatan['nama_kegiatan'];
              }
              $table->addRow();
              $table->addCell(2000, $tableStyle)->addText($no,null,['alignment' => 'center']);
              $table->addCell(5000, $tableStyle)->addText($kegiatan['kode_anggaran'], null,['alignment' => 'center']);
              $table->addCell(8000, $tableStyle)->addText($kegiatan['nama_anggaran'], null,['alignment' => 'center']);
              $table->addCell(2000, $tableStyle)->addText($kegiatan['waktu'], null,['alignment' => 'center']);
          
              $table->addCell(2000, $tableStyle)->addText(number_format($kegiatan['rabgMajelis'], 0, ',', '.'), null, ['alignment' => 'center']);
              $table->addCell(2000, $tableStyle)->addText(number_format($kegiatan['rabgSwadaya'], 0, ',', '.'), null, ['alignment' => 'center']);
          
              $table->addCell(2000, $tableStyle)->addText(number_format($kegiatan['jumlahMajelis'], 0, ',', '.'), null, ['alignment' => 'center']);
              $table->addCell(2000, $tableStyle)->addText(number_format($kegiatan['jumlahSwadaya'], 0, ',', '.'), null, ['alignment' => 'center']);
          
              $no++;
          }
          $sub_no++;

            //EVALUASI
         $section->addText('3.'.$versi.'.'.$sub_no.' '.'Evaluasi Umum',$titleFont);
         $evaluasi=Evaluasi::where('id_komisi',$id_komisi)
         ->where('tahun',+1)
         ->get();
         
         foreach($evaluasi as $row_evaluasi){
             $evaluasi = $row_evaluasi['hasil_evaluasi'];
             $evaluasi = nl2br($evaluasi); // Mengubah karakter baris baru menjadi tag <br>
             
             $html = Html::addHtml($section, "<p>{$evaluasi}</p>");
         }
         
         $sub_no++;


           //Laporan Keuangan
           $section->addText('3.'.$versi.'.'.$sub_no.' '.'Laporan Keuangan',$titleFont);
           $trans = PemasukanPrimer::with('komisi','kode','pemasukanSekunder.pemasukanTersier','pemasukanSekunder')
           ->where('id_komisi', $id_komisi)
           ->where('tahun', +1)
           ->where('id_MA',null)
           ->get();

        
           $table = $section->addTable();
           $table->addRow();
           $table->addCell(2000,$tableStyleTopBottom)->addText('Pemasukan', ['bold' => true], ['alignment' => 'center']);
           $table->addCell(2000,$tableStyleTopBottomRight)->addText('', ['alignment' => 'center']);
           $table->addCell(2000,$tableStyleTopBottom)->addText('Pengeluaran', ['bold' => true], ['alignment' => 'center']);
           $table->addCell(2000,$tableStyleTopBottomRight)->addText('');

           $table->addRow();
           $table->addCell(5000,$tableStyle)->addText('Uraian', ['bold' => true], ['alignment' => 'center']);
           $table->addCell(5000,$tableStyle)->addText('Jumlah',  ['bold' => true],['alignment' => 'center']);
           $table->addCell(5000,$tableStyle)->addText('Uraian',  ['bold' => true],['alignment' => 'center']);
           $table->addCell(5000,$tableStyle)->addText('Jumlah',  ['bold' => true],['alignment' => 'center']);

           // Inisialisasi variabel

           $uraian_pemasukan = [];
           $jumlah_pemasukan = [];
           $uraian_pengeluaran = [];
           $jumlah_pengeluaran = [];
           
           foreach ($trans as $trans_detail) {
               if ($trans_detail['status'] == 'Pemasukan') {
                   $uraian_pemasukan[] = $trans_detail['nama_kegiatan'];
                   $jumlah_pemasukan[] = $trans_detail->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $trans_detail->pemasukanSekunder->id)->sum('jumlah');
               } elseif ($trans_detail['status'] == 'Pengeluaran') {
                   $uraian_pengeluaran[] = $trans_detail['nama_kegiatan'];
                   $jumlah_pengeluaran[] = $trans_detail->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $trans_detail->pemasukanSekunder->id)->sum('jumlah');
               }
           }
           
           $maxCount = max(count($uraian_pemasukan), count($uraian_pengeluaran));
           
           for ($i = 0; $i < $maxCount; $i++) {
          
               $table->addRow();
               $table->addCell(2000, $tableStyle)->addText($uraian_pemasukan[$i] ?? '', ['alignment' => 'center']);
               
               $jumlahPemasukan = $jumlah_pemasukan[$i] ?? '';
               if (is_numeric($jumlahPemasukan)) {
                   $jumlahPemasukan = number_format($jumlahPemasukan, 0, ',', '.');
               }
               $table->addCell(2000, $tableStyle)->addText($jumlahPemasukan, null, ['alignment' => 'center']);
               
               $table->addCell(2000, $tableStyle)->addText($uraian_pengeluaran[$i] ?? '', ['alignment' => 'center']);
               
               $jumlahPengeluaran = $jumlah_pengeluaran[$i] ?? '';
               if (is_numeric($jumlahPengeluaran)) {
                   $jumlahPengeluaran = number_format($jumlahPengeluaran, 0, ',', '.');
               }
               $table->addCell(2000, $tableStyle)->addText($jumlahPengeluaran, null, ['alignment' => 'center']);
           }

      }
      $number++;
  }

    //Bidang 4
    $section = $phpWord->addSection();
    $section->addText('4. Bidang IV - PENATALAYANAN',$titleFont);
    $section->addText('TUGAS BIDANG', $titleFont);

    $bidang=Bidang::where('id',4)->get();

    foreach ($bidang as $tugasBidang) {
        $tugas = $tugasBidang->detail_tugas;
        $section->addText($tugas);
    }

    $format = 1;

    foreach ($id_komisi_bidang4_list as $id_komisi) {

        $komisi=Komisi::where('id',$id_komisi)->get();

        foreach($komisi as $rowNamaKomisi){
            $section->addText('4' . '.' . $format . ' ' . $rowNamaKomisi->nama_komisi, $titleFont);
            $like = $rowNamaKomisi->nama_komisi;

            $komisiA=Personalia::where('id_komisi',$id_komisi)->get();

            $sub_no=1;
            $section->addText('4.'.$format.'.'.$sub_no.' '.'PERSONALIA TAHUN '.+1+1,$titleFont);
            

           foreach($komisiA as $personaliaBidang1Komisi){
            $jabatan = $personaliaBidang1Komisi['jabatan'];
            $nama = $personaliaBidang1Komisi['nama_personalia'];

                $section->addText($jabatan . ': ' . $nama);
                
           }
           $sub_no++;
           $section->addText('4.'.$format.'.'.$sub_no.' '.'Rencana Anggaran '.$rowNamaKomisi->nama_komisi.' Tahun '.+1+1,$titleFont);

          //Rencana dan Realisasi

       
          
        //    dd($anggaran);

     
        $tableStyle = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
            
            ];
        
            $tableStyleTopBottom = [
                'borderTopSize' => 6,
                'borderLeftSize' => 6,
                'borderBottomSize' => 6,
                'borderColor' => '000000',
                'cellMargin' => 80,
                
            ];
            $tableStyleTopBottomRight = [
                'borderTopSize' => 6,
                'borderBottomSize' => 6,
                'borderRightSize' => 6,
                'borderColor' => '000000',
                'cellMargin' => 80,
                
            ];
        
        
            $table = $section->addTable();
            $table->addRow();
            $table->addCell(2000,$tableStyle)->addText('No', ['bold' => true], ['alignment' => 'center']);
            $table->addCell(5000,$tableStyle)->addText('Kode', ['bold' => true], ['alignment' => 'center']);
            $table->addCell(5000,$tableStyle)->addText('Nama Kegiatan', ['bold' => true], ['alignment' => 'center']);
            $table->addCell(2000,$tableStyle)->addText('Waktu', ['bold' => true], ['alignment' => 'center']);
            $table->addCell(2000,$tableStyleTopBottom)->addText('Rencana', ['bold' => true], ['alignment' => 'center']);
            $table->addCell(2000,$tableStyleTopBottomRight)->addText('', ['alignment' => 'center']);
            $table->addCell(2000,$tableStyleTopBottom)->addText('Realisasi', ['bold' => true], ['alignment' => 'center']);
            $table->addCell(2000,$tableStyleTopBottomRight)->addText('');
        
        
            // Menghapus border atas pada sel pertama (No)
            $table->addRow();
            $table->addCell(2000,$tableStyle)->addText('');
            $table->addCell(5000,$tableStyle)->addText('');
            $table->addCell(2000,$tableStyle)->addText('');
            $table->addCell(2000,$tableStyle)->addText('');
            $table->addCell(5000,$tableStyle)->addText('Majelis', ['bold' => true], ['alignment' => 'center']);
            $table->addCell(5000,$tableStyle)->addText('Swadaya',  ['bold' => true],['alignment' => 'center']);
            $table->addCell(5000,$tableStyle)->addText('Majelis',  ['bold' => true],['alignment' => 'center']);
            $table->addCell(5000,$tableStyle)->addText('Swadaya',  ['bold' => true],['alignment' => 'center']);
        
            

            $no = 1;
            $anggaran = PemasukanPrimer::with('komisi','kode','pemasukanSekunder.pemasukanTersier','pemasukanSekunder')
                ->where('id_komisi', $id_komisi)
                ->where('tahun', +1)
                ->where('status','Pengeluaran')
                ->get();
            // $tes = $anggaran->kode;
            // dd($tes);

            
            $groupedAnggaran = [];
            
            foreach ($anggaran as $item) {
                $kode = optional($item->kode)->kode_anggaran;
                // dd($kode);
            
                // Jika nama kegiatan belum ada dalam array, tambahkan sebagai kunci
                if (!isset($groupedAnggaran[$kode])) {
                    $groupedAnggaran[$kode] = [
                        'nama_anggaran' => optional($item->kode)->nama_anggaran ?? '',
                        'kode_anggaran' => optional($item->kode)->kode_anggaran ?? '',
                        'nama_kegiatan' => optional($item)->nama_kegiatan ?? '',
                        'waktu' => $item->pemasukanSekunder['waktu'],
                        'rabgMajelis' => 0,
                        'rabgSwadaya' => 0,
                        'jumlahMajelis' => 0,
                        'jumlahSwadaya' => 0,
                    ];
                }
            
                // Tambahkan nilai berdasarkan asal dana dan jenis (rencana/realisasi) ke kunci yang sesuai
                if ($item->pemasukanSekunder['asal_dana'] == 'Majelis') {
                 $groupedAnggaran[$kode]['rabgMajelis'] = $item->pemasukanSekunder->rabg_perubahan;
                 if (!empty($item->pemasukanSekunder->pemasukanTersier)) {
                     $groupedAnggaran[$kode]['jumlahMajelis'] += $item->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $item->pemasukanSekunder->id)->sum('jumlah');
                 }
                 } elseif ($item->pemasukanSekunder['asal_dana'] == 'Swadaya') {
                     $groupedAnggaran[$kode]['rabgSwadaya'] += $item->pemasukanSekunder['rabg_perubahan'];
                     if (!empty($item->pemasukanSekunder->pemasukanTersier)) {
                         $groupedAnggaran[$kode]['jumlahSwadaya'] += $item->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $item->pemasukanSekunder->id)->sum('jumlah');
                     }
                 }
            }
            
            // Setelah mengelompokkan data, Anda dapat membangun tabel
            foreach ($groupedAnggaran as $kegiatan) {
                if (empty($kegiatan['nama_anggaran'])) {
                    $kegiatan['nama_anggaran'] = $kegiatan['nama_kegiatan'];
                }
                $table->addRow();
                $table->addCell(2000, $tableStyle)->addText($no,null,['alignment' => 'center']);
                $table->addCell(5000, $tableStyle)->addText($kegiatan['kode_anggaran'], null,['alignment' => 'center']);
                $table->addCell(8000, $tableStyle)->addText($kegiatan['nama_anggaran'], null,['alignment' => 'center']);
                $table->addCell(2000, $tableStyle)->addText($kegiatan['waktu'], null,['alignment' => 'center']);
            
                $table->addCell(2000, $tableStyle)->addText(number_format($kegiatan['rabgMajelis'], 0, ',', '.'), null, ['alignment' => 'center']);
                $table->addCell(2000, $tableStyle)->addText(number_format($kegiatan['rabgSwadaya'], 0, ',', '.'), null, ['alignment' => 'center']);
            
                $table->addCell(2000, $tableStyle)->addText(number_format($kegiatan['jumlahMajelis'], 0, ',', '.'), null, ['alignment' => 'center']);
                $table->addCell(2000, $tableStyle)->addText(number_format($kegiatan['jumlahSwadaya'], 0, ',', '.'), null, ['alignment' => 'center']);
            
                $no++;
            }
            $sub_no++;

              //EVALUASI
           $section->addText('4.'.$format.'.'.$sub_no.' '.'Evaluasi Umum',$titleFont);
           $evaluasi=Evaluasi::where('id_komisi',$id_komisi)
           ->where('tahun',+1)
           ->get();
           
           foreach($evaluasi as $row_evaluasi){
               $evaluasi = $row_evaluasi['hasil_evaluasi'];
               $evaluasi = nl2br($evaluasi); // Mengubah karakter baris baru menjadi tag <br>
               
               $html = Html::addHtml($section, "<p>{$evaluasi}</p>");
           }
           
           $sub_no++;


             //Laporan Keuangan
             $section->addText('4.'.$format.'.'.$sub_no.' '.'Laporan Keuangan',$titleFont);
             $trans = PemasukanPrimer::with('komisi','kode','pemasukanSekunder.pemasukanTersier','pemasukanSekunder')
             ->where('id_komisi', $id_komisi)
             ->where('tahun', +1)
             ->where('id_MA',null)
             ->get();

          
             $table = $section->addTable();
             $table->addRow();
             $table->addCell(2000,$tableStyleTopBottom)->addText('Pemasukan', ['bold' => true], ['alignment' => 'center']);
             $table->addCell(2000,$tableStyleTopBottomRight)->addText('', ['alignment' => 'center']);
             $table->addCell(2000,$tableStyleTopBottom)->addText('Pengeluaran', ['bold' => true], ['alignment' => 'center']);
             $table->addCell(2000,$tableStyleTopBottomRight)->addText('');

             $table->addRow();
             $table->addCell(5000,$tableStyle)->addText('Uraian', ['bold' => true], ['alignment' => 'center']);
             $table->addCell(5000,$tableStyle)->addText('Jumlah',  ['bold' => true],['alignment' => 'center']);
             $table->addCell(5000,$tableStyle)->addText('Uraian',  ['bold' => true],['alignment' => 'center']);
             $table->addCell(5000,$tableStyle)->addText('Jumlah',  ['bold' => true],['alignment' => 'center']);

             // Inisialisasi variabel

             $uraian_pemasukan = [];
             $jumlah_pemasukan = [];
             $uraian_pengeluaran = [];
             $jumlah_pengeluaran = [];
             
             foreach ($trans as $trans_detail) {
                 if ($trans_detail['status'] == 'Pemasukan') {
                     $uraian_pemasukan[] = $trans_detail['nama_kegiatan'];
                     $jumlah_pemasukan[] = $trans_detail->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $trans_detail->pemasukanSekunder->id)->sum('jumlah');
                 } elseif ($trans_detail['status'] == 'Pengeluaran') {
                     $uraian_pengeluaran[] = $trans_detail['nama_kegiatan'];
                     $jumlah_pengeluaran[] = $trans_detail->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $trans_detail->pemasukanSekunder->id)->sum('jumlah');
                 }
             }
             
             $maxCount = max(count($uraian_pemasukan), count($uraian_pengeluaran));
             
             for ($i = 0; $i < $maxCount; $i++) {
            
                 $table->addRow();
                 $table->addCell(2000, $tableStyle)->addText($uraian_pemasukan[$i] ?? '', ['alignment' => 'center']);
                 
                 $jumlahPemasukan = $jumlah_pemasukan[$i] ?? '';
                 if (is_numeric($jumlahPemasukan)) {
                     $jumlahPemasukan = number_format($jumlahPemasukan, 0, ',', '.');
                 }
                 $table->addCell(2000, $tableStyle)->addText($jumlahPemasukan, null, ['alignment' => 'center']);
                 
                 $table->addCell(2000, $tableStyle)->addText($uraian_pengeluaran[$i] ?? '', ['alignment' => 'center']);
                 
                 $jumlahPengeluaran = $jumlah_pengeluaran[$i] ?? '';
                 if (is_numeric($jumlahPengeluaran)) {
                     $jumlahPengeluaran = number_format($jumlahPengeluaran, 0, ',', '.');
                 }
                 $table->addCell(2000, $tableStyle)->addText($jumlahPengeluaran, null, ['alignment' => 'center']);
             }

        }
        $number++;
    }

     
  }
?>