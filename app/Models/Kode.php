<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kode extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'kodeanggarans';
    protected $fillable =[
        'id_komisi',
        'id_golongan',
        'kode_anggaran',
        'nama_anggaran',
        'tahun_kode'
    ];

    public function komisi(){
        return $this->belongsTo(Komisi::class,'id_komisi','id');
    }
    public function anggaran(){
        return $this->hasMany(Kode::class);
    }
    public function golongan(){
        return $this->belongsTo(Golongan::class,'id_golongan','id');
    }
    public function pemasukan(){
        return $this->hasMany(Pemasukan::class);
    }
    public function pemasukanPrimer(){
        return $this->hasOne(PemasukanPrimer::class);
    }
  
}
