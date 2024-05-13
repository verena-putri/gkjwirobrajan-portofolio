<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Crypt;
use App\Models\Komisi;
use App\Models\Pemasukan;
use App\Models\Kode;
use App\Models\PemasukanPrimer;
use App\Models\PemasukanSekunder;
use App\Models\PemasukanTersier;
use App\Http\Requests\pemasukanPrimerTambahRequest;
use App\Http\Requests\pemasukanPrimerUpdateRequest;
use App\Http\Requests\pemasukanSekunderTambahRequest;
use App\Http\Requests\pemasukanTersierTambahRequest;
use App\Http\Requests\transaksiPemasukanUpdateRequest;
use Carbon\carbon;
use DataTables;


class PemasukanController extends Controller
{
    
 
    
    private $tahun;
    public function transaksiApi(Request $request){
        $no = 0;

        $totalMasuk = 0;
        $totalKeluar = 0;


        if ($request->ajax()) {
            $data = PemasukanTersier::with('pemasukanSekunder.pemasukanPrimer.kode', 'pemasukanSekunder.pemasukanPrimer')
                ->whereHas('pemasukanSekunder', function ($query) {
                    $query->where('asal_dana', 'Majelis');
                })
                ->orderBy('tanggal_entry', 'desc');
                
        
            $data = $data->whereHas('pemasukanSekunder.pemasukanPrimer', function ($query) use ($request) {
                if ($request->search['value']) {
                    $query->where(function ($subQuery) use ($request) {
                        $value = '%' . $request->search['value'] . '%';
                        $subQuery->where('tanggal_entry', 'LIKE', $value)
                            ->orWhere('tanggal_transaksi', 'LIKE', $value)
                            ->orWhere('keterangan', 'LIKE', $value)
                            ->orWhere('penyerah', 'LIKE', $value)
                            ->orWhere('penerima', 'LIKE', $value)
                            ->orWhere('person_entry', 'LIKE', $value)
                            ->orWhere('jumlah', 'LIKE', $value)
                            ->orWhereHas('pemasukanSekunder.pemasukanPrimer.kode', function ($subsubQuery) use ($value) {
                                $subsubQuery->where('kode_anggaran', 'LIKE', $value)
                                    ->orWhere('nama_anggaran', 'LIKE', $value);
                            });
                    });
                }
        
                if ($request->filled('tahun_transaksi')) {
                    $query->where('tahun', $request->tahun_transaksi);
                }
                if ($request->filled('person_entry')) {
                    $query->where('person_entry', $request->person_entry);
                }
                if ($request->filled('tahun_transaksi') && $request->filled('kode')) {
                    $query->where('tahun', $request->tahun_transaksi)
                    ->where('id_MA', $request->kode);
                }

                if ($request->filled('tanggal_awal')) {
                    if ($request->filled('tanggal_akhir')) {
                        if($request->filled('person_entry')){
                            if($request->filled('tahun_transaksi')){
                                if($request->filled('kode')){
                                    $query->whereBetween('tanggal_transaksi', [$request->tanggal_awal, $request->tanggal_akhir])
                                    ->where('person_entry',[$request->person_entry])
                                    ->where('tahun',$request->tahun_transaksi)
                                    ->where('id_MA',$request->kode);
                                }
                                else{$query->whereBetween('tanggal_transaksi', [$request->tanggal_awal, $request->tanggal_akhir])
                                ->where('person_entry',[$request->person_entry])
                                ->where('tahun',$request->tahun_transaksi);
                                }

                            }
                            else{
                                $query->whereBetween('tanggal_transaksi', [$request->tanggal_awal, $request->tanggal_akhir])
                                ->where('person_entry',[$request->person_entry]);
                            }

                        }else{
                            $query->whereBetween('tanggal_transaksi', [$request->tanggal_awal, $request->tanggal_akhir]);

                        }
                    }else if($request->filled('person_entry')){
                        $query->where('person_entry',[$request->person_entry]);
                    }
                    else {
                       
                        $query->where('tanggal_transaksi', $request->tanggal_awal);
                    }
                }

   
          
        
            });
        
            $data = $data->get();

            if ($data->isEmpty()) {
                return response()->json([
                    'draw' => $request->input('draw'),
                    'recordsTotal' => 0,
                    'recordsFiltered' => 0,
                    'data' => [],
             
                ]);
            }
            
            foreach ($data as $row) {
                $result[] = [
                    'no' => ++$no,
                    'tanggal_entry'=>$row->tanggal_entry ? \Carbon\Carbon::parse($row->tanggal_entry)->format('d-m-Y') : '-',
                    'tanggal_transaksi' => $row->tanggal_transaksi ? \Carbon\Carbon::parse($row->tanggal_transaksi)->format('d-m-Y') : '-',
                    'kode_anggaran' => $row->pemasukanSekunder->pemasukanPrimer->kode ? $row->pemasukanSekunder->pemasukanPrimer->kode->kode_anggaran : '-',
                    'nama_pemasukan' => $row->pemasukanSekunder->pemasukanPrimer->kode ? $row->pemasukanSekunder->pemasukanPrimer->kode->nama_anggaran :'-',
                    'keterangan' => $row->keterangan ? $row->keterangan : $row->keterangan,
                    'masuk' => $row->pemasukanSekunder && $row->pemasukanSekunder->pemasukanPrimer && $row->pemasukanSekunder->pemasukanPrimer->kode && $row->pemasukanSekunder->pemasukanPrimer->kode->kode_anggaran[0] == 'M' ? 'Rp. ' . number_format($row->jumlah, 0, ',', '.') : 'Rp. 0',
                    'keluar' => $row->pemasukanSekunder && $row->pemasukanSekunder->pemasukanPrimer && $row->pemasukanSekunder->pemasukanPrimer->kode && $row->pemasukanSekunder->pemasukanPrimer->kode->kode_anggaran[0] == 'K' ? 'Rp. ' . number_format($row->jumlah, 0, ',', '.') : 'Rp. 0',
                    'penyerah' => $row->penyerah ? $row->penyerah : $row->penyerah,
                    'penerima' => $row->penerima ? $row->penerima : $row->penerima,
                    'person_entry' => $row->person_entry ? $row->person_entry : $row->person_entry,
                    'action' => '<a href="' . url('/transaksi_keuangan/' . encrypt($row->id)) . '" class="edit btn btn-primary btn-sm" style ="width:100px;">Edit</a>'.'<br>'.'<br>'.
                    '<a href="' . url('/transaksi/delete/' .encrypt( $row->id)) . '" onclick="return confirm(\'Anda yakin akan menghapus pemasukan ' . $row->nama_pemasukan . '?\')" class="edit btn btn-danger btn-sm" style ="width:100px;">Hapus</a>'
                ];
            }
            $start = $request->get('start');
            $length = $request->get('length');
            // $search = (isset($filter['value']))? $filter['value'] : false;
    
            $total = count($result); // get your total no of data;
            $result = array_slice($result, $start, $length);

            foreach ($data as $row) {
                $totalMasuk += $row->pemasukanSekunder && $row->pemasukanSekunder->pemasukanPrimer && $row->pemasukanSekunder->pemasukanPrimer->kode && $row->pemasukanSekunder->pemasukanPrimer->kode->kode_anggaran[0] == 'M' ? $row->jumlah : 0;
                $totalKeluar += $row->pemasukanSekunder && $row->pemasukanSekunder->pemasukanPrimer && $row->pemasukanSekunder->pemasukanPrimer->kode && $row->pemasukanSekunder->pemasukanPrimer->kode->kode_anggaran[0] == 'K' ? $row->jumlah : 0;
            }
            
            $totalMasukFormatted = number_format($totalMasuk, 0, ',', '.');
            $totalKeluarFormatted = number_format($totalKeluar, 0, ',', '.');
    
            return response()->json([
                'draw' => $request->input('draw'),
                'recordsTotal' => $total,
                'recordsFiltered' => $total,
                'data' => $result,
                'totalMasuk' =>$totalMasukFormatted,
                'totalKeluar' =>$totalKeluarFormatted
            ]);
        }
        return abort('404');


    }

