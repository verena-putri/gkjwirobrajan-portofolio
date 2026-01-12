<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\LineSpacing;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Style\Table;
use PhpOffice\PhpWord\Style\Paragraph;
use PhpOffice\PhpWord\Style\Font;
use PhpOffice\PhpWord\Element\Section;
use PhpOffice\PhpWord\Shared\Html;
use PhpOffice\PhpWord\Settings;
use App\Models\Bidang;
use App\Models\Personalia;
use App\Models\Komisi;
use App\Models\Pemasukan;
use App\Models\Evaluasi;
use App\Models\Anggaran;
use App\Models\Kode;
use App\Models\Golongan;
use App\Models\Pepanthan;
use App\Models\PepanthanEvaluasi;
use App\Models\PepanthanPersonalia;
use App\Models\PepanthanRencanaRealisasi;
use App\Models\RencanaRealisasi;
use App\Models\PemasukanPrimer;
use App\Models\PemasukanSekunder;
use App\Models\PemasukanTersier;
use App\Http\Controllers\Bidang2Controller;




class LaporanController extends Controller
{
    public function downloadLaporan($tahun_laporan)
    {
        // dd($tahun_laporan);
        $phpWord = new PhpWord();
        Settings::setOutputEscapingEnabled(true);
        //Halaman Bab 1
        
        $phpWord->setDefaultFontName('Calibri');
        $phpWord->setDefaultFontSize(10);

        $section = $phpWord->addSection();

        //untuk style bold
        $titleFont = new Font();
        $titleFont->setBold(true);
        // $titleFont->setFontFamily('Calibri');
        $titleFont->setSize(10);

    

        // Membuat objek ParagraphStyle untuk paragraf dengan jarak bawah
        $paragraphStyle = new Paragraph();
        $paragraphStyle->setSpaceAfter(100);

        //UNTUK MEMBUAT TULISAN DI TENGAH
        $titleParagraphStyle = new Paragraph();
        $titleParagraphStyle->setAlignment('center');

        // Membuat objek Font untuk teks dengan ukuran huruf 25px
        $customFont = new Font();
        $customFont->setSize(10);
 
        
        // $customFont->setFontFamily('Calibri');

        // Menambahkan paragraf
        $section->addText(('BAB.I'),$titleFont,$titleParagraphStyle,$customFont );
        $section->addText(('REALISASI KEGIATAN '),$titleFont,$titleParagraphStyle,$customFont);
        $section->addText(('TAHUN '.$tahun_laporan),$titleFont,$titleParagraphStyle,$customFont);

        // Menambahkan paragraf
        $section->addText(('1. LANDASAN PROGRAM KERJA'),$titleFont);
        $section->addText(('2. PERSONALIA KEMAJELISAN TAHUN '.$tahun_laporan),$titleFont);
        $section->addText(('2.1 MAJELIS PENGURUS HARIAN '.$tahun_laporan),$titleFont);
        
        $personalia=Personalia::where('id_komisi', 63)->get();

        foreach ($personalia as $personaliaItem) {
            $jabatan = $personaliaItem->jabatan;
            $nama = $personaliaItem->nama_personalia;

            $section->addText($jabatan . ': ' . $nama);
            
        }


        //KETUA BIDANG
        $section->addText('KETUA BIDANG',$titleFont);
        $personalia=Personalia::where('id_komisi', 64)->get();

        foreach ($personalia as $personaliaItem) {
            $jabatan = $personaliaItem->jabatan;
            $nama = $personaliaItem->nama_personalia;

            $section->addText($jabatan . ': ' . $nama);
            
        }

         //MAJELIS PENDAMPING KOMISI
         $section->addText('2.2 MAJELIS PENDAMPING KOMISI'.$tahun_laporan,$titleFont);
         $personalia=Personalia::where('id_komisi', 65)->get();
 
         foreach ($personalia as $personaliaItem) {
             $jabatan = $personaliaItem->jabatan;
             $nama = $personaliaItem->nama_personalia;
 
             $section->addText($jabatan . ': ' . $nama);
             
         }

        //BAB 2
        $section = $phpWord->addSection();
        $section->addText(('BAB.II'),$titleFont,$titleParagraphStyle,$customFont);
        $section->addText(('REALISASI KEGIATAN KOMISI DAN BEBADAN TAHUN ').$tahun_laporan,$titleFont,$titleParagraphStyle,$customFont);
        $id_komisi_bidang1_list = [7, 28, 29,30,31,32];
        $id_komisi_bidang2_list = [33, 34, 35,36,37,38];
        $id_komisi_bidang3_list = [39,40,41,42,43];
        $id_komisi_bidang4_list = [44,45,46];
        $id_komisi_bidang5_list = [47];
        // $id_pepanthan_list      = [];
  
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

                $section->addText('VISI MISI', $titleFont);

                $komisi=Komisi::where('id',$id_komisi)->get();
          
                 foreach ($komisi as $tugas_komisi) {
                     $tugas = $tugas_komisi->visi_misi;
                     $section->addText($tugas);
                 }
         

                $sub_no=1;
                $section->addText('1.'.$nomor.'.'.$sub_no.' '.'PERSONALIA TAHUN '.$tahun_laporan,$titleFont);
                
    
               foreach($komisiA as $personaliaBidang1Komisi){
                $jabatan = $personaliaBidang1Komisi['jabatan'];
                $nama = $personaliaBidang1Komisi['nama_personalia'];
                    $section->addText($jabatan . ': ' . $nama);
               }
               $sub_no++;


               $section->addText('1.'.$nomor.'.'.$sub_no.' '.'Rencana Anggaran dan Realisasi '.$rowNamaKomisi->nama_komisi.' Tahun '.$tahun_laporan,$titleFont);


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
                    ->where('tahun', $tahun_laporan)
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
                
                //EVALUASI
                $section->addText('1.'.$nomor.'.'.$sub_no.' '.'Evaluasi Umum',$titleFont);
                $evaluasi=Evaluasi::where('id_komisi',$id_komisi)
                ->where('tahun',$tahun_laporan)
                ->get();
                
                foreach($evaluasi as $row_evaluasi){
                    $evaluasi = $row_evaluasi['hasil_evaluasi'];
                    $evaluasi = nl2br($evaluasi); // Mengubah karakter baris baru menjadi tag <br>
                    
                    $html = Html::addHtml($section, "<p>{$evaluasi}</p>");
                }
                
                $sub_no++;

                //Laporan Keuangan
                $section->addText('1.'.$nomor.'.'.$sub_no.' '.'Laporan Keuangan',$titleFont);
                $trans = PemasukanPrimer::with('komisi','kode','pemasukanSekunder.pemasukanTersier','pemasukanSekunder')
                ->where('id_komisi', $id_komisi)
                ->where('tahun', $tahun_laporan)
                ->where('id_MA',null)
                ->get();

                // dd($trans);



                

                // dd($trans);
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
                $section->addText('2.'.$number.'.'.$sub_no.' '.'PERSONALIA TAHUN '.$tahun_laporan,$titleFont);
                
    
               foreach($komisiA as $personaliaBidang1Komisi){
                $jabatan = $personaliaBidang1Komisi['jabatan'];
                $nama = $personaliaBidang1Komisi['nama_personalia'];
    
                    $section->addText($jabatan . ': ' . $nama);
                    
               }
               $sub_no++;
               $section->addText('2.'.$number.'.'.$sub_no.' '.'Rencana Anggaran '.$rowNamaKomisi->nama_komisi.' Tahun '.$tahun_laporan,$titleFont);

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
            
                  //EVALUASI
                  $section->addText('2.'.$number.'.'.$sub_no.' '.'Evaluasi Umum',$titleFont);
                  $evaluasi=Evaluasi::where('id_komisi',$id_komisi)
                  ->where('tahun',$tahun_laporan)
                  ->get();
                  
                  foreach($evaluasi as $row_evaluasi){
                      $evaluasi = $row_evaluasi['hasil_evaluasi'];
                      $evaluasi = nl2br($evaluasi); // Mengubah karakter baris baru menjadi tag <br>
                      
                      $html = Html::addHtml($section, "<p>{$evaluasi}</p>");
                  }
                  
                  $sub_no++;
  
                

                $no = 1;
                $anggaran = PemasukanPrimer::with('komisi','kode','pemasukanSekunder.pemasukanTersier','pemasukanSekunder')
                    ->where('id_komisi', $id_komisi)
                    ->where('tahun', $tahun_laporan)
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
                        $groupedAnggaran[$kode]['jumlahMajelis'] += $item->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $item->pemasukanSekunder->id)->sum('jumlah');
                    } elseif ($item->pemasukanSekunder['asal_dana'] == 'Swadaya') {
                        $groupedAnggaran[$kode]['rabgSwadaya'] += $item->pemasukanSekunder['rabg_perubahan'];
                        $groupedAnggaran[$kode]['jumlahSwadaya'] += $item->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $item->pemasukanSekunder->id)->sum('jumlah');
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
                 ->where('tahun', $tahun_laporan)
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
                 $section->addText('3.'.$versi.'.'.$sub_no.' '.'PERSONALIA TAHUN '.$tahun_laporan,$titleFont);
                 
     
                foreach($komisiA as $personaliaBidang1Komisi){
                 $jabatan = $personaliaBidang1Komisi['jabatan'];
                 $nama = $personaliaBidang1Komisi['nama_personalia'];
     
                     $section->addText($jabatan . ': ' . $nama);
                     
                }
                $sub_no++;
                $section->addText('3.'.$versi.'.'.$sub_no.' '.'Rencana Anggaran '.$rowNamaKomisi->nama_komisi.' Tahun '.$tahun_laporan,$titleFont);
 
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
                     ->where('tahun', $tahun_laporan)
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
                ->where('tahun',$tahun_laporan)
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
                  ->where('tahun', $tahun_laporan)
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
                   $section->addText('4.'.$format.'.'.$sub_no.' '.'PERSONALIA TAHUN '.$tahun_laporan,$titleFont);
                   
       
                  foreach($komisiA as $personaliaBidang1Komisi){
                   $jabatan = $personaliaBidang1Komisi['jabatan'];
                   $nama = $personaliaBidang1Komisi['nama_personalia'];
       
                       $section->addText($jabatan . ': ' . $nama);
                       
                  }
                  $sub_no++;
                  $section->addText('4.'.$format.'.'.$sub_no.' '.'Rencana Anggaran '.$rowNamaKomisi->nama_komisi.' Tahun '.$tahun_laporan,$titleFont);
   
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
                       ->where('tahun', $tahun_laporan)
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
                  ->where('tahun',$tahun_laporan)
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
                    ->where('tahun', $tahun_laporan)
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

             //Bidang 5
         $section = $phpWord->addSection();
         $section->addText('5. Bidang IV - PENATALAYANAN',$titleFont);
         $section->addText('TUGAS BIDANG', $titleFont);
 
         $bidang=Bidang::where('id',5)->get();
  
         foreach ($bidang as $tugasBidang) {
             $tugas = $tugasBidang->detail_tugas;
             $section->addText($tugas);
         }
 
         $kategori = 1;
 
         foreach ($id_komisi_bidang5_list as $id_komisi) {
 
             $komisi=Komisi::where('id',$id_komisi)->get();
   
             foreach($komisi as $rowNamaKomisi){
                 $section->addText('5' . '.' . $kategori . ' ' . $rowNamaKomisi->nama_komisi, $titleFont);
                 $like = $rowNamaKomisi->nama_komisi;
 
                 $komisiA=Personalia::where('id_komisi',$id_komisi)->get();
 
                 $sub_no=1;
                 $section->addText('5.'.$kategori.'.'.$sub_no.' '.'PERSONALIA TAHUN '.$tahun_laporan,$titleFont);
                 
     
                foreach($komisiA as $personaliaBidang1Komisi){
                 $jabatan = $personaliaBidang1Komisi['jabatan'];
                 $nama = $personaliaBidang1Komisi['nama_personalia'];
     
                     $section->addText($jabatan . ': ' . $nama);
                     
                }
                $sub_no++;
                $section->addText('5.'.$kategori.'.'.$sub_no.' '.'Rencana Anggaran '.$rowNamaKomisi->nama_komisi.' Tahun '.$tahun_laporan,$titleFont);
 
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
                     ->where('tahun', $tahun_laporan)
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
                         $groupedAnggaran[$kode]['jumlahMajelis'] += $item->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $item->pemasukanSekunder->id)->sum('jumlah');;
                     } elseif ($item->pemasukanSekunder['asal_dana'] == 'Swadaya') {
                         $groupedAnggaran[$kode]['rabgSwadaya'] += $item->pemasukanSekunder['rabg_perubahan'];
                         $groupedAnggaran[$kode]['jumlahSwadaya'] += $item->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $item->pemasukanSekunder->id)->sum('jumlah');;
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
                $section->addText('5.'.$kategori.'.'.$sub_no.' '.'Evaluasi Umum',$titleFont);
                $evaluasi=Evaluasi::where('id_komisi',$id_komisi)
                ->where('tahun',$tahun_laporan)
                ->get();
                
                foreach($evaluasi as $row_evaluasi){
                    $evaluasi = $row_evaluasi['hasil_evaluasi'];
                    $evaluasi = nl2br($evaluasi); // Mengubah karakter baris baru menjadi tag <br>
                    
                    $html = Html::addHtml($section, "<p>{$evaluasi}</p>");
                }
                
                $sub_no++;

 
                  //Laporan Keuangan
                  $section->addText('5.'.$kategori.'.'.$sub_no.' '.'Laporan Keuangan',$titleFont);
                  $trans = PemasukanPrimer::with('komisi','kode','pemasukanSekunder.pemasukanTersier','pemasukanSekunder')
                  ->where('id_komisi', $id_komisi)
                  ->where('tahun', $tahun_laporan)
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
             $kategori++;
         }

         $section = $phpWord->addSection();
         $section->addText(('BAB.III'),$titleFont,$titleParagraphStyle,$customFont);
         $section->addText(('REALISASI KEGIATAN PEPANTHAN DAN WILAYAH TAHUN ').$tahun_laporan,$titleFont,$titleParagraphStyle,$customFont);
         $id_komisi_bidang6_list = [77];
         $id_komisi_bidang7_list = [50,51,52,53,54,55,56,57,58,59,60,61,62];

         $section->addText('3.1 PEPANTHAN',$titleFont);
         $section->addText('TUGAS Pepanthan', $titleFont);
 
         $bidang=Bidang::where('id',24)->get();
  
         foreach ($bidang as $tugasBidang) {
             $tugas = $tugasBidang->detail_tugas;
             $section->addText($tugas);
         }
 
         $numbering = 1;
 
        foreach ($id_komisi_bidang6_list as $id_komisi) {
 
             $komisi=Komisi::where('id',$id_komisi)->get();
   
            foreach($komisi as $rowNamaKomisi){
                 $section->addText('3' . '.' . $numbering . ' ' . $rowNamaKomisi->nama_komisi, $titleFont);
                 $like = $rowNamaKomisi->nama_komisi;
 
                 $komisiA=Personalia::where('id_komisi',$id_komisi)->get();
 
                 $sub_no=1;
                 $section->addText('3.'.$numbering.'.'.$sub_no.' '.'PERSONALIA TAHUN '.$tahun_laporan,$titleFont);
                 
     
                foreach($komisiA as $personaliaBidang1Komisi){
                 $jabatan = $personaliaBidang1Komisi['jabatan'];
                 $nama = $personaliaBidang1Komisi['nama_personalia'];
     
                     $section->addText($jabatan . ': ' . $nama);
                     
                }
                $sub_no++;
            }
        }
        $section = $phpWord->addSection();
        $section->addText(('BAB.IV'),$titleFont,$titleParagraphStyle,$customFont);
        $section->addText(('LAPORAN BENDAHARA GEREJA ').$tahun_laporan,$titleFont,$titleParagraphStyle,$customFont);
        $section->addText(('DAN RENCANA APBG ').$tahun_laporan+1,$titleFont,$titleParagraphStyle,$customFont);
        $section->addText('1. Mekanisme Pencatatan dan Pelaporan',$titleFont);
        $section->addText('2. APBG '.$tahun_laporan.' dan Realisasi '.$tahun_laporan,$titleFont);
        $section->addText('Realisasi Pemasukan',$titleFont);

        $table = $section->addTable();
        $table->addRow();
        $table->addCell(2000,$tableStyle)->addText('Kode', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('Mata Anggaran', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('Pencapaian', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(2000,$tableStyle)->addText('RABG', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(2000,$tableStyle)->addText('% Realisasi', ['bold' => true], ['alignment' => 'center']);

        $golongan = Golongan::where('detail_status', 'pemasukan')->get();
        $golonganIds = $golongan->pluck('id'); 
        
        $datas = PemasukanPrimer::with('komisi', 'kode', 'pemasukanSekunder.pemasukanTersier', 'pemasukanSekunder', 'kode.golongan')
            ->whereHas('pemasukanSekunder', function ($query) {
                $query->where('asal_dana', 'Majelis');
            })
            ->whereHas('kode', function ($query) use ($golonganIds) {
                $query->whereIn('id_golongan', $golonganIds);
            })
            ->where('tahun',$tahun_laporan)
            ->get();
        
        // dd($datas);
        $totalsByGolongan = [];
        $totalsRABGByGolongan = [];

        foreach ($datas as $row) {
            $total = 0;
            $rabg_perubahan_total = 0; 
            if ($row->pemasukanSekunder && $row->pemasukanSekunder->pemasukanTersier) {
                $total = $row->pemasukanSekunder->pemasukanTersier
                    ->where('id_pemasukan_sekunder', $row->pemasukanSekunder->id)
                    ->sum('jumlah');
            }
            if ($row->pemasukanSekunder && $row->pemasukanSekunder->rabg_perubahan) {
                $totalRABG = $row->pemasukanSekunder->rabg_perubahan;
            } else {
                $totalRABG = 0; 
            }
        
            $idGolongan = $row->kode->id_golongan;
            if (!isset($totalsByGolongan[$idGolongan])) {
                $totalsByGolongan[$idGolongan] = 0;
            }
            if (!isset($totalsRABGByGolongan[$idGolongan])) {
                $totalsRABGByGolongan[$idGolongan] = 0; // Inisialisasi total RABG jika belum ada
            }
            $totalsByGolongan[$idGolongan] += $total;
            $totalsRABGByGolongan[$idGolongan] += $totalRABG;

        }
        
        // dd($totalsRABGByGolongan);
   

        $table->addRow();
    
        $table->addCell(5000,$tableStyle)->addText('Masuk', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('Pemasukan',  ['bold' => true],['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('golongan',  ['bold' => true],['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('rabg',  ['bold' => true],['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('realisasi',  ['bold' => true],['alignment' => 'center']);

        // dd($golongan);

        foreach($golongan as $gol) {
            $table->addRow();
            $table->addCell(2000, $tableStyle)->addText($gol->nama_golongan, ['bold' => true], ['alignment' => 'center']);
            $table->addCell(5000, $tableStyle)->addText($gol->status_golongan, ['bold' => true], ['alignment' => 'center']);
            $totalByGolongan = isset($totalsByGolongan[$gol->id]) ? $totalsByGolongan[$gol->id] : 0;
            $totalByGolonganFormatted = 'Rp. ' . number_format($totalByGolongan, 0, ',', '.');

            $table->addCell(5000, $tableStyle)->addText($totalByGolonganFormatted, ['bold' => true], ['alignment' => 'center']);
            $totalRABGByGolongan = isset($totalsRABGByGolongan[$gol->id]) ? $totalsRABGByGolongan[$gol->id] : 0;
            $totalRABGByGolonganFormatted = 'Rp. ' . number_format($totalRABGByGolongan, 0, ',', '.');
            $table->addCell(2000, $tableStyle)->addText($totalRABGByGolonganFormatted, ['bold' => true], ['alignment' => 'center']);
            $realisasiTotal = $totalRABGByGolongan != 0 ? round(($totalByGolongan / $totalRABGByGolongan) * 100, 2) : '-';


            $realisasiTotalFormated = $realisasiTotal."%";
            $table->addCell(2000, $tableStyle)->addText($realisasiTotalFormated, ['bold' => true], ['alignment' => 'center']);
            

            $kodes = Kode::where('id_golongan', $gol->id)
            ->where('tahun_kode',$tahun_laporan)
            ->get();
            
    
            foreach ($kodes as $kode) {
                $table->addRow();
                $table->addCell(2000, $tableStyle)->addText($kode->kode_anggaran, null, ['alignment' => 'center']);
                $table->addCell(5000, $tableStyle)->addText($kode->nama_anggaran, null, ['alignment' => 'center']);
                
                $total_pencapaian = 0; 
            
                $data = PemasukanPrimer::with('komisi', 'kode', 'pemasukanSekunder.pemasukanTersier', 'pemasukanSekunder')
                    ->whereHas('pemasukanSekunder', function ($query) use ($kode) {
                        $query->where('asal_dana', "Majelis");
                    })
                    ->where('id_MA', $kode->id)
                    ->get();
            
                foreach ($data as $row) {
                    $jumlah = 0;
            
                    if ($row->pemasukanSekunder && $row->pemasukanSekunder->pemasukanTersier) {
                        $jumlah = $row->pemasukanSekunder->pemasukanTersier
                            ->where('id_pemasukan_sekunder', $row->pemasukanSekunder->id)
                            ->sum('jumlah');
                    }
            
                    $total_pencapaian += $jumlah; 
                }
            
                $total_pencapaian_formatted = 'Rp. ' . number_format($total_pencapaian, 0, ',', '.'); 
                $rabg_perubahan_total = 0;
                foreach ($data as $row) {
                    $rabg_perubahan_total += $row->pemasukanSekunder ? $row->pemasukanSekunder->rabg_perubahan : 0;
                }
                $rabg_perubahan_formatted = 'Rp. ' . number_format($rabg_perubahan_total, 0, ',', '.');
                $realisasi = $rabg_perubahan_total != 0 ? round(($total_pencapaian / $rabg_perubahan_total) * 100, 2) : '-';
                $formated_realisasi = $realisasi."%";

    
                $table->addCell(5000, $tableStyle)->addText($total_pencapaian_formatted, null, ['alignment' => 'center']);
                $table->addCell(2000, $tableStyle)->addText($rabg_perubahan_formatted, null, ['alignment' => 'center']);
                $table->addCell(2000, $tableStyle)->addText($formated_realisasi, null, ['alignment' => 'center']);
            }
            
        }


        // PENGELUARAN

        $section->addText('Realisasi Pengeluaran',$titleFont);
        $table = $section->addTable();
        $table->addRow();
        $table->addCell(2000,$tableStyle)->addText('Kode', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('Mata Anggaran', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('Pencapaian', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(2000,$tableStyle)->addText('RABG', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(2000,$tableStyle)->addText('% Realisasi', ['bold' => true], ['alignment' => 'center']);

        $golongan_pengeluaran = Golongan::where('detail_status', 'pengeluaran')->get();
        $golonganIds_pengeluaran = $golongan_pengeluaran->pluck('id'); 
        
        $datas_pengeluaran = PemasukanPrimer::with('komisi', 'kode', 'pemasukanSekunder.pemasukanTersier', 'pemasukanSekunder', 'kode.golongan')
            ->whereHas('pemasukanSekunder', function ($query) {
                $query->where('asal_dana', 'Majelis');
            })
            ->whereHas('kode', function ($query) use ($golonganIds_pengeluaran) {
                $query->whereIn('id_golongan', $golonganIds_pengeluaran);
            })
            ->where('tahun',$tahun_laporan)
            ->get();
        
        // dd($datas);
        $totalsByGolonganPengeluaran = [];
        $totalsRABGByGolonganPengeluaran = [];

        foreach ($datas_pengeluaran as $row_pengeluaran) {
            $total_pengeluaran = 0;
            $rabg_perubahan_total = 0; 
            if ($row_pengeluaran->pemasukanSekunder && $row_pengeluaran->pemasukanSekunder->pemasukanTersier) {
                $total_pengeluaran = $row_pengeluaran->pemasukanSekunder->pemasukanTersier
                    ->where('id_pemasukan_sekunder', $row_pengeluaran->pemasukanSekunder->id)
                    ->sum('jumlah');
            }
            if ($row_pengeluaran->pemasukanSekunder && $row_pengeluaran->pemasukanSekunder->rabg_perubahan) {
                $totalRABG_pengeluaran = $row_pengeluaran->pemasukanSekunder->rabg_perubahan;
            } else {
                $totalRABG_pengeluaran = 0; 
            }
        
            $idGolongan_pengeluaran = $row_pengeluaran->kode->id_golongan;
            if (!isset($totalsByGolonganPengeluaran[$idGolongan_pengeluaran])) {
                $totalsByGolonganPengeluaran[$idGolongan_pengeluaran] = 0;
            }
            if (!isset($totalsRABGByGolonganPengeluaran[$idGolongan_pengeluaran])) {
                $totalsRABGByGolonganPengeluaran[$idGolongan_pengeluaran] = 0; // Inisialisasi total RABG jika belum ada
            }
            $totalsByGolonganPengeluaran[$idGolongan_pengeluaran] += $total_pengeluaran;
            $totalsRABGByGolonganPengeluaran[$idGolongan_pengeluaran] += $totalRABG_pengeluaran;

        }
        
        // dd($totalsRABGByGolongan);
   

        $table->addRow();
    
        $table->addCell(5000,$tableStyle)->addText('Masuk', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('Pemasukan',  ['bold' => true],['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('golongan',  ['bold' => true],['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('rabg',  ['bold' => true],['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('realisasi',  ['bold' => true],['alignment' => 'center']);

        // dd($golongan);

        foreach($golongan_pengeluaran as $gol_pengeluaran) {
            $table->addRow();
            $table->addCell(2000, $tableStyle)->addText($gol_pengeluaran->nama_golongan, ['bold' => true], ['alignment' => 'center']);
            $table->addCell(5000, $tableStyle)->addText($gol_pengeluaran->status_golongan, ['bold' => true], ['alignment' => 'center']);
            $totalByGolonganPengeluaran = isset($totalByGolonganPengeluaran[$gol_pengeluaran->id]) ? $totalsByGolonganPengeluaran[$gol_pengeluaran->id] : 0;
            $totalByGolonganPengeluaranFormatted = 'Rp. ' . number_format($totalByGolonganPengeluaran, 0, ',', '.');

            $table->addCell(5000, $tableStyle)->addText($totalByGolonganPengeluaranFormatted, ['bold' => true], ['alignment' => 'center']);
            $totalRABGByGolonganPengeluaran = isset($totalRABGByGolonganPengeluaran[$gol_pengeluaran->id]) ? $totalRABGByGolonganPengeluaran[$gol_pengeluaran->id] : 0;
            $totalRABGByGolonganPengeluaranFormatted = 'Rp. ' . number_format($totalRABGByGolonganPengeluaran, 0, ',', '.');
            $table->addCell(2000, $tableStyle)->addText($totalRABGByGolonganPengeluaranFormatted, ['bold' => true], ['alignment' => 'center']);
            $realisasiPengeluaranTotal = $totalRABGByGolonganPengeluaran != 0 ? round(($totalByGolonganPengeluaran / $totalRABGByGolonganPengeluaran) * 100, 2) : '-';


            $realisasiTotalPengeluaranFormated = $realisasiPengeluaranTotal."%";
            $table->addCell(2000, $tableStyle)->addText($realisasiTotalPengeluaranFormated, ['bold' => true], ['alignment' => 'center']);
            

            $kodes = Kode::where('id_golongan', $gol_pengeluaran->id)
            ->where('tahun_kode',$tahun_laporan)
            ->get();
            
    
            foreach ($kodes as $kode) {
                $table->addRow();
                $table->addCell(2000, $tableStyle)->addText($kode->kode_anggaran, null, ['alignment' => 'center']);
                $table->addCell(5000, $tableStyle)->addText($kode->nama_anggaran, null, ['alignment' => 'center']);
                
                $total_pencapaian = 0; 
            
                $data = PemasukanPrimer::with('komisi', 'kode', 'pemasukanSekunder.pemasukanTersier', 'pemasukanSekunder')
                    ->whereHas('pemasukanSekunder', function ($query) use ($kode) {
                        $query->where('asal_dana', "Majelis");
                    })
                    ->where('id_MA', $kode->id)
                    ->where('tahun',$tahun_laporan)
                    ->get();
            
                foreach ($data as $row) {
                    $jumlah = 0;
            
                    if ($row->pemasukanSekunder && $row->pemasukanSekunder->pemasukanTersier) {
                        $jumlah = $row->pemasukanSekunder->pemasukanTersier
                            ->where('id_pemasukan_sekunder', $row->pemasukanSekunder->id)
                            ->sum('jumlah');
                    }
            
                    $total_pencapaian += $jumlah; 
                }
            
                $total_pencapaian_formatted = 'Rp. ' . number_format($total_pencapaian, 0, ',', '.'); 
                $rabg_perubahan_total = 0;
                foreach ($data as $row) {
                    $rabg_perubahan_total += $row->pemasukanSekunder ? $row->pemasukanSekunder->rabg_perubahan : 0;
                }
                $rabg_perubahan_formatted = 'Rp. ' . number_format($rabg_perubahan_total, 0, ',', '.');
                $realisasi = $rabg_perubahan_total != 0 ? round(($total_pencapaian / $rabg_perubahan_total) * 100, 2) : '-';
                $formated_realisasi = $realisasi."%";

    
                $table->addCell(5000, $tableStyle)->addText($total_pencapaian_formatted, null, ['alignment' => 'center']);
                $table->addCell(2000, $tableStyle)->addText($rabg_perubahan_formatted, null, ['alignment' => 'center']);
                $table->addCell(2000, $tableStyle)->addText($formated_realisasi, null, ['alignment' => 'center']);
            }
            
        }

        $section->addText('3. Saldo Akhir Kas Tunai',$titleFont);
        $section->addText('4. Persembahan Mingguan dan Bulanan',$titleFont);
        $section->addText('5. Ketetapan Tenaga Kerja',$titleFont);
        $section->addText('6. Rencana Pengajuan dan Pengesahan RAPBG '.$tahun_laporan+1,$titleFont);

        // Pemasukan
         // PENGELUARAN

        $section->addText('Realisasi Pengeluaran',$titleFont);
        $table = $section->addTable();
        $table->addRow();
        $table->addCell(2000,$tableStyle)->addText('Kode', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('Mata Anggaran', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('Pencapaian', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(2000,$tableStyle)->addText('RABG', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(2000,$tableStyle)->addText('% Realisasi', ['bold' => true], ['alignment' => 'center']);

        $golongan_pengeluaran = Golongan::where('detail_status', 'pengeluaran')->get();
        $golonganIds_pengeluaran = $golongan_pengeluaran->pluck('id'); 
        
        $datas_pengeluaran = PemasukanPrimer::with('komisi', 'kode', 'pemasukanSekunder.pemasukanTersier', 'pemasukanSekunder', 'kode.golongan')
            ->whereHas('pemasukanSekunder', function ($query) {
                $query->where('asal_dana', 'Majelis');
            })
            ->whereHas('kode', function ($query) use ($golonganIds_pengeluaran) {
                $query->whereIn('id_golongan', $golonganIds_pengeluaran);
            })
            ->where('tahun',$tahun_laporan)
            ->get();
        
        // dd($datas);
        $totalsByGolonganPengeluaran = [];
        $totalsRABGByGolonganPengeluaran = [];

        foreach ($datas_pengeluaran as $row_pengeluaran) {
            $total_pengeluaran = 0;
            $rabg_perubahan_total = 0; 
            if ($row_pengeluaran->pemasukanSekunder && $row_pengeluaran->pemasukanSekunder->pemasukanTersier) {
                $total_pengeluaran = $row_pengeluaran->pemasukanSekunder->pemasukanTersier
                    ->where('id_pemasukan_sekunder', $row_pengeluaran->pemasukanSekunder->id)
                    ->sum('jumlah');
            }
            if ($row_pengeluaran->pemasukanSekunder && $row_pengeluaran->pemasukanSekunder->rabg_perubahan) {
                $totalRABG_pengeluaran = $row_pengeluaran->pemasukanSekunder->rabg_perubahan;
            } else {
                $totalRABG_pengeluaran = 0; 
            }
        
            $idGolongan_pengeluaran = $row_pengeluaran->kode->id_golongan;
            if (!isset($totalsByGolonganPengeluaran[$idGolongan_pengeluaran])) {
                $totalsByGolonganPengeluaran[$idGolongan_pengeluaran] = 0;
            }
            if (!isset($totalsRABGByGolonganPengeluaran[$idGolongan_pengeluaran])) {
                $totalsRABGByGolonganPengeluaran[$idGolongan_pengeluaran] = 0; // Inisialisasi total RABG jika belum ada
            }
            $totalsByGolonganPengeluaran[$idGolongan_pengeluaran] += $total_pengeluaran;
            $totalsRABGByGolonganPengeluaran[$idGolongan_pengeluaran] += $totalRABG_pengeluaran;

        }
        
        // dd($totalsRABGByGolongan);
   

        $table->addRow();
    
        $table->addCell(5000,$tableStyle)->addText('Masuk', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('Pemasukan',  ['bold' => true],['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('golongan',  ['bold' => true],['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('rabg',  ['bold' => true],['alignment' => 'center']);
        $table->addCell(5000,$tableStyle)->addText('realisasi',  ['bold' => true],['alignment' => 'center']);

        // dd($golongan);

        foreach($golongan_pengeluaran as $gol_pengeluaran) {
            $table->addRow();
            $table->addCell(2000, $tableStyle)->addText($gol_pengeluaran->nama_golongan, ['bold' => true], ['alignment' => 'center']);
            $table->addCell(5000, $tableStyle)->addText($gol_pengeluaran->status_golongan, ['bold' => true], ['alignment' => 'center']);
            $totalByGolonganPengeluaran = isset($totalByGolonganPengeluaran[$gol_pengeluaran->id]) ? $totalsByGolonganPengeluaran[$gol_pengeluaran->id] : 0;
            $totalByGolonganPengeluaranFormatted = 'Rp. ' . number_format($totalByGolonganPengeluaran, 0, ',', '.');

            $table->addCell(5000, $tableStyle)->addText($totalByGolonganPengeluaranFormatted, ['bold' => true], ['alignment' => 'center']);
            $totalRABGByGolonganPengeluaran = isset($totalRABGByGolonganPengeluaran[$gol_pengeluaran->id]) ? $totalRABGByGolonganPengeluaran[$gol_pengeluaran->id] : 0;
            $totalRABGByGolonganPengeluaranFormatted = 'Rp. ' . number_format($totalRABGByGolonganPengeluaran, 0, ',', '.');
            $table->addCell(2000, $tableStyle)->addText($totalRABGByGolonganPengeluaranFormatted, ['bold' => true], ['alignment' => 'center']);
            $realisasiPengeluaranTotal = $totalRABGByGolonganPengeluaran != 0 ? round(($totalByGolonganPengeluaran / $totalRABGByGolonganPengeluaran) * 100, 2) : '-';


            $realisasiTotalPengeluaranFormated = $realisasiPengeluaranTotal."%";
            $table->addCell(2000, $tableStyle)->addText($realisasiTotalPengeluaranFormated, ['bold' => true], ['alignment' => 'center']);
            

            $kodes = Kode::where('id_golongan', $gol_pengeluaran->id)
            ->where('tahun_kode',$tahun_laporan)
            ->get();
            
    
            foreach ($kodes as $kode) {
                $table->addRow();
                $table->addCell(2000, $tableStyle)->addText($kode->kode_anggaran, null, ['alignment' => 'center']);
                $table->addCell(5000, $tableStyle)->addText($kode->nama_anggaran, null, ['alignment' => 'center']);
                
                $total_pencapaian = 0; 
            
                $data = PemasukanPrimer::with('komisi', 'kode', 'pemasukanSekunder.pemasukanTersier', 'pemasukanSekunder')
                    ->whereHas('pemasukanSekunder', function ($query) use ($kode) {
                        $query->where('asal_dana', "Majelis");
                    })
                    ->where('id_MA', $kode->id)
                    ->where('tahun',$tahun_laporan)
                    ->get();
            
                foreach ($data as $row) {
                    $jumlah = 0;
            
                    if ($row->pemasukanSekunder && $row->pemasukanSekunder->pemasukanTersier) {
                        $jumlah = $row->pemasukanSekunder->pemasukanTersier
                            ->where('id_pemasukan_sekunder', $row->pemasukanSekunder->id)
                            ->sum('jumlah');
                    }
            
                    $total_pencapaian += $jumlah; 
                }
            
                $total_pencapaian_formatted = 'Rp. ' . number_format($total_pencapaian, 0, ',', '.'); 
                $rabg_perubahan_total = 0;
                foreach ($data as $row) {
                    $rabg_perubahan_total += $row->pemasukanSekunder ? $row->pemasukanSekunder->rabg_perubahan : 0;
                }
                $rabg_perubahan_formatted = 'Rp. ' . number_format($rabg_perubahan_total, 0, ',', '.');
                $realisasi = $rabg_perubahan_total != 0 ? round(($total_pencapaian / $rabg_perubahan_total) * 100, 2) : '-';
                $formated_realisasi = $realisasi."%";

    
                $table->addCell(5000, $tableStyle)->addText($total_pencapaian_formatted, null, ['alignment' => 'center']);
                $table->addCell(2000, $tableStyle)->addText($rabg_perubahan_formatted, null, ['alignment' => 'center']);
                $table->addCell(2000, $tableStyle)->addText($formated_realisasi, null, ['alignment' => 'center']);
            }
            
        }

        $section = $phpWord->addSection();
        $section->addText(('BAB.V'),$titleFont,$titleParagraphStyle,$customFont);
        $section->addText(('RENCANA KEGIATAN KOMISI DAN BEBADAN '),$titleFont,$titleParagraphStyle,$customFont);
        $section->addText(('TAHUN '.$tahun_laporan+1),$titleFont,$titleParagraphStyle,$customFont);


        // Menambahkan paragraf
        $section->addText(('1. LANDASAN PROGRAM KERJA'),$titleFont);
        $section->addText(('2. PERSONALIA KEMAJELISAN TAHUN '.$tahun_laporan+1),$titleFont);
        $section->addText(('2.1 MAJELIS PENGURUS HARIAN '.$tahun_laporan+1),$titleFont);


        //FOR BAB 6
        $section = $phpWord->addSection();
        $section->addText(('BAB.VI'),$titleFont,$titleParagraphStyle,$customFont);
        $section->addText(('RENCANA KEGIATAN '),$titleFont,$titleParagraphStyle,$customFont);
        $section->addText(('TAHUN '.$tahun_laporan+1),$titleFont,$titleParagraphStyle,$customFont);

        $section->addText('1. Bidang I - KEESAAN',$titleFont);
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


               $section->addText('1.'.$nomor.'.'.$sub_no.' '.'Rencana Anggaran '.$rowNamaKomisi->nama_komisi.' Tahun '.$tahun_laporan+1,$titleFont);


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
                    ->where('tahun', $tahun_laporan+1)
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
                        $groupedAnggaran[$kode]['jumlahSwadaya'] +=  $item->pemasukanSekunder['rabg_perubahan'];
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
                
            }
        }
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
                $section->addText('2.'.$number.'.'.$sub_no.' '.'PERSONALIA TAHUN '.$tahun_laporan+1,$titleFont);
                
    
               foreach($komisiA as $personaliaBidang1Komisi){
                $jabatan = $personaliaBidang1Komisi['jabatan'];
                $nama = $personaliaBidang1Komisi['nama_personalia'];
    
                    $section->addText($jabatan . ': ' . $nama);
                    
               }
               $sub_no++;
               $section->addText('2.'.$number.'.'.$sub_no.' '.'Rencana Anggaran '.$rowNamaKomisi->nama_komisi.' Tahun '.$tahun_laporan+1,$titleFont);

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
                    ->where('tahun', $tahun_laporan+1)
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
                        $groupedAnggaran[$kode]['rabgMajelis'] = $item->pemasukanSekunder->rabg;
                        $groupedAnggaran[$kode]['jumlahMajelis'] = $item->pemasukanSekunder->rabg_perubahan;
                    } elseif ($item->pemasukanSekunder['asal_dana'] == 'Swadaya') {
                        $groupedAnggaran[$kode]['rabgSwadaya'] += $item->pemasukanSekunder['rabg'];
                        $groupedAnggaran[$kode]['jumlahSwadaya'] += $item->pemasukanSekunder['rabg_perubahan'];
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
                  $section->addText('3.'.$versi.'.'.$sub_no.' '.'PERSONALIA TAHUN '.$tahun_laporan+1,$titleFont);
                  
      
                 foreach($komisiA as $personaliaBidang1Komisi){
                  $jabatan = $personaliaBidang1Komisi['jabatan'];
                  $nama = $personaliaBidang1Komisi['nama_personalia'];
      
                      $section->addText($jabatan . ': ' . $nama);
                      
                 }
                 $sub_no++;
                 $section->addText('3.'.$versi.'.'.$sub_no.' '.'Rencana Anggaran '.$rowNamaKomisi->nama_komisi.' Tahun '.$tahun_laporan+1,$titleFont);
  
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
                      ->where('tahun', $tahun_laporan+1)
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
                        $groupedAnggaran[$kode]['rabgMajelis'] = $item->pemasukanSekunder->rabg;
                        $groupedAnggaran[$kode]['jumlahMajelis'] += $item->pemasukanSekunder->rabg_perubahan;
                         
                     } elseif ($item->pemasukanSekunder['asal_dana'] == 'Swadaya') {
                        $groupedAnggaran[$kode]['rabgSwadaya'] += $item->pemasukanSekunder['rabg'];
                        $groupedAnggaran[$kode]['jumlahSwadaya'] += $item->pemasukanSekunder['rabg_perubahan'];
                         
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
                    $section->addText('4.'.$format.'.'.$sub_no.' '.'PERSONALIA TAHUN '.$tahun_laporan+1,$titleFont);
                    
        
                   foreach($komisiA as $personaliaBidang1Komisi){
                    $jabatan = $personaliaBidang1Komisi['jabatan'];
                    $nama = $personaliaBidang1Komisi['nama_personalia'];
        
                        $section->addText($jabatan . ': ' . $nama);
                        
                   }
                   $sub_no++;
                   $section->addText('4.'.$format.'.'.$sub_no.' '.'Rencana Anggaran '.$rowNamaKomisi->nama_komisi.' Tahun '.$tahun_laporan+1,$titleFont);
    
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
                        ->where('tahun', $tahun_laporan+1)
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
                         $groupedAnggaran[$kode]['rabgMajelis'] = $item->pemasukanSekunder->rabg;
                        $groupedAnggaran[$kode]['jumlahMajelis'] = $item->pemasukanSekunder->rabg_perubahan;
                         } elseif ($item->pemasukanSekunder['asal_dana'] == 'Swadaya') {
                            $groupedAnggaran[$kode]['rabgSwadaya'] = $item->pemasukanSekunder['rabg'];
                            $groupedAnggaran[$kode]['jumlahSwadaya'] = $item->pemasukanSekunder['rabg_perubahan'];
                             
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
                }
                $number++;
            }

            
             //Bidang 5
         $section = $phpWord->addSection();
         $section->addText('5. Bidang IV - PENATALAYANAN',$titleFont);
         $section->addText('TUGAS BIDANG', $titleFont);
 
         $bidang=Bidang::where('id',5)->get();
  
         foreach ($bidang as $tugasBidang) {
             $tugas = $tugasBidang->detail_tugas;
             $section->addText($tugas);
         }
 
         $kategori = 1;
 
         foreach ($id_komisi_bidang5_list as $id_komisi) {
 
             $komisi=Komisi::where('id',$id_komisi)->get();
   
             foreach($komisi as $rowNamaKomisi){
                 $section->addText('5' . '.' . $kategori . ' ' . $rowNamaKomisi->nama_komisi, $titleFont);
                 $like = $rowNamaKomisi->nama_komisi;
 
                 $komisiA=Personalia::where('id_komisi',$id_komisi)->get();
 
                 $sub_no=1;
                 $section->addText('5.'.$kategori.'.'.$sub_no.' '.'PERSONALIA TAHUN '.$tahun_laporan+1,$titleFont);
                 
     
                foreach($komisiA as $personaliaBidang1Komisi){
                 $jabatan = $personaliaBidang1Komisi['jabatan'];
                 $nama = $personaliaBidang1Komisi['nama_personalia'];
     
                     $section->addText($jabatan . ': ' . $nama);
                     
                }
                $sub_no++;
                $section->addText('5.'.$kategori.'.'.$sub_no.' '.'Rencana Anggaran '.$rowNamaKomisi->nama_komisi.' Tahun '.$tahun_laporan+1,$titleFont);
 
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
                     ->where('tahun', $tahun_laporan+1)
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
                         $groupedAnggaran[$kode]['rabgMajelis'] = $item->pemasukanSekunder->rabg;
                         $groupedAnggaran[$kode]['jumlahMajelis'] = $item->pemasukanSekunder->rabg_perubahan;
                     } elseif ($item->pemasukanSekunder['asal_dana'] == 'Swadaya') {
                         $groupedAnggaran[$kode]['rabgSwadaya'] += $item->pemasukanSekunder['rabg_perubahan'];
                         $groupedAnggaran[$kode]['jumlahSwadaya'] += $item->pemasukanSekunder['rabg_perubahan'];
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

                
 
             }
             $kategori++;
        }
         
        // $section = $phpWord->addSection();
        // $section->addText(('BAB.VII'),$titleFont,$titleParagraphStyle,$customFont);
        // $section->addText(('RENCANA KEGIATAN PEPANTHAN DAN WILAYAH '),$titleFont,$titleParagraphStyle,$customFont);
        // $section->addText(('TAHUN '.$tahun_laporan+1),$titleFont,$titleParagraphStyle,$customFont);

        // $section->addText('1. PEPANTHAN',$titleFont);
        // $pepanthan = Pepanthan::with('komisi')->get();
        // $angka= 1;
        // foreach ($pepanthan as $data){
        //     $nama_komisi = '';
        //     $komisi_ids = json_decode($data->id_komisi, true); 
        //     $komisis = Komisi::whereIn('id', $komisi_ids)->get();
        //     foreach ($komisis as $komisi) {
        //         $nama_komisi .= $komisi->nama_komisi . ' & ';
        //     }
        //     $nama_komisi = rtrim($nama_komisi, ' & ');
        //     $section->addText('1.'.$angka++." ".$data->nama_pepanthan." (".$nama_komisi.")" ,$titleFont);
         

        //         $currentYear = date("Y");
        //         if ($tahun_laporan == $currentYear){
        //             $personalia = Personalia::where('tahun_akhir_jabatan',$tahun_laporan+1) 
        //             ->where('id_pepanthan',$data->id)
        //             ->orWhere('tahun_akhir_jabatan','Sampai Sekarang')->get();

        //         }else{
        //             $personalia = PepanthanPersonalia::where('tahun_akhir_jabatan',$tahun_laporan+1)
        //             ->where('id_pepanthan',$data->id)
        //             ->get();
        //         }
        //         $nomor=1;
        //         $section->addText('1.'.$angka.$nomor." Personalia Tahun ".$tahun_laporan+1,$titleFont);

        //     foreach ($personalia as $personalias){
        //         $jabatan = $personalias['jabatan'];
        //         $nama = $personalias['nama_personalia'];
        //         $section->addText($jabatan . ': ' . $nama);
                       
        //     }

        //     $section->addText('1.'.$angka.$nomor."Rencana Kerja ".$tahun_laporan+1,$titleFont);

        //     $rencanarealisasi = PepanthanRencanaRealisasi::where('id_pepanthan',$data->id)->get();
        //     $table = $section->addTable();
        //     $table->addRow();
        //     $table->addCell(2000,$tableStyle)->addText('No', ['bold' => true], ['alignment' => 'center']);
        //     $table->addCell(5000,$tableStyle)->addText('Nama Kegiatan', ['bold' => true], ['alignment' => 'center']);
        //     $table->addCell(5000,$tableStyle)->addText('Waktu', ['bold' => true], ['alignment' => 'center']);
        //     $table->addCell(5000,$tableStyle)->addText('Keterangan', ['bold' => true], ['alignment' => 'center']);
        //     $no=1;

        //     foreach ($rencanarealisasi as $rencanarealisasis){
        //         $table->addRow();
        //         $table->addCell(2000, $tableStyle)->addText($no, null, ['alignment' => 'center']);
        //         $table->addCell(5000, $tableStyle)->addText($rencanarealisasis->nama_kegiatan, ['alignment' => 'left']);
        //         $table->addCell(5000, $tableStyle)->addText($rencanarealisasis->waktu,  ['alignment' => 'left']);
        //         $table->addCell(5000, $tableStyle)->addText($rencanarealisasis->keterangan, ['alignment' => 'left']);


        //     }


        // }





 



     
            
                

                





    

        





 
 

    $filename = 'Laporan Tahun '.$tahun_laporan.'.docx';
    $phpWord->save($filename);

    // Menyajikan dokumen sebagai file untuk diunduh
    header("Content-Disposition: attachment; filename=$filename");
    readfile($filename);

    // Hapus file setelah selesai diunduh
    // unlink($filename);

        //END BIDANG 1


    }


    
}