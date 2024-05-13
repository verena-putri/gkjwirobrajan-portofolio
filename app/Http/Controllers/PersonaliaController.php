<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Crypt;
use App\Models\Komisi;
use App\Models\Personalia;
use App\Http\Requests\personaliaTambahRequest;
use App\Http\Requests\personaliaUpdateRequest;
use DataTables;

class PersonaliaController extends Controller
{
    public function index(Request $request){
        $title = "Data Personalia";
        return view('personalia.index', compact('title'));
    }

    public function indextable(Request $request){
        $personalia = Personalia::leftJoin('komisis','personalias.id_komisi','=','komisis.id')
        ->select('personalias.id','komisis.nama_komisi','personalias.nama_personalia','personalias.jabatan');

        if($request->search['value']){
            $kata_kunci = $request->search['value'];
            $personalia->where(function($query) use ($kata_kunci){
                $query->where('komisis.nama_komisi','LIKE','%'.$kata_kunci.'%')
                ->orWhere('personalias.nama_personalia','LIKE','%'.$kata_kunci.'%')
                ->orWhere('personalias.jabatan','LIKE','%'.$kata_kunci.'%');
            });
        }

        $countdata = $personalia->count();
        $start = $request->input('start');
        $length = $request->input('length');

        $personalia = $personalia->skip($start)->take($length);
        $personalia = $personalia->get();

        $personalia->transform(function($row,$index)use($start){
            $no = $index + $start + 1;
            $row->no = $no; 
            $encryptedId = Crypt::encrypt($row->id); 
            $btn = '<a href="'.url('/personalia/'.$encryptedId).'" class="edit btn btn-primary btn-sm" style="width: 100px;">Edit</a>';
            $btn .= '&nbsp';
            $btn .= '<a href="'.url('/personalia/delete/'.$encryptedId).'" onclick="return confirm(\'Anda yakin akan menghapus Personalia '.$row->nama_personalia.'?\')" class="edit btn btn-danger btn-sm" style ="width:100px;">Hapus</a>';
            $row->action = $btn;
            return $row; 
        });

        return response()->json([
            "draw" => $request->draw,
            "recordsTotal" => $countdata,
            "recordsFiltered"=>$countdata,
            "data"=>$personalia
        ]);

    }
    public function simpan(personaliaTambahRequest $request)
    {
     
        $params = [
            'nama_personalia' => $request->nama_personalia,
            'jabatan' => $request->jabatan,
            'id_komisi'=>$request->id_komisi
        ];

        Personalia::create($params);

        return redirect()->route('personalia')->with(['Success' => 'Data Berhasil Di tambahkan!']);
    }
    //
    public function tambah()
    {
        $title = "Tambah Personalia";
        $komisi = Komisi::all();
        
        return view('personalia.tambah', compact('title','komisi'));
        # code...
    }
    public function edit($encryptedId){
        $title = "Form Edit Personalia";
        $id = Crypt::decrypt($encryptedId);
        $data = Personalia::find($id);
        $komisi = Komisi::all();
        // dd($data);
        return view('personalia.edit', compact('title','data','komisi'));
    }
    public function update(personaliaUpdateRequest $request){
        $id = $request->id_personalia;
        
        $check = Personalia::find($id);
        if (!$check) {
            return abort('404');
        }

        $checkKode = Personalia::where('nama_personalia', $request->nama_personalia)->first();
        $checkName = Personalia::where('jabatan', $request->jabatan)->first();
        $checkKomisi = Personalia::where('id_komisi', $request->id_komisi)->first();
        if ($checkKode && $checkName && $checkKomisi) {
            if ($checkKode->id != $id) {
                // $err = new MessageBag;
                // $err->add('kode_wilayah', 'kode wilayah sudah terpakai');
                $err = new MessageBag;
                $err->add('nama_personalia', 'Nama Anggota Salah');
                return redirect()->back()->withErrors($err)->withInput();
            }
        }
        $check->nama_personalia = $request->nama_personalia;
        $check->jabatan = $request->jabatan;
        $check->id_komisi = $request->id_komisi;

        $check->save();

        return redirect()->route('personalia')->with(['success' => 'Data Berhasil Diupdate']);


        }

        public function delete($encryptedId){
            $id = Crypt::decrypt($encryptedId);
            $del = Personalia::find($id); 
            $del->delete();
            return redirect('/personalia')->with('deleted','Data terhapus!');

        }

  
    
}
