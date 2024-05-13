<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemasukanPrimer extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'pemasukan_primers';

    protected $fillable=[
        'id_komisi',
        'status',
        'id_MA',
        'nama_kegiatan',
        'waktu',
        'tahun'
    ];

    public function komisi(){
        return $this->belongsTo(Komisi::class, 'id_komisi','id');
    }
    public function kode() {
        return $this->belongsTo(Kode::class, 'id_MA', 'id');
    }
    
    public function pemasukanSekunder(){
        return $this->hasOne(PemasukanSekunder::class,'id_pemasukan_primer','id');
    }
}
