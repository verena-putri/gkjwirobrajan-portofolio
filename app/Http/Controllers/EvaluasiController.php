<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Komisi;
use Illuminate\Support\MessageBag;
use App\Models\Evaluasi;
use App\Http\Requests\evaluasiTambahRequest;
use App\Http\Requests\evaluasiUpdateRequest;
use Illuminate\Support\Facades\Crypt;
use DataTables;


class EvaluasiController extends Controller{
    
    public function index(Request $request){
        $title = "Data Evaluasi";
        $komisi = Komisi::all();
      
        return view('evaluasi.index', compact('title','komisi'));
    }
    public function indextable(Request $request){
        $evaluasi = Evaluasi::leftJoin('komisis','evaluasis.id_komisi','=','komisis.id')
        ->select('evaluasis.hasil_evaluasi','komisis.nama_komisi','evaluasis.tahun','evaluasis.id');
       

        $tahun_evaluasi = $request->tahun_evaluasi;
        $id_komisi = $request->id_komisi;

        if ($tahun_evaluasi && $id_komisi) {
            $evaluasi->where('tahun', $tahun_evaluasi)
            ->where('id_komisi', $id_komisi);
        }elseif ($tahun_evaluasi) {
            $evaluasi->where('tahun', $tahun_evaluasi);
        }

        if($request->search['value']){
            $kata_kunci = $request->search['value'];
            $evaluasi->where(function($query) use ($kata_kunci){
                $query->where('evaluasis.hasil_evaluasi','LIKE','%'.$kata_kunci.'%')
                ->orWhere('komisis.nama_komisi','LIKE','%'.$kata_kunci.'%')
                ->orWhere('evaluasis.tahun','LIKE','%'.$kata_kunci.'%');
            });
        }
        $countdata = $evaluasi->count();
        $start = $request->input('start');
        $length = $request->input('length');

        $evaluasi = $evaluasi->skip($start)->take($length);
        $evaluasi = $evaluasi->get();

        $evaluasi->transform(function($row, $index)use($start){
            $no = $index + $start + 1; 
            $row->no = $no; 
            $encryptedId = Crypt::encrypt($row->id); 
            $btn = '<a href="' . url('/evaluasi/' . $encryptedId) . '" class="edit btn btn-primary btn-sm" style ="width:100px;">Edit</a>';
            $btn .= '&nbsp';
            $btn .= '<a href="'.url('/evaluasi/delete/'.$encryptedId).'" onclick="return confirm(\'Anda yakin akan menghapus evaluasi dari '.$row->nama_komisi.'?\')" class="edit btn btn-danger btn-sm" style ="width:100px;">Hapus</a>';
            $row->action = $btn;
            return $row;
        });

        return response()->json([
            "draw" =>$request->draw,
            "recordsTotal"=>$countdata,
            "recordsFilteres"=>$countdata,
            "data"=>$evaluasi
        ]);
    }

    public function edit($encryptedId){
        $title  = "Form Edit Evaluasi";
        $id     = Crypt::decrypt($encryptedId);
        $data   = Evaluasi::find($id);
        $komisi = Komisi::all();
        // dd($data);
        return view('evaluasi.edit', compact('title','data','komisi'));
    }
    public function simpan(evaluasiTambahRequest $request)
    {
     
        $params = [
            'id_komisi' => $request->id_komisi,
            'hasil_evaluasi' => $request->hasil_evaluasi,
            'tahun'=>$request->tahun
        ];

        Evaluasi::create($params);

        return redirect()->route('evaluasi')->with(['Success' => 'Data Berhasil Di tambahkan!']);
    }
    //
    public function tambah(){
        $title = "Tambah Evaluasi";
        $komisi = Komisi::all();
        
        return view('evaluasi.tambah', compact('title','komisi'));
        # code...
    }
   
    public function update(evaluasiUpdateRequest $request){
        $id = $request->id_evaluasi;
        
        $check = Evaluasi::find($id);
        if (!$check) {
            return abort('404');
        }

        $checkKomisi = Evaluasi::where('id_komisi', $request->id_evaluasi)->first();
        $checkHasil = Evaluasi::where('hasil_evaluasi', $request->hasil_evaluasi)->first();
        $checkTahun = Evaluasi::where('tahun', $request->tahun)->first();
        if ($checkHasil && $checkTahun&& $checkKomisi) {
            if ($checkKode->id != $id) {
      
                $err = new MessageBag;
                $err->add('hasil_evaluasi', 'Coba cek kembali');
                return redirect()->back()->withErrors($err)->withInput();
            }
        }
        $check->id_komisi = $request->id_komisi;
        $check->hasil_evaluasi = $request->hasil_evaluasi;
        $check->tahun = $request->tahun;

        $check->save();

        return redirect()->route('evaluasi')->with(['success' => 'Data Berhasil Diupdate']);
        }
        public function delete($encryptedId){
            $id = Crypt::decrypt($encryptedId);
            $del = Evaluasi::find($id); 
            $del->delete();
            return redirect('/evaluasi')->with('deleted','Data terhapus!');

        }
    
}