    public function index(){
       
        $data = PemasukanTersier::select('person_entry')->distinct()->get();
        return view('keuangan.index',compact('data'));
    }

    public function getDataByKode(Request $request){
        $kodeAnggaranId = $request->get('kode');
        $tahun  = $request->get('tahun_transaksi');
        $tanggal_entry = $request->get('tanggal_entry');
        $tanggal_akhir = $request->get('tanggal_akhir');
        
        // Mendapatkan nilai 'kode_anggaran' dari tabel 'Kode'
        $data = Kode::where('id', $kodeAnggaranId)
            ->value('kode_anggaran');

       

        if ($kodeAnggaranId && $tahun){
            $jumlah = PemasukanTersier::whereHas('pemasukanSekunder.pemasukanPrimer.kode', function ($subsubQuery) use ($kodeAnggaranId,$tahun) {
                $subsubQuery->where('id', $kodeAnggaranId);
            })
            ->whereHas('pemasukanSekunder.pemasukanPrimer', function ($subsubQuery) use ($tahun) {
                $subsubQuery->where('tahun', $tahun);
            })
            ->sum('jumlah');
        }
       
        
     
        // Menggabungkan data dalam satu respons JSON
        $total = number_format($jumlah, 0, ',', '.');
       
        $response = [
            'data' => $data,
            'total' => $total
        ];
        
        return response()->json($response);
        
    }

