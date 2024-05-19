<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Hash;
use App\Models\Komisi;
use App\Models\Pemasukan;
use App\Models\Kode;
use App\Models\PemasukanPrimer;
use App\Models\PemasukanSekunder;
use App\Models\PemasukanTersier;
use App\Http\Requests\pemasukanTersierTambahRequest;
use App\Http\Requests\pemasukanTersierUpdateRequest;

use Carbon\carbon;

class TransaksiController extends Controller
{
    public function edit($id){
        $title = "Edit Transaksi";
        $id = decrypt($id);
        $dataidTersier   = PemasukanTersier::find($id);
        $datasekunder    = PemasukanSekunder::where('id',$dataidTersier->id_pemasukan_sekunder)->first();
        $dataprimer      = PemasukanPrimer::where('id',$datasekunder->id_pemasukan_primer)->first();
        $kode            = Kode::where('id',$dataprimer->id_MA)->get();
        // dd($kode);
        return view('keuangan.transaksi.edit',compact('title','dataidTersier','datasekunder','dataprimer','kode'));

    }
    public function update(pemasukanTersierUpdateRequest $request){
        $id = $request->id_transaksi;
        $check = PemasukanTersier::find($id);

        $check->id_pemasukan_sekunder = $request->id_pemasukan_sekunder;
        $check->tanggal_entry         = $this->convertToYMD($request->tanggal_entry);
        $check->tanggal_transaksi     = $this->convertToYMD($request->tanggal_transaksi);
        $check->person_entry          = $request->person_entry;
        $check->keterangan            = $request->keterangan;
        $check->jumlah                = $this->parseCurrencyToNumber($request->jumlah);
        $check->penyerah              = $request->penyerah;
        $check->penerima              = $request->penerima;

        $check->save();

        return redirect()->route('keuangan')->with(['Success'=>'Data Berhasil Diupdate']);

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
            'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12
        );
        
        return $months[$monthName];
    }

    public function editTransaksiKomisi($id){
        $title = "Edit Transaksi";
        $data_id_tersier = PemasukanTersier::find($id);

        $datasekunder    = PemasukanSekunder::where('id',$data_id_tersier->id_pemasukan_sekunder)->first();
        $dataprimer      = PemasukanPrimer::where('id',$datasekunder->id_pemasukan_primer)->first();
        $kode            = Kode::where('id',$dataprimer->id_MA)->get();

        return view('komisi.transaksi.edit',compact('title','data_id_tersier','datasekunder','dataprimer','kode'));

    }

     
    private function parseCurrencyToNumber($currency)
    {
        // Hapus semua karakter non-angka
        $cleaned = preg_replace("/[^0-9]/", "", $currency);

        // Konversi string menjadi integer
        return (int)$cleaned;
    }

}
