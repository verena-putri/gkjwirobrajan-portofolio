<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Crypt;
use App\Http\Requests\komisiTambahRequest;
use App\Http\Requests\komisiUpdateRequest;
use App\Http\Requests\pemasukanPrimerTambahRequest;
use App\Http\Requests\pemasukanPrimerUpdateRequest;
use App\Http\Requests\pemasukanSekunderTambahRequest;
use App\Http\Requests\pemasukanTersierTambahRequest;
use App\Http\Requests\transaksiPemasukanUpdateRequest;
use App\Models\Komisi;
use App\Models\PemasukanPrimer;
use App\Models\PemasukanSekunder;
use App\Models\PemasukanTersier;
use App\Models\Golongan;
use App\Models\Bidang;
use App\Models\Kode;
use App\Models\Evaluasi;
use App\Models\Personalia;
use Illuminate\Support\Facades\DB;

use DataTables;

class KomisiController extends Controller
{
    public function showDetail($id, Request $request){
        $det_komisi = Komisi::find($id);

        if ($request->ajax()){
            if ($request->input('table') === 'detail') {
                $no = 1;

                $tahun_detail = $request->tahun_detail;
                $transaksi_sekunder = PemasukanSekunder::with('pemasukanPrimer.kode', 'pemasukanPrimer.komisi', 'pemasukanPrimer', 'pemasukanTersier')
                ->whereHas('pemasukanPrimer', function ($query) use ($id, $tahun_detail) {
                    $query->where('id_komisi', $id);
                    if ($tahun_detail) {
                        $query->where('tahun', $tahun_detail);
                    }
                });

                if($request->search['value']){
                    $kata_kunci = $request->search['value'];
                    // $transaksi_sekunder->havingRaw('persentase LIKE ?', ['%'.$kata_kunci.'%']);
                    $transaksi_sekunder->where(function($query)use($kata_kunci){
                        $query->where('rabg','LIKE','%'.$kata_kunci.'%')
                        ->orWhere('rabg_perubahan','LIKE','%'.$kata_kunci.'%')
                        ->orWhere('asal_dana','LIKE','%'.$kata_kunci.'%')
                        ->orWhereHas('pemasukanPrimer.kode',function ($query) use($kata_kunci){
                            $query->where('kode_anggaran','LIKE','%'.$kata_kunci.'%');
                        })
                        ->orWhereHas('pemasukanPrimer.kode',function($query) use ($kata_kunci){
                            $query->where('nama_anggaran','LIKE','%'.$kata_kunci.'%');
                        })
                        ->orWhereHas('pemasukanPrimer',function($query) use ($kata_kunci){
                            $query->where('waktu','LIKE','%'.$kata_kunci.'%');
                        })
                        ->orWhereHas('pemasukanTersier',function($query) use ($kata_kunci){
                            $query->where('jumlah','LIKE','%'.$kata_kunci.'%');
                        });
                    });
                }


                return DataTables::of($transaksi_sekunder)
                ->addIndexColumn()
                ->addColumn('no',function () use(&$no){
                    return $no++;
                })
                ->addColumn('nama_komisi', function($row){
                    return $row->pemasukanPrimer ? ($row->pemasukanPrimer->komisi ? $row->pemasukanPrimer->komisi->nama_komisi : '-') : '-';
                })
                ->addColumn('kode_anggaran', function($row){
                    return $row->pemasukanPrimer ? ($row->pemasukanPrimer->kode ? $row->pemasukanPrimer->kode->kode_anggaran : '-') : '-';
                })
                ->addColumn('nama_pemasukan', function($row){
                    return $row->pemasukanPrimer ? ($row->pemasukanPrimer->kode ? $row->pemasukanPrimer->kode->nama_anggaran : '-') : '-';
                })
                ->addColumn('rabg', function($row){
                    return 'Rp. ' . number_format($row->rabg ?? 0, 0, ',', '.');
                })
                ->addColumn('rabg_perubahan', function($row){
                    return 'Rp. ' . number_format($row->rabg_perubahan ?? 0, 0, ',', '.');
                })
                ->addColumn('asal_dana', function($row){
                    return $row->asal_dana ?? '-';
                })
                ->addColumn('waktu', function($row){
                    return $row->pemasukanPrimer ? $row->pemasukanPrimer->waktu : '-';
                })
                ->addColumn('jumlah', function($row) {
                    return 'Rp. ' . ($row->pemasukanTersier ? number_format($row->pemasukanTersier->sum('jumlah'), 0, ',', '.') : '0');
                })
                
                ->addColumn('persentase', function ($row) {
                    $rabg_perubahan = $row->rabg_perubahan ?? 0;
                    $total = $row->pemasukanTersier ? $row->pemasukanTersier->sum('jumlah') : 0;
                
                    if ($rabg_perubahan != 0) {
                        $persentase = ($total / $rabg_perubahan) * 100;
                        return number_format($persentase, 2) . '%';
                    } else {
                        return '-';
                    }
                })
                ->addColumn('action', function($row){
                    $btn = '<a href="'.url('/komisi/transaksi/edit/'.$row->id).'" class="edit btn btn-primary btn-sm" style ="width:100px;">Edit</a><br><br> ';
                    $btn.= '<a href="'.'href_delete_here'.'" onclick="return confirm(\'Anda yakin akan menghapus pemasukan '.$row->nama_pemasukan.'?\')" class="edit btn btn-danger btn-sm" style ="width:100px;">Hapus</a>';
            
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
            
            }
        else if ($request->input('table') ==='detevaluasi'){
            $tahun_evaluasi = $request->tahun_evaluasi;
            $evaluasi = Evaluasi::where('id_komisi',$id);
            if ($tahun_evaluasi){
                $evaluasi->where('tahun',$tahun_evaluasi);
            }
            $no = 1;
            return DataTables::of($evaluasi)
            ->addIndexColumn()
            ->addColumn('no', function() use (&$no) {
                return $no++;
            })
            ->addColumn('action', function($row){
                $btn = '<a href="'.url('/evaluasi/'.$row->id).'" class="edit btn btn-primary btn-sm" style ="width:100px;">Edit</a><br><br> ';

                $btn .= '<a href="'.url('/evaluasi/delete/'.$row->id).'" onclick="return confirm(\'Anda yakin akan menghapus  '.'?\')" class="edit btn btn-danger btn-sm" style ="width:100px;">Hapus</a>';
                    return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }else if($request->input('table')==='detpersonalia'){
            $personalia = Personalia::where('id_komisi',$id);
            $no = 1;
            return DataTables::of($personalia)
         
            ->addIndexColumn()
            ->addColumn('no', function() use (&$no) {
                return $no++;
            })
            ->addColumn('action', function($row){
                $btn = '<a href="'.url('/personalia/'.$row->id).'" class="edit btn btn-primary btn-sm" style ="width:100px;">Edit</a><br><br> ';

                $btn .= '<a href="'.url('/personalia/delete/'.$row->id).'" onclick="return confirm(\'Anda yakin akan menghapus  '.'?\')" class="edit btn btn-danger btn-sm" style ="width:100px;">Hapus</a>';
                    return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
         }
        }
        // dd($pemasukan);
        return view('komisi.detail.komisidetail', compact('det_komisi'));
    }

    public function tambahDetail($id){
       
        $title = "Tambah Transaksi";
        // $primer = PemasukanPrimer::all();
        
        $komisi  = Komisi::find($id);
        // dd($komisi);
        $kode =Kode::all();
        return view('komisi.transaksi.tambah', compact('title','komisi','kode'));

    }

    public function simpanDetailTransaksi( pemasukanPrimerTambahRequest $request){
        
        $komisi = $request->id_komisi;
        $status = $request->status;
        $id_MA  = $request->id_MA;
        $tahun  = $request->tahun;
        $waktu = $request->waktu;

        $existingData = PemasukanPrimer::where('id_komisi',$komisi)
        ->where('status',$status)
        ->where('id_MA',$id_MA)
        ->where('tahun',$tahun)
        ->first();
        
        if($existingData){
            $id         = $existingData->id;
            $cetak_sekunder =[
                'id_pemasukan_primer'=>$id,
                'rabg'=>$this->parseCurrencyToNumber($request->rabg),
                'rabg_perubahan'=>$this->parseCurrencyToNumber($request->rabg_perubahan),
                'asal_dana'=>$request->asal_dana
            ];
            $pemasukan_sekunder = PemasukanSekunder::create($cetak_sekunder);

            $cetak_tersier = [
                'id_pemasukan_sekunder'=>$pemasukan_sekunder->id,
                'jumlah' =>$this->parseCurrencyToNumber($request->jumlah),
                'tanggal_transaksi'=>date("Y-m-d",strtotime($request->tanggal_transaksi)),
                'tanggal_entry'=>date("Y-m-d",strtotime($request->tanggal_entry)),
                'penyerah'=>$request->penyerah,
                'penerima'=>$request->penerima,
                'person_entry'=>$request->person_entry,
                'keterangan'=>$request->keterangan
            ];
            PemasukanTersier::create($cetak_tersier);

            return redirect()->route('detail_komisi',  ['id' => $request->id_komisi]);
        }
       
        
        else{
            $params =[
                'id_komisi'=>$request->id_komisi,
                'id_MA'=>$request->id_MA,
                'tahun'=>$request->tahun,
                'status'=>$request->status,
                'waktu' =>$request->waktu
            ];
            $pemasukan_primer = PemasukanPrimer::create($params);

            $createSekunder =[
                'id_pemasukan_primer'=>$pemasukan_primer->id,
                'rabg'=>$this->parseCurrencyToNumber($request->rabg),
                'rabg_perubahan'=>$this->parseCurrencyToNumber($request->rabg_perubahan),
                'asal_dana'=>$request->asal_dana
            ];
            $pemasukan_sekunder = PemasukanSekunder::create($createSekunder);

            $createTersier =[
                'id_pemasukan_sekunder'=>$pemasukan_sekunder->id,
                'jumlah' =>$this->parseCurrencyToNumber($request->jumlah),
                'tanggal_transaksi'=>date("Y-m-d",strtotime($request->tanggal_transaksi)),
                'tanggal_entry'=>date("Y-m-d",strtotime($request->tanggal_entry)),
                'penyerah'=>$request->penyerah,
                'penerima'=>$request->penerima,
                'person_entry'=>$request->person_entry,
                'keterangan'=>$request->keterangan
            ];
            PemasukanTersier::create($createTersier);
        }
        return redirect()->route('detail_komisi',  ['id' => $request->id_komisi]);
    }

    public function saveDetail(pemasukanTersierTambahRequest $request){
        // $idS =AnggaranSekunder::find($id);
        // dd($idS);
        $params = [
            'id_pemasukan_sekunder' =>$request->id_pemasukan_sekunder ,
            'jumlah' =>  $this->parseCurrencyToNumber($request->jumlah),
            'tanggal_transaksi'=>date("Y-m-d",strtotime($request->tanggal_transaksi)),
            'penyerah'=>$request->penyerah,
            'penerima'=>$request->penerima,
            'keterangan'=>$request->keterangan
        ];

       
            PemasukanTersier::create($params);
        // }

        return redirect()->route('pemasukan')->with(['Success' => 'Data Berhasil Di tambahkan!']);

    }

    public function index(Request $request){
        $title = "Data Komisi";
        return view('komisi.index', compact('title'));
    }
    public function indextable (Request $request){
        $komisi = Komisi::leftJoin('bidangs','komisis.id_bidang','=','bidangs.id')
        ->leftJoin('golongans','komisis.id_golongan','=','golongans.id')
        ->select('bidangs.nama_bidang','golongans.nama_golongan','golongans.status_golongan','komisis.id','komisis.nama_komisi','komisis.detail_tugas','komisis.visi_misi');

        if($request->search['value']){
            $kata_kunci = $request->search['value'];
            $komisi->where(function ($query) use($kata_kunci){
                $query->where('komisis.nama_komisi','LIKE','%'.$kata_kunci.'%')
                ->orWhere('komisis.detail_tugas','LIKE','%'.$kata_kunci.'%')
                ->orWhere('komisis.visi_misi','LIKE','%'.$kata_kunci.'%')
                ->orWhere('bidangs.nama_bidang','LIKE','%'.$kata_kunci.'%')
                ->orWhere('golongans.nama_golongan','LIKE','%'.$kata_kunci.'%')
                ->orWhere('golongans.status_golongan','LIKE','%'.$kata_kunci.'%');
            });
        }
        $countdata = $komisi->count();
        $start = $request->input('start');
        $length = $request->input('length');

        $komisi = $komisi->skip($start)->take($length);
        $komisi = $komisi->get();

        $komisi->transform(function($row,$index) use ($start){
            $no = $index + $start + 1; 
            $row->no = $no;
            $encryptedId = Crypt::encrypt($row->id); 
            $btn = '<a href="'.url('/komisi/'.$encryptedId).'" class="edit btn btn-primary btn-sm" style ="width:100px;">Edit</a>';
            $btn .= '&nbsp';
            $btn .= '<a href="'.url('/komisi/delete/'.$encryptedId).'" onclick="return confirm(\'Anda yakin akan menghapus?\')" class="edit btn btn-danger btn-sm" style ="width:100px;">Hapus</a>';
            $row->action = $btn;
            return $row; // return row yang telah ditambahkan kolom 'no' dan 'action'
        });

        return response()->json([
            "draw" => $request->draw,
            "recordsTotal" => $countdata,
            "recordsFiltered" => $countdata,
            "data"=>$komisi
        ]);
    }

    public function simpan(komisiTambahRequest $request){
     
        $params = [
            'nama_komisi' => $request->nama_komisi,
            'id_bidang' => $request->id_bidang,
            'id_golongan'=>$request->id_golongan,
            'detail_tugas'=>$request->detail_tugas,
            'visi_misi'=>$request->visi_misi,
            
        ];

        Komisi::create($params);

        return redirect()->route('komisi')->with(['Success' => 'Data Berhasil Di tambahkan!']);
    }
    //
    public function tambah(){
        $title = "Tambah Komisi";
        $bidang = Bidang::all();
        $golongan =Golongan::all();
    
        
        return view('komisi.tambah', compact('title','bidang','golongan'));
        # code...
    } 
    public function edit($encryptedId){
        $title = "Form Edit";
        $id = Crypt::decrypt($encryptedId);
        $data = Komisi::find($id);
        $bidang = Bidang::all();
        $golongan = Golongan::all();
        // dd($data);
        return view('komisi.edit', compact('title','data','bidang','golongan'));
    }
    public function update(komisiUpdateRequest $request){
        $id = $request->id_komisi;
        
        $check = Komisi::find($id);
        if (!$check) {
            return abort('404');
        }

        $checkKode = Komisi::where('nama_komisi', $request->nama_komisi)->first();
        $checkName = Komisi::where('id_bidang',$request->id_bidang)->first();

        if ($checkKode && $checkName) {
            if ($checkKode->id != $id) {
                // $err = new MessageBag;
                // $err->add('kode_wilayah', 'kode wilayah sudah terpakai');
                $err = new MessageBag;
                $err->add('nama_komisi', 'Nama Komisi sudah ada');
                return redirect()->back()->withErrors($err)->withInput();
            }
        }
        $check->nama_komisi = $request->nama_komisi;
        $check->id_bidang = $request->id_bidang;
        $check->id_golongan = $request->id_golongan;
        $check->detail_tugas=$request->detail_tugas;
        $check->visi_misi=$request->visi_misi;
     


        $check->save();

        return redirect()->route('komisi')->with(['success' => 'Data Berhasil Diupdate']);


        }
        public function delete($encryptedId){
            $id = Crypt::decrypt($encryptedId);
            $del = Komisi::find($id); 
            $del->delete();
            return redirect('/komisi')->with('deleted','Data terhapus!');

        }
        private function parseCurrencyToNumber($currency)
        {
            // Hapus semua karakter non-angka
            $cleaned = preg_replace("/[^0-9]/", "", $currency);

            // Konversi string menjadi integer
            return (int)$cleaned;
        }
}