    public function getKodeAnggaran(Request $request){
        $tahun = $request->input('tahun');

        // Ambil data kode anggaran berdasarkan tahun
        $kodeAnggaran = Kode::where('tahun_kode', $tahun)->get();

       
        // Kembalikan data dalam format JSON
        return response()->json($kodeAnggaran);
    }

    public function getJumlahMasukKeluar(Request $request){
        $tahun = $request->get('tahun');

        // Query untuk mengambil jumlah masuk berdasarkan tahun dan kode anggaran dimulai dengan 'M'
        $jumlahmasuk = PemasukanTersier::whereHas('pemasukanSekunder.pemasukanPrimer.kode', function ($subsubQuery) use ($tahun) {
            $subsubQuery->where('kode_anggaran', 'LIKE', 'M%');
        })
        ->whereHas('pemasukanSekunder.pemasukanPrimer', function ($subsubQuery) use ($tahun) {
            $subsubQuery->where('tahun', $tahun);
        })
        ->sum('jumlah');

        // Query untuk mengambil jumlah keluar berdasarkan tahun dan kode anggaran dimulai dengan 'K'
        $jumlahkeluar = PemasukanTersier::whereHas('pemasukanSekunder.pemasukanPrimer.kode', function ($subsubQuery) use ($tahun) {
            $subsubQuery->where('kode_anggaran', 'LIKE', 'K%');
        })
        ->whereHas('pemasukanSekunder.pemasukanPrimer', function ($subsubQuery) use ($tahun) {
            $subsubQuery->where('tahun', $tahun);
        })
        ->sum('jumlah');

        // Mengembalikan respons dalam format JSON
        $totalmasuk = number_format($jumlahmasuk,0,',','.');
        $totalkeluar = number_format($jumlahkeluar,0,',','.');
        return response()->json(['jumlahmasuk' => $totalmasuk, 'jumlahkeluar' => $totalkeluar]);
    }

