<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use App\Models\Komisi;
use App\Models\Pepanthan;
use App\Models\PepanthanPersonalia;
use App\Models\PepanthanRencanaRealisasi;
use App\Models\PepanthanEvaluasi;
use App\Http\Requests\pepanthanPersonaliaTambahRequest;
use App\Http\Requests\pepanthanPersonaliaUpdateRequest;
use App\Http\Requests\pepanthanRencanaRealisasiTambahRequest;
use App\Http\Requests\pepanthanRencanaRealisasiUpdateRequest;
use App\Http\Requests\pepanthanEvaluasiTambahRequest;
use App\Http\Requests\pepanthanEvaluasiUpdateRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use DataTables;

class PepanthanController extends Controller
{
    public function index(){
        return view('pepanthan.index');
    }
    public function indexAPI(Request $request){
        $pepanthan = Pepanthan::with('komisi');

        $countdata = $pepanthan->count();
        $start     = $request->input('start');
        $length    = $request->input('length');

        $pepanthan = $pepanthan->skip($start)->take($length);
        $pepanthan = $pepanthan->get();

        $pepanthan->transform(function($row,$index) use($start){
            $no = $index + $start + 1;
            $row->no = $no;
            if(!empty($row->id_komisi)){
                $id_komisi = json_decode($row->id_komisi);
                if(!is_null($id_komisi)){
                    $nama_komisi = Komisi::whereIn('id', $id_komisi)->pluck('nama_komisi')->implode(', ');
    
                    $encryptedId = Crypt::encrypt($row->id); 
                    $btn = '<a href="'.url('/pepanthan/'.$encryptedId).'" class="edit btn bg-blue btn-sm" style="width: 100px;margin-right:2px;">Edit</a>';
                    // $btn .= '&nbsp';
                    $btn .= '<a href="#" data-id="'.encrypt($row->id).'" class=" delete_pepanthan btn bg-red btn-sm" style ="width:100px;">Hapus</a>';
                    $row->action = $btn;
                    $row->nama_komisi = $nama_komisi;

                }
            }
            return $row; 

        });
        return response()->json([
            "draw" => $request->draw,
            "recordsTotal" => $countdata,
            "recordsFiltered"=>$countdata,
            "data"=>$pepanthan
        ]);

   
    }
    public function tambah(){
        $komisi = Komisi::where('id_bidang',7)->get();
        // dd($komisi);
        return view('pepanthan.tambah',compact('komisi'));
    }
    public function simpan(Request $request){
        $validatedData = $request->validate([
            'id_komisi' => 'required|array',
            'id_komisi.*' => 'exists:komisis,id', // Pastikan setiap nilai dalam array ada di database
            'nama_pepanthan' => 'required|string',
            'detail_tugas' => 'required|string',
            'visi_misi' => 'required|string',
        ]);
    
        $id_komisi = implode(',', $request->id_komisi);
        $params = [
            'id_komisi' => json_encode($request->id_komisi), // Mengonversi array menjadi JSON
            'nama_pepanthan' => $request->nama_pepanthan,
            'detail_tugas' => $request->detail_tugas,
            'visi_misi' => $request->visi_misi
        ];
    
        Pepanthan::create($params);
    
        return redirect()->route('pepanthan')->with(['Success' => 'Data Berhasil Ditambahkan!']);
    }
    public function edit($encryptedId){
        $id        = Crypt::decrypt($encryptedId);
        $pepanthan = Pepanthan::find($id);
        $komisi    = Komisi::where('id_bidang',7)->get();

        return view('pepanthan.edit',compact('pepanthan','komisi'));
    }
    public function save(Request $request){

        $id     = $request->id_pepanthan;
        $check  = Pepanthan::find($id);

        $validatedData = $request->validate([
            'id_komisi' => 'required|array',
            'id_komisi.*' => 'exists:komisis,id', 
            'nama_pepanthan' => 'required|string',
            'detail_tugas' => 'required|string',
            'visi_misi' => 'required|string',
        ]);
    
        $id_komisi = implode(',', $request->id_komisi);

        if (!$check) {
            return abort('404');
        }
        $checkName = Pepanthan::where('nama_pepanthan', $request->nama_pepanthan)->first();

        if ($checkName) {
            if ($checkName->id != $id) {
                // $err = new MessageBag;
                // $err->add('kode_wilayah', 'kode wilayah sudah terpakai');
                $err = new MessageBag;
                $err->add('nama_pepanthan', 'Nama Pepanthan sudah ada');
                return redirect()->back()->withErrors($err)->withInput();
            }
        }
        $check->nama_pepanthan = $request->nama_pepanthan;
        $check->id_komisi = $request->id_komisi;
        $check->detail_tugas = $request->detail_tugas;
        $check->visi_misi=$request->visi_misi;
        $check->save();

        return redirect()->route('pepanthan')->with(['success' => 'Data Berhasil Diupdate']);

    }
    public function hapus($encryptedId){
        $id     = Crypt::decrypt($encryptedId);
        $hapus  = Pepanthan::find($id);
        $hapus->delete();
        return redirect('/pepanthan')->with('deleted','Data Berhasil di hapus');
    }
    public function indexPersonaliaAPI(Request $request){
        $personalia = PepanthanPersonalia::with('pepanthan');
        $countdata = $personalia->count();
        $start     = $request->input('start');
        $length    = $request->input('length');

        $personalia = $personalia->skip($start)->take($length);
        $personalia = $personalia->get();

        $personalia->transform(function($row,$index) use($start){
            $no = $index + $start + 1;
            $row->no = $no;
            $nama_pepanthan = $row->pepanthan->nama_pepanthan;
            $encryptedId = Crypt::encrypt($row->id); 
            $btn = '<a href="'.url('/personalia-pepanthan/'.$encryptedId).'" class="edit btn bg-blue btn-sm" style="width: 100px;margin-right:2px;">Edit</a>';
            $btn .= '&nbsp';
            $btn .= '<a href="#" data-id="'.encrypt($row->id).'" class="delete_personalia btn bg-red btn-sm" style ="width:100px;">Hapus</a>';
            $row->action = $btn;
            $row->nama_pepanthan = $nama_pepanthan;
            return $row; 

        });
        return response()->json([
            "draw" => $request->draw,
            "recordsTotal" => $countdata,
            "recordsFiltered"=>$countdata,
            "data"=>$personalia
        ]);




    }
    public function tambahPersonalia(){
        $pepanthan = Pepanthan::get();
        return view('pepanthan.personalia.tambah',compact('pepanthan'));

    }
    public function simpanPersonalia(pepanthanPersonaliaTambahRequest $request){
    
      
    
        if ($request->has('disableYear')) {
            $tahun_akhir_jabatan = "Sampai Sekarang";
        }else{
            $tahun_akhir_jabatan = $request->tahun_akhir_jabatan;
        }
    
        $params = [
            'nama_personalia' => $request->nama_personalia,
            'jabatan' =>$request->jabatan,
            'id_pepanthan'=>$request->id_pepanthan,
            'tahun_mulai_jabatan'=>$request->tahun_mulai_jabatan,
            'tahun_akhir_jabatan'=>$tahun_akhir_jabatan 
        ];
        // dd($params);
        
        $cetak = PepanthanPersonalia::create($params);
        return redirect()->route('pepanthan', ['#personalia'])->with(['success'=>'Data Berhasi di Tambahkan']);
    }
    public function editPersonalia($encryptedId){
        $id         = Crypt::decrypt($encryptedId);
        $personalia = PepanthanPersonalia::find($id);
        // dd($personalia);
        $pepanthan  = Pepanthan::get();

        return view('pepanthan.personalia.edit',compact('pepanthan','personalia'));
    }
    public function savePersonalia(pepanthanPersonaliaUpdateRequest $request){
        $id     = $request->id_personalia;
        $check  = PepanthanPersonalia::find($id);

        if(!$check){
            return abort('404');
        }
        if ($request->has('disableYear')) {
            $tahun_akhir_jabatan = "Sampai Sekarang";
        }else{
            $tahun_akhir_jabatan = $request->tahun_akhir_jabatan;
        }
        $check->nama_personalia = $request->nama_personalia;
        $check->jabatan         = $request->jabatan;
        $check->id_pepanthan    = $request->id_pepanthan;
        $check->tahun_mulai_jabatan = $request->tahun_mulai_jabatan;
        $check->tahun_akhir_jabatan = $tahun_akhir_jabatan;
        // dd($check);

        $check->save();
        return redirect()->route('pepanthan')->with(['success' =>"Data Berhasil Update"]);
    }
    public function hapusPersonalia($encryptedId){
        $id = Crypt::decrypt($encryptedId);
        $hapus = PepanthanPersonalia::find($id);
        $hapus->delete();
        return redirect('/pepanthan')->with('deleted','Data berhasil dihapus');
    }
    public function indexRencanaRealisasiAPI(Request $request){
        $rencanarealisasi = PepanthanRencanaRealisasi::with('pepanthan');
        // dd($rencanarealisasi);
        $countdata = $rencanarealisasi->count();
        $start     = $request->input('start');
        $length    = $request->input('length');

        $rencanarealisasi = $rencanarealisasi->skip($start)->take($length);
        $rencanarealisasi = $rencanarealisasi->get();

        $rencanarealisasi->transform(function($row,$index) use($start){
            $no = $index + $start + 1;
            $row->no = $no;
            $nama_pepanthan = $row->pepanthan->nama_pepanthan;
            $encryptedId = Crypt::encrypt($row->id); 
            $btn = '<a href="'.url('/rencana-realisasi-pepanthan/'.$encryptedId).'" class="edit btn bg-blue btn-sm" style="width: 100px;margin-right:2px;">Edit</a>';
            $btn .= '&nbsp';
            $btn .= '<a href="#" data-id="'.encrypt($row->id).'" class="delete_rera btn bg-red btn-sm" style ="width:100px;">Hapus</a>';
            $row->action = $btn;
            $row->nama_pepanthan = $nama_pepanthan;
            return $row; 

        });
        return response()->json([
            "draw" => $request->draw,
            "recordsTotal" => $countdata,
            "recordsFiltered"=>$countdata,
            "data"=>$rencanarealisasi
        ]);




    }
    public function tambahRera(){
        $pepanthan = Pepanthan::get();
        return view('pepanthan.rencanarealisasi.tambah',compact('pepanthan'));
    }
    public function saveRera(pepanthanRencanaRealisasiTambahRequest $request){
        $params = [
            'id_pepanthan' => $request->id_pepanthan,
            'nama_kegiatan' => $request->nama_kegiatan,
            'waktu' =>$request->waktu,
            'keterangan'=>$request->waktu,
            'tahun'=>$request->tahun
        ];

        $simpan = PepanthanRencanaRealisasi::create($params);
        return redirect()->route('pepanthan')->with(['success'=>'Data Berhasi di Tambahkan']);

    }
    public function editRera($encryptedId){
        $id               = Crypt::decrypt($encryptedId);
        $rencanarealisasi = PepanthanRencanaRealisasi::find($id);
        // dd($personalia);
        $pepanthan  = Pepanthan::get();

        return view('pepanthan.rencanarealisasi.edit',compact('pepanthan','rencanarealisasi'));

    }
    public function updateRera(pepanthanRencanaRealisasiUpdateRequest $request){
        $id     = $request->id_rencana_realisasi;
        $check  = PepanthanRencanaRealisasi::find($id);

        if(!$check){
            return abort('404');
        }
    
        $check->id_pepanthan    = $request->id_pepanthan;
        $check->nama_kegiatan   = $request->nama_kegiatan;
        $check->waktu           = $request->waktu;
        $check->keterangan      = $request->keterangan;
        $check->tahun           = $request->tahun;
        // dd($check);

        $check->save();
        return redirect()->route('pepanthan')->with(['success' =>"Data Berhasil Update"]);

    }
    public function hapusRencanaRealisasi($encryptedId){
        $id = Crypt::decrypt($encryptedId);
        $hapus = PepanthanRencanaRealisasi::find($id);
        $hapus->delete();
        return redirect('/pepanthan')->with('deleted','Data berhasil dihapus');
    }

