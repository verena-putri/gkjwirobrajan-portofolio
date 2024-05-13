<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Crypt;
use App\Models\Kode;
use App\Models\Komisi;
use App\Models\Golongan;
use App\Http\Requests\kodeTambahRequest;
use App\Http\Requests\kodeUpdateRequest;
use DataTables;


class KodeController extends Controller
{
    public function index(Request $request){
        $title = "Data Kode Anggaran";
        return view('kode.index', compact('title'));
    }
    public function indextable(Request $request){
      
        $kode = Kode::leftJoin('komisis','kodeanggarans.id_komisi','=','komisis.id')
        ->leftJoin('golongans','kodeanggarans.id_golongan','=','golongans.id')
        ->select('kodeanggarans.id', 'kodeanggarans.kode_anggaran', 'kodeanggarans.nama_anggaran', 'kodeanggarans.tahun_kode', 'komisis.nama_komisi', 'golongans.nama_golongan');
    
        $tahun = $request->tahun_kode; 
    
        if ($tahun) {
            $kode->where('tahun_kode', $tahun); 
        }

        if($request->search['value']){
            $kata_kunci = $request->search['value'];
            $kode->where(function ($query) use ($kata_kunci){
                $query->where('kodeanggarans.kode_anggaran','LIKE','%'.$kata_kunci.'%')
                ->orWhere('kodeanggarans.nama_anggaran','LIKE','%'.$kata_kunci.'%')
                ->orWhere('golongans.nama_golongan','LIKE','%'.$kata_kunci.'%')
                ->orWhere('komisis.nama_komisi','LIKE','%'.$kata_kunci.'%');
            });
        }
        $countdata = $kode->count();
        $start = $request->input('start');
        $length = $request->input('length');

        $kode = $kode->skip($start)->take($length);
        $kode = $kode->get();

        $kode->transform(function($row,$index) use ($start){
            $no = $index + $start + 1; // hitung nomor urutan
            $row->no = $no; // tambahkan kolom nomor urutan ke setiap row
            $encryptedId = Crypt::encrypt($row->id); 
            $btn = '<a href="'.url('/kode/'.$encryptedId).'" class="edit btn btn-primary btn-sm">Edit</a>';
            $btn .= '&nbsp';
            $btn .= '<a href="'.url('/kode/delete/'.$encryptedId).'" onclick="return confirm(\'Anda yakin akan menghapus kode anggaran '.$row->kode_anggaran.'-'.$row->nama_anggaran.'?\')" class="edit btn btn-danger btn-sm">Hapus</a>';
            $row->action = $btn;
            // dd($row);
            return $row;
        });
        
        return response()->json([
            "draw" =>$request->draw,
            "recordsTotal"=>$countdata,
            "recordsFilterd"=>$countdata,
            "data"=>$kode
        ]);
    }
    
    public function simpan(kodeTambahRequest $request)
    {
     
        $params = [
            'kode_anggaran' => $request->kode_anggaran,
            'id_golongan'=>$request->id_golongan,
            'nama_anggaran' => $request->nama_anggaran,
            'id_komisi'=>$request->id_komisi,
            'tahun_kode'=>$request->tahun_kode
        ];

        Kode::create($params);

        return redirect()->route('kode')->with(['Success' => 'Data Berhasil Di tambahkan!']);
    }
    //
    public function tambah()
    {
        $title = "Tambah Kode Anggaran";
        $komisi = Komisi::all();
        $golongan = Golongan::all();
        
        return view('kode.tambah', compact('title','komisi','golongan'));
        # code...
    }
    public function edit($encryptedId){
        $title = "Form Edit Anggaran";
        $id = Crypt::decrypt($encryptedId);
        $data = Kode::find($id);
        $komisi = Komisi::all();
        $golongan = Golongan::all();
        // dd($data);
        return view('kode.edit', compact('title','data','komisi','golongan'));
    }
    public function update(kodeUpdateRequest $request){
        $id = $request->id_kode_anggaran;
        
        $check = Kode::find($id);
        if (!$check) {
            return abort('404');
        }

        $checkKode = Kode::where('nama_anggaran', $request->nama_anggaran)->first();
        $checkName = Kode::where('kode_anggaran', $request->kode_anggaran)->first();
        $checkKomisi = Kode::where('id_komisi', $request->id_komisi)->first();
        if ($checkKode && $checkName && $checkKomisi) {
            if ($checkKode->id != $id) {
                // $err = new MessageBag;
                // $err->add('kode_wilayah', 'kode wilayah sudah terpakai');
                $err = new MessageBag;
                $err->add('nama_anggaran', 'Nama Anggaran sudah ada');
                return redirect()->back()->withErrors($err)->withInput();
            }
        }
        $check->nama_anggaran = $request->nama_anggaran;
        $check->kode_anggaran = $request->kode_anggaran;
        $check->id_komisi = $request->id_komisi;
        $check->id_golongan = $request->id_golongan;
        $check->tahun_kode = $request->tahun_kode;

        $check->save();

        return redirect()->route('kode')->with(['success' => 'Data Berhasil Diupdate']);


        }
        public function delete($encryptedId){
            $id = Crypt::decrypt($encryptedId);
            $del = Kode::find($id); 
            $del->delete();
            return redirect('/kode')->with('deleted','Data terhapus!');

        }

    
}