    public function indexApi(Request $request){
       
        $no = 0;
        
        if ($request->ajax()) {
            $asal_dana = 'Majelis';
            $data = PemasukanPrimer::with('komisi', 'kode', 'pemasukanSekunder.pemasukanTersier', 'pemasukanSekunder')
            ->whereHas('pemasukanSekunder',function($query) use($asal_dana){
                $query->where('asal_dana',$asal_dana);
            })
            ->orderBy('tahun', 'desc')
            ->get();

            if ($request->input('tahun') != null) {
                $data = $data->where('tahun', $request->tahun);
            }
        
            $result = [];
            foreach ($data as $row) {
                $result[] = [
                    'no' => ++$no,
                    'tahun'=>$row->tahun,
                    'nama_komisi' => $row->komisi ? $row->komisi->nama_komisi : '-',
                    'kode_anggaran' => $row->kode ? $row->kode->kode_anggaran : '-',
                    'nama_pemasukan' => $row->kode ? $row->kode->nama_anggaran : $row->nama_kegiatan,
                    'rabg' => $row->pemasukanSekunder ? 'Rp. ' . number_format($row->pemasukanSekunder->rabg, 0, ',', '.') : 'Rp. 0',
                    'rabg_perubahan' => $row->pemasukanSekunder ? 'Rp. ' . number_format($row->pemasukanSekunder->rabg_perubahan, 0, ',', '.') : 'Rp. 0',
                    'waktu' => $row->waktu ? $row->waktu : '-',
                    'jumlah' => $row->pemasukanSekunder && $row->pemasukanSekunder->pemasukanTersier ?
                        'Rp. ' . number_format($row->pemasukanSekunder->pemasukanTersier->where('id_pemasukan_sekunder', $row->pemasukanSekunder->id)->sum('jumlah'), 0, ',', '.') :
                        'Rp. 0',
                    'persentase' => $this->calculatePersentase($row),
                    
                    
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

    public function tambah(){
        $title = "Tambah Rencana Anggaran Biaya Gereja";
        $kode = Kode::all();
        $data   = PemasukanPrimer::with('komisi', 'kode', 'pemasukanSekunder.pemasukanTersier', 'pemasukanSekunder');
        return view('keuangan.tambah', compact('title','data','kode'));

    }
    public function simpan(pemasukanPrimerTambahRequest $request){

        $existingPrimer = PemasukanPrimer::where('tahun', $request->tahun)
        ->where('id_MA', $request->id_MA)
        ->first();

        if ($existingPrimer) {
            
            return redirect()->route('keuangan')->with(['deleted' => 'Data Kode Anggaran Sudah Ada']);
        }

        $params = [
            'id_komisi' => $request->id_komisi,
            'status' => $request->status,
            'id_MA'     => $request->id_MA,
            'tahun'  => $request->tahun,
            'waktu'  => $request->waktu,
        ];

        $primer = PemasukanPrimer::create($params);

        $paramsSekunder = [
            'id_pemasukan_primer' =>$primer->id,
            'rabg'   => $this->parseCurrencyToNumber($request->rabg),
            'rabg_perubahan'=> $this->parseCurrencyToNumber($request->rabg_perubahan),
            'asal_dana'   => $request->asal_dana,
        ];
        PemasukanSekunder::create($paramsSekunder);

        return redirect()->route('keuangan')->with(['Success' => 'Data Berhasil di Tambahkan']);
    }



    public function tambahTransaksi(){
        $title  = "Tambah Transaksi";
        $kode   = Kode::all();
        $data   = PemasukanPrimer::with('komisi', 'kode', 'pemasukanSekunder.pemasukanTersier', 'pemasukanSekunder');

        return view('keuangan.transaksi.tambah', compact('title','data','kode'));
    }


    public function saveTransaksi(pemasukanTersierTambahRequest $request){
        $komisi = $request->id_komisi;
        $status = $request->status;
        $id_MA = $request->id_MA;
        $tahun = $request->tahun;
        

        $existingData = PemasukanPrimer::where('id_komisi', $komisi)
            ->where('status', $status)
            ->where('id_MA', $id_MA)
            ->where('tahun', $tahun)
            ->first();


     
                $id = $existingData->id;
                $asal_dana = $request->asal_dana;
            
                if ($existingData) {
                    $existingDataSekunder = PemasukanSekunder::where('id_pemasukan_primer', $id)
                        ->where('asal_dana', $asal_dana)
                        ->first();
            
                    if ($existingDataSekunder) {
                        $id = $existingDataSekunder->id;
                        $params = [
                            'id_pemasukan_sekunder' => $id,
                            'jumlah' => $this->parseCurrencyToNumber($request->jumlah),
                            'tanggal_transaksi' => date("Y-m-d", strtotime($request->tanggal_transaksi)),
                            'tanggal_entry' => date("Y-m-d", strtotime($request->tanggal_entry)),
                            'penyerah' => $request->penyerah,
                            'penerima' => $request->penerima,
                            'person_entry' => $request->person_entry,
                            'keterangan' => $request->keterangan
                        ];
                        PemasukanTersier::create($params);
                        return redirect()->route('keuangan')->with(['Success' => 'Data Berhasil Di tambahkan!']);

                    }
                    else{
                        $id = $existingData->id;
                        $param_sekunder =[
                            'id_pemasukan_primer' => $id,
                            'asal_dana'=>$request->asal_dana
                        ];
                        $dana_sekunder = PemasukanSekunder::create($param_sekunder);

                        $id_sekunder = $dana_sekunder->id;

                        $param_tersier = [
                            'id_pemasukan_sekunder' => $id_sekunder,
                            'keterangan' => $request->keterangan,
                            'jumlah' => $this->parseCurrencyToNumber($request->jumlah),
                            'tanggal_transaksi' => date("Y-m-d", strtotime($request->tanggal_transaksi)),
                            'tanggal_entry' => date("Y-m-d", strtotime($request->tanggal_entry)),
                            'penyerah' => $request->penyerah,
                            'penerima' => $request->penerima,
                            'person_entry' => $request->person_entry,
                        ];
                        PemasukanTersier::create($param_tersier);
                        return redirect()->route('keuangan')->with(['Success' => 'Data Berhasil Di tambahkan!']);
                    }
                }
            else {
                $params = [
                    'id_komisi' => $request->id_komisi,
                    'id_MA' => $request->id_MA,
                    'tahun' => $request->tahun,
                    'status' => $request->status,
                    'waktu' => $request->waktu,
                ];
            
                $pemasukan = PemasukanPrimer::create($params);
            
                $params = [
                    'id_pemasukan_primer' => $pemasukan->id,
                    'rabg' => $request->rabg,
                    'rabg_perubahan' => $request->rabg_perubahan,
                    'asal_dana' => $request->asal_dana,
                ];
                $pemasukanSekunder = PemasukanSekunder::create($params);
            
                $params = [
                    'id_pemasukan_sekunder' => $pemasukanSekunder->id,
                    'jumlah' => $this->parseCurrencyToNumber($request->jumlah),
                    'tanggal_transaksi' => date("Y-m-d", strtotime($request->tanggal_transaksi)),
                    'tanggal_entry' => date("Y-m-d", strtotime($request->tanggal_entry)),
                    'penyerah' => $request->penyerah,
                    'penerima' => $request->penerima,
                    'person_entry' => $request->person_entry,
                    'keterangan' => $request->keterangan
                ];
                PemasukanTersier::create($params);
                return redirect()->route('keuangan')->with(['success' => 'Data Berhasil Di tambahkan!']);
            }
        
    }
    
    private function parseCurrencyToNumber($currency){
        // Hapus semua karakter non-angka
        $cleaned = preg_replace("/[^0-9]/", "", $currency);

        // Konversi string menjadi integer
        return (int)$cleaned;
    }


    public function editrabg ($id){
        $title = "Edit RABG";
        $data = PemasukanPrimer::find($id);
        $komisi = Komisi::all();
        $kode = Kode::all();
        $idS  = PemasukanSekunder::with('pemasukanPrimer')->where('id_pemasukan_primer', $id)->first();

        return view('keuangan.edit',compact('title','data','komisi','kode','idS'));

    }
    public function updaterabg(pemasukanPrimerUpdateRequest $request){
        $id = $request->id_pemasukan;
        $check = PemasukanPrimer::find($id);


       $check->id_komisi = $request->id_komisi;
       $check->status    = $request->status;
       $check->id_MA     = $request->id_MA;
       $check->tahun     = $request->tahun;

       $check->save();

       $idSekunder    = $request->id_sekunder;
       $checksekunder = PemasukanSekunder::find($idSekunder);

       $checksekunder->waktu = $request->waktu;
       $checksekunder->rabg  = $request->rabg;
       $checksekunder->rabg_perubahan = $this->parseCurrencyToNumber($request->rabg);
       $checksekunder->asal_dana   = $this->parseCurrencyToNumber($request->rabg_perubahan);

       $checksekunder->save();
       return redirect()->route('keuangan')->with(['Success' => 'Data Berhasil Update']);

    }
    public function delete($id){
        $id = decrypt($id);
        $delete = PemasukanTersier::find($id);
        $delete->delete();
        return redirect()->route('keuangan')->with(['Deleted'=>'Data Terhapus']);
    }
    
}
  


 
   
