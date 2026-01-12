<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Http\Requests\wilayahTambahRequest;
use App\Http\Requests\wilayahUpdateRequest;
use App\Models\Bidang;
use App\Models\Komisi;
use App\Models\Golongan;
use Illuminate\Support\MessageBag;
use DataTables;


class WilayahController extends Controller
{
    public function index(){
        $title = "Data Wilayah";
        return view ('wilayah.index',compact('title'));

    }
    public function indextable(Request $request){
        $wilayah = Komisi::leftJoin('bidangs','komisis.id_bidang','=','bidangs.id')
        ->leftJoin('golongans','komisis.id_golongan','=','golongans.id')
        ->select('bidangs.nama_bidang','golongans.nama_golongan','golongans.status_golongan','komisis.id','komisis.nama_komisi','komisis.detail_tugas','komisis.visi_misi')
        ->where('id_bidang',7);

        if($request->search['value']){
            $kata_kunci = $request->search['value'];
            $wilayah->where(function ($query) use($kata_kunci){
                $query->where('komisis.nama_komisi','LIKE','%'.$kata_kunci.'%')
                ->orWhere('komisis.detail_tugas','LIKE','%'.$kata_kunci.'%')
                ->orWhere('komisis.visi_misi','LIKE','%'.$kata_kunci.'%')
                ->orWhere('bidangs.nama_bidang','LIKE','%'.$kata_kunci.'%')
                ->orWhere('golongans.nama_golongan','LIKE','%'.$kata_kunci.'%')
                ->orWhere('golongans.status_golongan','LIKE','%'.$kata_kunci.'%');
            });
        }
        $countdata = $wilayah->count();
        $start = $request->input('start');
        $length = $request->input('length');

        $wilayah = $wilayah->skip($start)->take($length);
        $wilayah = $wilayah->get();

        $wilayah->transform(function($row,$index) use ($start){
            $no = $index + $start + 1; 
            $row->no = $no;
            $encryptedId = Crypt::encrypt($row->id); 
            $btn = '<a href="'.url('/wilayah/'.$encryptedId).'" class="edit btn bg-blue btn-sm" style ="width:100px;">Edit</a>';
            $btn .= '&nbsp';
            $btn .= '<a href="#" data-id="'.$encryptedId.'" class="delete btn bg-red btn-sm" style ="width:100px;">Hapus</a>';
            $row->action = $btn;
            return $row; 
        });

        return response()->json([
            "draw" => $request->draw,
            "recordsTotal" => $countdata,
            "recordsFiltered" => $countdata,
            "data"=>$wilayah
        ]);
    }

    public function addWilayah(){
        $bidang = Bidang::all();
        $golongan = Golongan::all();

        return view('wilayah.form',compact('bidang','golongan'));

    }

    public function saveWilayah(wilayahTambahRequest $request){
        $params =[
            'nama_komisi' => $request->nama_komisi,
            'id_bidang' =>7,
            'id_golongan'=>Null,
            'detail_tugas'=>$request->detail_tugas,
            'visi_misi'=>$request->visi_misi
        ];
        // dd($params);
        Komisi::create($params);
        return redirect()->route('wilayah')->with(['success'=>'Data berhasil di tambahkan!']);
    }
    public function deleteWilayah($encryptedId){
        $id = Crypt::decrypt($encryptedId);
        $del = Komisi::find($id); 
        $del->delete();
        return redirect('/wilayah')->with('deleted','Data terhapus!');
    }
    
    public function editWilayah($encryptedId){
        $id = Crypt::decrypt($encryptedId);
        $data = Komisi::find($id);
 
        return view('wilayah.edit', compact('data'));
    }
    public function simpanWilayah(wilayahUpdateRequest $request){
        $id = $request->id_komisi;
        
        $check = Komisi::find($id);
        if (!$check) {
            return abort('404');
        }

        $checkKode = Komisi::where('nama_komisi', $request->nama_komisi)->first();

        if ($checkKode) {
            if ($checkKode->id != $id) {
                // $err = new MessageBag;
                // $err->add('kode_wilayah', 'kode wilayah sudah terpakai');
                $err = new MessageBag;
                $err->add('nama_komisi', 'Nama Komisi sudah ada');
                return redirect()->back()->withErrors($err)->withInput();
            }
        }
        $check->nama_komisi = $request->nama_komisi;
        $check->id_bidang = 7;
        $check->id_golongan = NULL;
        $check->detail_tugas=$request->detail_tugas;
        $check->visi_misi=$request->visi_misi;
     


        $check->save();

        return redirect()->route('wilayah')->with(['success' => 'Data Berhasil Diupdate']);

    }
}
