<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\PemasukanPrimer;
use App\Models\PemasukanSekunder;
use App\Models\PemasukanTersier;
use App\Models\KodeAnggaran;
use Illuminate\Support\Facades\DB;

class MingguanController extends Controller
{
    public function laporan(Request $request)
    {
        $tahun = $request->get('tahun_mingguan');
        $startDate = Carbon::create($tahun, 1, 1)->startOfWeek();
        $endDate = Carbon::create($tahun, 12, 31)->endOfWeek();
        $monthlyDates = [];

        while ($startDate->lte($endDate)) {
            $month = $startDate->translatedFormat('F');
            $week = $startDate->weekOfYear;

            if (!isset($monthlyDates[$month])) {
                $monthlyDates[$month] = [];
            }

            if ($startDate->copy()->endOfMonth()->weekOfYear == $week) {

                if ($month === 'Januari') {
                    $start_date = "01-01-$tahun";
                    $end_date = "01-01-$tahun";
             
                    $this->addOrUpdateMonthlyDate($monthlyDates, $month,0, $start_date, $end_date);
                }
                $start_date = $startDate->toDateString();
                $end_date = $startDate->copy()->endOfMonth()->format('d-m-Y');
                
        
                 if ($startDate->copy()->endOfMonth()->year == $tahun) {
                    $this->addOrUpdateMonthlyDate($monthlyDates, $month, $week, $start_date, $end_date, $tahun);
                }
            } else {
                $start_date = $startDate->toDateString();
                $end_date = $startDate->copy()->endOfWeek()->format('d-m-Y');
        
                if ($startDate->copy()->endOfWeek()->year == $tahun) {
                    $this->addOrUpdateMonthlyDate($monthlyDates, $month, $week, $start_date, $end_date, $tahun);
                }
            }
            
            if ($month === 'Januari') {
                $details = [
                    'start_date' => $startDate->copy()->startOfMonth()->addDay()->toDateString(),
                    'end_date' => $startDate->copy()->modify('first sunday of this month')->format('d-m-Y'),
                    'details' => [],
                ];
            }
            else{
                $details = [
                    'start_date' => $startDate->copy()->startOfMonth()->toDateString(),
                    'end_date' => $startDate->copy()->modify('first sunday of this month')->format('d-m-Y'),
                    'details' => [],
                ];

            }

            if ($startDate->copy()->startOfMonth()->year == $tahun) {
                $this->addOrUpdateMonthlyDate($monthlyDates, $month, 0, $details['start_date'], $details['end_date']);
            }

          
        
            $startDate->addWeek();
        }
        
        if (is_array($monthlyDates)) {

            $orderedMonths = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];

            $monthlyDates = array_merge(array_flip($orderedMonths), $monthlyDates);
       
            // dd($monthlyDates);

            foreach ($monthlyDates as $monthName => &$weeks) {
            
                    if (!is_array($weeks)) {
                        unset($monthlyDates[$monthName]);
                        continue; 
                    }
                    foreach ($weeks as &$dates) {
                        $start_date = Carbon::parse($dates['start_date'])->startOfDay()->toDateString();
                        $end_date = Carbon::parse($dates['end_date'])->endOfDay()->toDateString();
            
                        $result = PemasukanPrimer::join('pemasukan_sekunders', 'pemasukan_primers.id', '=', 'pemasukan_sekunders.id_pemasukan_primer')
                        ->join('pemasukan_tersiers', 'pemasukan_sekunders.id', '=', 'pemasukan_tersiers.id_pemasukan_sekunder')
                        ->join('kodeanggarans', 'pemasukan_primers.id_MA', '=', 'kodeanggarans.id')
                        ->whereBetween('pemasukan_tersiers.tanggal_transaksi', [$start_date, $end_date])
                        ->groupBy('kodeanggarans.kode_anggaran', 'kodeanggarans.nama_anggaran') // tambahkan kolom nama_anggaran ke dalam group by
                        ->select('kodeanggarans.kode_anggaran', 'kodeanggarans.nama_anggaran', DB::raw('SUM(pemasukan_tersiers.jumlah) as total_transaksi'))
                        ->get();

                        foreach ($result as $transaction) {
                            $kode_anggaran = $transaction->kode_anggaran;
                            $nama_anggaran = $transaction->nama_anggaran;
                            $total = $transaction->total_transaksi;
                
                            $details = [
                                'kode_anggaran' => $kode_anggaran,
                                'nama_anggaran' => $nama_anggaran,
                                'jumlah' => $total,
                            ];
                
                            $dates['details'][] = $details;
                            // dd($dates);
                        }
                    }
                    $datesJson = json_encode($dates);
                
            }
        }
        
        return response()->json(['monthlyDates' => $monthlyDates]);       

           
    }

    private function addOrUpdateMonthlyDate(&$monthlyDates, $month, $week, $start_date, $end_date){
        $index = count($monthlyDates[$month]);
        foreach ($monthlyDates[$month] as $key => $data) {
            
            if ($data['start_date'] == $start_date || $data['end_date'] == $end_date) {
                $monthlyDates[$month][$key]['details'] = [];
                return;
            }

    
            if ($data['start_date'] > $start_date) {
               
                $index = $key;
                break;
            }

            
        }

        array_splice($monthlyDates[$month], $index, 0, [
            $week => [
                'start_date' => $start_date,
                'end_date' => $end_date,
                'details' => [],
            ],
        ]);
    }
    
 

}
