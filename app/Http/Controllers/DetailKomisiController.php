<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use App\Models\Kode;
use App\Models\Komisi;
use App\Models\PemasukanPrimer;
use App\Models\PemasukanSekunder;
use App\Models\PemasukanTersier;
use Carbon\carbon;
use Datatables;

class DetailKomisiController extends Controller
{
    public function index(Request $request){
        $title = "Laporan Keuangan Komisi";
        $komisi = Komisi::all();

        return view('detail.index',compact('komisi'));
    }

    public function indextable(Request $request){
        $no = 0;
        
        if ($request->ajax()) {
            $asal_dana = 'Swadaya';
            $data = PemasukanPrimer::with('komisi', 'kode', 'pemasukanSekunder.pemasukanTersier', 'pemasukanSekunder')
            ->whereHas('pemasukanSekunder',function($query) use($asal_dana){
                $query->where('asal_dana',$asal_dana);
            })
            ->orderBy('tahun', 'desc')
            ->get();
          

            if ($request->input('komisi_name') != null) {
                $data = $data->where('tahun', $request->year_detail)
                ->where('id_komisi',$request->komisi_name);
            }
            if ($request->input('year_detail') != null) {
                $data = $data->where('tahun', $request->year_detail);
                
            }
            if ($request->has('search.value') && $request->input('search.value') != null) {
                $kata_kunci = $request->input('search.value');
                $data = $data->filter(function ($item) use ($kata_kunci) {
                    return preg_match('/' . preg_quote($kata_kunci, '/') . '/i', $item->waktu) || 
                           preg_match('/' . preg_quote($kata_kunci, '/') . '/i', $item->komisi->nama_komisi) ||
                           preg_match('/' . preg_quote($kata_kunci, '/') . '/i', $item->kode->kode_anggaran) ||
                           preg_match('/' . preg_quote($kata_kunci, '/') . '/i', $item->kode->nama_anggaran) ||
                           preg_match('/' . preg_quote($kata_kunci, '/') . '/i', $item->pemasukanSekunder->rabg) ||
                           preg_match('/' . preg_quote($kata_kunci, '/') . '/i', $item->pemasukanSekunder->rabg_perubahan) ;
                });
            }
            
            
         
            

            $result = [];
            foreach ($data as $row) {
                $result[] = [
                    'no' => ++$no,
                    'nama_komisi' => $row->komisi ? $row->komisi->nama_komisi : '-',
                    'kode_anggaran' => $row->kode ? $row->kode->kode_anggaran : '-',
                    'nama_pemasukan' => $row->kode ? $row->kode->nama_anggaran : $row->nama_kegiatan,
                    'rabg' => $row->pemasukanSekunder ? 'Rp. ' . number_format($row->pemasukanSekunder->rabg, 0, ',', '.') : 'Rp. 0',
                    'rabg_perubahan' => $row->pemasukanSekunder ? 'Rp. ' . number_format($row->pemasukanSekunder->rabg_perubahan, 0, ',', '.') : 'Rp. 0',
                    'waktu' => $row->waktu ? $row->waktu : '-',
                    'jumlah' => $row->pemasukanSekunder && $row->pemasukanSekunder->pemasukanTersier ?
                        'Rp. ' . number_format($row->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $row->pemasukanSekunder->id)->sum('jumlah'), 0, ',', '.') :
                        'Rp. 0',
                    'persentase' => $this->calculatePersentase($row)
                ];
            }
            $start = $request->get('start');
            $length = $request->get('length');
            // $search = (isset($filter['value']))? $filter['value'] : false;
    
            $total = count($result); // get your total no of data;
            $result = array_slice($result, $start, $length);
    
            return response()->json([
                'draw' => $request->input('draw'),
                'recordsTotal' => $total,
                'recordsFiltered' => $total,
                'data' => $result,
            ]);
        }
        
        return abort('404');
    }
    private function calculatePersentase($row) {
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
    }

}
