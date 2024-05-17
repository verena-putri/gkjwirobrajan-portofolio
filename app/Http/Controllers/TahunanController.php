<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use App\Models\Komisi;
use App\Models\Pemasukan;
use App\Models\Kode;
use App\Models\PemasukanPrimer;
use App\Models\PemasukanSekunder;
use App\Models\PemasukanTersier;
use Carbon\carbon;
use DataTables;


class TahunanController extends Controller
{ 
  

    public function tahunanApi(Request $request){
        $month = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $year = $request->year;
        $anggaranKode = $request->anggaranKode;
        

        $dataQuery = PemasukanTersier::join('pemasukan_sekunders', 'pemasukan_tersiers.id_pemasukan_sekunder', '=', 'pemasukan_sekunders.id')
        ->join('pemasukan_primers', 'pemasukan_sekunders.id_pemasukan_primer', '=', 'pemasukan_primers.id')
        ->join('kodeanggarans', 'pemasukan_primers.id_MA', '=', 'kodeanggarans.id')
        ->where('pemasukan_sekunders.asal_dana','=','Majelis') 
        ->groupBy(
            'kodeanggarans.kode_anggaran', 
            'kodeanggarans.nama_anggaran', 
            'pemasukan_primers.tahun',  
            'pemasukan_tersiers.id_pemasukan_sekunder',
            'pemasukan_sekunders.rabg',
            'pemasukan_sekunders.rabg_perubahan',
            'pemasukan_primers.id_MA'
        )
        ->select(
            'kodeanggarans.kode_anggaran AS kode',
            'kodeanggarans.nama_anggaran AS nama',
            'pemasukan_tersiers.id_pemasukan_sekunder',
            'pemasukan_sekunders.rabg AS rabg',
            'pemasukan_sekunders.rabg_perubahan AS rabg_perubahan',
   
            
        );
    

        foreach ($month as $index => $monthName) {
            // $dataQuery->selectRaw("SUM(CASE WHEN MONTH(pemasukan_tersiers.tanggal_transaksi) = " . ($index + 1) . " THEN pemasukan_tersiers.jumlah ELSE 0 END) AS $monthName");
            $dataQuery->selectRaw("CONCAT('Rp ', FORMAT(SUM(CASE WHEN MONTH(pemasukan_tersiers.tanggal_transaksi) = " . ($index + 1) . " THEN pemasukan_tersiers.jumlah ELSE 0 END), 0)) AS $monthName");
        }

        $data = DataTables::of($dataQuery)
            ->filter(function ($query) use ($year) {
                $query->havingRaw('YEAR(pemasukan_primers.tahun) = ' . $year);
            })
            ->filter(function($query) use($anggaranKode){
                if ($anggaranKode) {
                    $query->havingRaw('pemasukan_primers.id_MA = ' . $anggaranKode);
                }
            })
            ->editColumn('rabg', function ($row) {
                return 'Rp ' . number_format($row->rabg, 0);
            })
            ->editColumn('rabg_perubahan', function ($row) {
                return 'Rp ' . number_format($row->rabg_perubahan, 0);
            })
            ->addColumn('komulatif', function ($row) {
                // Add logic here to calculate cumulative total for each unique 'id_sekunder'
                $cumulativeTotal = PemasukanTersier::where('id_pemasukan_sekunder', $row->id_pemasukan_sekunder)
                    ->sum('jumlah');
                return 'Rp ' . number_format($cumulativeTotal, 0);
            })
            ->addColumn('persentase', function ($row) {
                if ($row->pemasukanSekunder && $row->pemasukanSekunder->pemasukanTersier) {
                    $total = $row->pemasukanSekunder->pemasukanTersier
                        ->where('id_pemasukan_sekunder', $row->pemasukanSekunder->pemasukanTersier->id_pemasukan_sekunder)
                        ->sum('jumlah');
            
                    if ($total > 0) {
                        if ($total > 0 && $row->pemasukanSekunder->rabg_perubahan == 0) {
                            return '0.00%';
                        }{
                            $rabg_perubahan = $row->pemasukanSekunder->rabg_perubahan;
                            $persentase = ($total / $rabg_perubahan) * 100;
                            return number_format($persentase, 2) . '%';
                        }
                    }{
                        return '0.00%';
                    }
                }{
                    return "-";
                }
            })
      
            ->toJson();

        return $data;
    }
      
}
