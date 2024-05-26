<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemasukanTersier extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'pemasukan_tersiers';

    protected $fillable=[
        'id_pemasukan_sekunder',
        'jumlah',
        'keterangan',
        'tanggal_transaksi',
        'tanggal_entry',
        'penyerah',
        'penerima',
        'person_entry',
        // 'dokumen'
    ];

    public function pemasukanSekunder(){
        return $this->belongsTo(PemasukanSekunder::class,'id_pemasukan_sekunder','id');
    }

}