    public function indexEvaluasiAPI(Request $request){
        $evaluasi = PepanthanEvaluasi::with('pepanthan');
        $countdata = $evaluasi->count();
        $start     = $request->input('start');
        $length    = $request->input('length');

        $evaluasi = $evaluasi->skip($start)->take($length);
        $evaluasi = $evaluasi->get();

        $evaluasi->transform(function($row,$index) use($start){
            $no = $index + $start + 1;
            $row->no = $no;
            $nama_pepanthan = $row->pepanthan->nama_pepanthan;
            $encryptedId = Crypt::encrypt($row->id); 
            $btn = '<a href="'.url('/evaluasi-pepanthan/'.$encryptedId).'" class="edit btn btn-primary btn-sm" style="width: 100px;">Edit</a>';
            $btn .= '&nbsp';
            $btn .= '<a href="#" data-id="'.encrypt($row->id).'" class="delete_evaluasi btn btn-danger btn-sm" style ="width:100px;">Hapus</a>';
            $row->action = $btn;
            $row->nama_pepanthan = $nama_pepanthan;
            return $row; 

        });
        return response()->json([
            "draw" => $request->draw,
            "recordsTotal" => $countdata,
            "recordsFiltered"=>$countdata,
            "data"=>$evaluasi
        ]);




    }
    
