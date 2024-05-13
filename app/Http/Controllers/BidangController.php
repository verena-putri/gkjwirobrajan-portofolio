<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Http\Requests\bidangTambahRequest;
use App\Http\Requests\bidangUpdateRequest;
use App\Models\Bidang;
use App\Models\Komisi;
use Illuminate\Support\MessageBag;
use DataTables;

class BidangController extends Controller
{
    public function getNamaBidang(){
        $namaBidang = Bidang::get();
        return $namaBidang;
    }

    public function getIdBidang($id){
        $bidang = Bidang::find($id); 
        $komisi = Komisi::where('id_bidang', $id)->get(); // Mengambil data komisi yang terkait dengan bidang
        // $komisi = Komisi::with('bidang');
    
        return view('pelayanan.detail.bidangdetail', ['bidang' => $bidang, 'komisi' => $komisi]);
    }

    public function index(Request $request){
        $title ="Data Bidang";
        return view('bidang.index', compact('title'));
    }

    public function indextable(Request $request){
        $bidang = Bidang::select('id','nama_bidang','detail_tugas');

        if($request->search['value']){
            $kata_kunci = $request->search['value'];
            $bidang->where(function ($query) use ($kata_kunci){
                $query->where('nama_bidang','LIKE','%'.$kata_kunci.'%')
                ->orWhere('detail_tugas','LIKE','%'.$kata_kunci.'%');
            });
        }

        $countdata = $bidang->count();
        $start = $request->input('start');
        $length = $request->input('length');

        $bidang = $bidang->skip($start)->take($length);
        $bidang = $bidang->get();

        $bidang->transform(function($row, $index) use ($start){
            $no = $index + $start + 1; 
            $row->no = $no; 
            $encryptedId = Crypt::encrypt($row->id); 
            $btn = '<a href="'.url('/bidang/'.$encryptedId).'" class="edit btn btn-primary btn-sm" style ="width:100px;">Edit</a>';
            $btn .= '&nbsp';
            $btn .= '<a href="'.url('/bidang/delete/'.$encryptedId).'" onclick="return confirm(\'Anda yakin akan menghapus bidang '.$row->nama_bidang.'?\')" class="edit btn btn-danger btn-sm" style ="width:100px;">Hapus</a>';
            $row->action = $btn;
            return $row; // return row yang telah ditambahkan kolom 'no' dan 'action'
        });

        return response()->json([
            "draw" => $request->draw,
            "recordsTotal"=>$countdata,
            "recordsFiltered"=>$countdata,
            "data"=>$bidang
        ]);

        // dd($bidang);
    }
    public function simpan(bidangTambahRequest $request)
    {
        $params = [
            'nama_bidang' => $request->nama_bidang,
            'detail_tugas'=>$request->detail_tugas
        ];

        Bidang::create($params);

        return redirect()->route('bidang')->with(['Success' => 'Data Berhasil Ditambahkan!']);
    }
    //
    public function tambah()
    {
        $title = "Tambah Bidang";

        return view('bidang.tambah', compact('title'));
        # code...
    }

    public function edit($encryptedId){
        $title = "Form Edit";
        $id = Crypt::decrypt($encryptedId);
        $data = Bidang::find($id);
        // dd($data);
        return view('bidang.edit', compact('title','data'));
    }

    public function update(bidangUpdateRequest $request){
        $id = $request->id_bidang;
        
        $check = Bidang::find($id);
        if (!$check) {
            return abort('404');
        }

        $checkKode = Bidang::where('nama_bidang', $request->nama_bidang)->first();
        if ($checkKode) {
            if ($checkKode->id != $id) {
                // $err = new MessageBag;
                // $err->add('kode_wilayah', 'kode wilayah sudah terpakai');
                $err = new MessageBag;
                $err->add('nama_bidang', 'Nama Bidang sudah ada');
                return redirect()->back()->withErrors($err)->withInput();
            }
        }
        $check->nama_bidang = $request->nama_bidang;
        $check->detail_tugas = $request->detail_tugas;

        $check->save();

        return redirect()->route('bidang')->with(['success' => 'Data Berhasil Diupdate']);


        }
        public function delete($encryptedId){
            $id = Crypt::decrypt($encryptedId);
            $del = Bidang::find($id); 
            $del->delete();
            return redirect('/bidang')->with('deleted','Data terhapus!');

        }
}
