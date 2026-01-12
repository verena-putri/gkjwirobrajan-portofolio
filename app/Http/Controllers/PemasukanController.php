<?php

namespace App\Http\Controllers;
setlocale(LC_TIME, 'IND');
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



class PemasukanController extends Controller{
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
                    'tanggal_entry' => $row->tanggal_entry ? \Carbon\Carbon::parse($row->tanggal_entry)->formatLocalized('%d %B %Y') : '-',
                    'tanggal_transaksi' => $row->tanggal_transaksi ? \Carbon\Carbon::parse($row->tanggal_transaksi)->formatLocalized('%d %B %Y') : '-',
                    // 'kode_anggaran' => $row->pemasukanSekunder->pemasukanPrimer->kode ? $row->pemasukanSekunder->pemasukanPrimer->kode->kode_anggaran : '-',
                    'kode_anggaran' => $row->pemasukanSekunder->pemasukanPrimer->kode ? ucfirst($row->pemasukanSekunder->pemasukanPrimer->kode->kode_anggaran) : '-',
                    'nama_pemasukan' => $row->pemasukanSekunder->pemasukanPrimer->kode ? $row->pemasukanSekunder->pemasukanPrimer->kode->nama_anggaran :'-',
                    'keterangan' => $row->keterangan ? $row->keterangan : $row->keterangan,
                    'masuk' => $row->pemasukanSekunder && $row->pemasukanSekunder->pemasukanPrimer && $row->pemasukanSekunder->pemasukanPrimer->kode && $row->pemasukanSekunder->pemasukanPrimer->kode->kode_anggaran[0] == 'M' || $row->pemasukanSekunder->pemasukanPrimer->kode->kode_anggaran[0] == 'm' ? 'Rp. ' . number_format($row->jumlah, 0, ',', '.') : 'Rp. 0',
                    'keluar' => $row->pemasukanSekunder && $row->pemasukanSekunder->pemasukanPrimer && $row->pemasukanSekunder->pemasukanPrimer->kode && $row->pemasukanSekunder->pemasukanPrimer->kode->kode_anggaran[0] == 'K' || $row->pemasukanSekunder->pemasukanPrimer->kode->kode_anggaran[0] == 'k'? 'Rp. ' . number_format($row->jumlah, 0, ',', '.') : 'Rp. 0',
                    'penyerah' => $row->penyerah ? $row->penyerah : $row->penyerah,
                    'penerima' => $row->penerima ? $row->penerima : $row->penerima,
                    'person_entry' => $row->person_entry ? $row->person_entry : $row->person_entry,
                    // 'dokumen' => $row->dokumen ? $row->dokumen : $row->dokumen,
                    'action' => '<a href="' . url('/transaksi_keuangan/' . encrypt($row->id)) . '" class="edit btn bg-blue btn-sm" style ="width:100px; margin-right:4px;">Edit</a>'.
                    '<a href="#" data-id ="'. encrypt($row->id).'"  class="delete btn bg-red btn-sm" style ="width:100px;">Hapus</a>'
                ];
            }
            $start = $request->get('start');
            $length = $request->get('length');
            // $search = (isset($filter['value']))? $filter['value'] : false;
    
            $total = count($result); // get your total no of data;
            $result = array_slice($result, $start, $length);

            foreach ($data as $row) {
                $totalMasuk += $row->pemasukanSekunder && $row->pemasukanSekunder->pemasukanPrimer && $row->pemasukanSekunder->pemasukanPrimer->kode && $row->pemasukanSekunder->pemasukanPrimer->kode->kode_anggaran[0] == 'M' || $row->pemasukanSekunder->pemasukanPrimer->kode->kode_anggaran[0] == 'm' ? $row->jumlah : 0;
                $totalKeluar += $row->pemasukanSekunder && $row->pemasukanSekunder->pemasukanPrimer && $row->pemasukanSekunder->pemasukanPrimer->kode && $row->pemasukanSekunder->pemasukanPrimer->kode->kode_anggaran[0] == 'K' || $row->pemasukanSekunder->pemasukanPrimer->kode->kode_anggaran[0] == 'k'  ? $row->jumlah : 0;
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
        $kode = Kode::get();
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
    
    public function getKode(Request $request){
        $tahun = $request->input('year');
        $kodeanggaran = Kode::where('tahun_kode', $tahun)->get();

        return response()->json($kodeanggaran);
    }
    public function getKodeForAnggaran(Request $request){
        $tahun = $request->input('tahun');
        $kodeAnggaran = Kode::where('tahun_kode', $tahun)->get();

        return response()->json($kodeAnggaran);
    }

    public function getJumlahMasukKeluar(Request $request){
        $tahun = $request->get('tahun');

        // Query untuk mengambil jumlah masuk berdasarkan tahun dan kode anggaran dimulai dengan 'M'
        $jumlahmasuk = PemasukanTersier::whereHas('pemasukanSekunder.pemasukanPrimer.kode', function ($subsubQuery) use ($tahun) {
            $subsubQuery->where('kode_anggaran', 'LIKE', 'M %')
            ->orWhere('kode_anggaran','LIKE','m%');
        })
        ->whereHas('pemasukanSekunder.pemasukanPrimer', function ($subsubQuery) use ($tahun) {
            $subsubQuery->where('tahun', $tahun);
        })
        ->sum('jumlah');

        // Query untuk mengambil jumlah keluar berdasarkan tahun dan kode anggaran dimulai dengan 'K'
        $jumlahkeluar = PemasukanTersier::whereHas('pemasukanSekunder.pemasukanPrimer.kode', function ($subsubQuery) use ($tahun) {
            $subsubQuery->where('kode_anggaran', 'LIKE', 'K%')
            ->orWhere('kode_anggaran','LIKE','k%');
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
            
                if ($request->input('kodeanggaran') != null) {
                    $data = $data->where('id_MA', $request->kodeanggaran);
                }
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
                    'action' => '<a href="' . url('/rabg/' . encrypt($row->id)) . '" class="edit btn bg-blue btn-sm" style ="width:100px; margin-right:4px;">Edit</a>'.
                    '<a href="#" data-id ="'. encrypt($row->id).'"  class="delete btn bg-red btn-sm" style ="width:100px;">Hapus</a>'
                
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
        // $tanggal_transaksi = $this->convertToYMD($request->tanggal_transaksi); 
        // $tanggal_entry = $this->convertToYMD($request->tanggal_entry);
        // dd($tanggal_entry);
        
        $existingData = PemasukanPrimer::where('id_komisi', $komisi)
            ->where('status', $status)
            ->where('id_MA', $id_MA)
            ->where('tahun', $tahun)
            ->first();
    
        if ($existingData) {
            $id = $existingData->id;
            $asal_dana = $request->asal_dana;
            $existingDataSekunder = PemasukanSekunder::where('id_pemasukan_primer', $id)
                ->where('asal_dana', $asal_dana)
                ->first();
    
            if ($existingDataSekunder) {
                $id = $existingDataSekunder->id;
            } else {
                $id = $existingData->id;
                $param_sekunder =[
                    'id_pemasukan_primer' => $id,
                    'asal_dana'=>$request->asal_dana
                ];
                $dana_sekunder = PemasukanSekunder::create($param_sekunder);
    
                $id = $dana_sekunder->id;
            }
        } else {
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
        
            $id = $pemasukanSekunder->id;
        }
        $pathsToFiles = [];
        if ($request->hasFile('dokumen')) {
            $files = $request->file('dokumen');
            foreach ($files as $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads'), $fileName);
                $pathsToFiles[] = 'uploads/' . $fileName;
            }
        }
        $dokumenString = implode(',', $pathsToFiles);
        
        $param_tersier = [
            'id_pemasukan_sekunder' => $id,
            'keterangan' => $request->keterangan,
            'jumlah' => $this->parseCurrencyToNumber($request->jumlah),
            'tanggal_transaksi' => $this->convertToYMD($request->tanggal_transaksi),
            'tanggal_entry' =>$this->convertToYMD($request->tanggal_entry),
            'penyerah' => $request->penyerah,
            'penerima' => $request->penerima,
            'person_entry' => $request->person_entry,
            'dokumen' => $dokumenString,
        ];
    
        PemasukanTersier::create($param_tersier);
    
        return redirect()->route('keuangan')->with(['Success' => 'Data Berhasil Di tambahkan!']);
    }
    
    private function convertToYMD($tanggal) {
        $parts = explode(' ', $tanggal);
        
        $day = $parts[0];
        $month = $this->getMonthIndex($parts[1]) + 1;
        $year = $parts[2];
    
        $dateObject = new \DateTime("$year-$month-$day");
    
        $formattedDate = $dateObject->format('Y-m-d');
        
        return $formattedDate;
    }
    
    private function getMonthIndex($monthName) {
        $months = array(
            'Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4,
            'Mei' => 5, 'Juni' => 6, 'Juli' => 7, 'Augustus' => 8,
            'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 11
        );
        
        return $months[$monthName];
    }
    
    private function parseCurrencyToNumber($currency){
        // Hapus semua karakter non-angka
        $cleaned = preg_replace("/[^0-9]/", "", $currency);

        // Konversi string menjadi integer
        return (int)$cleaned;
    }


    public function editrabg ($id){
        $title = "Form Edit Rencana Anggaran Belanja Gereja (RABG)";
        $id = decrypt($id);
        $data = PemasukanPrimer::find($id);
        $komisi = Komisi::all();
        $kode = Kode::all();
        $idS  = PemasukanSekunder::with('pemasukanPrimer')->where('id_pemasukan_primer', $id)->first();
        // dd($data);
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
        return redirect()->route('keuangan')->with(['deleted'=>'Data Terhapus']);
    }
    
}
  


 
   