    public function tambahEvaluasi(){
        $pepanthan = Pepanthan::get();
        return view('pepanthan.evaluasi.tambah',compact('pepanthan'));
    }
    public function simpanEvaluasi(pepanthanEvaluasiTambahRequest $request){
        $params = [
            'id_pepanthan' => $request->id_pepanthan,
            'hasil_evaluasi' => $request->hasil_evaluasi,
            'tahun_evaluasi' =>$request->tahun_evaluasi,
           
        ];

        $simpan = PepanthanEvaluasi::create($params);
        return redirect()->route('pepanthan')->with(['success'=>'Data Berhasi di Tambahkan']);

    }
    public function editEvaluasi($encryptedId){
        $id               = Crypt::decrypt($encryptedId);
        $evaluasi = PepanthanEvaluasi::find($id);
        // dd($personalia);
        $pepanthan  = Pepanthan::get();

        return view('pepanthan.evaluasi.edit',compact('pepanthan','evaluasi'));

    }
    public function updateEvaluasi(pepanthanEvaluasiUpdateRequest $request){
        $id     = $request->id_evaluasi;
        $check  = PepanthanEvaluasi::find($id);

        if(!$check){
            return abort('404');
        }
    
        $check->id_pepanthan    = $request->id_pepanthan;
        $check->hasil_evaluasi  = $request->hasil_evaluasi;
        $check->tahun_evaluasi  = $request->tahun_evaluasi;
  
        // dd($check);

        $check->save();
        return redirect()->route('pepanthan')->with(['success' =>"Data Berhasil Update"]);

    }
    public function hapusEvaluasi($encryptedId){
        $id = Crypt::decrypt($encryptedId);
        $hapus = PepanthanEvaluasi::find($id);
        $hapus->delete();
        return redirect('/pepanthan')->with('deleted','Data berhasil dihapus');
    }
    

 
    
}
