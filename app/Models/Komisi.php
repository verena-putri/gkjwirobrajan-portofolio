<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komisi extends Model
{
    use HasFactory;
    public $timestamps ='true';
    protected $table ='komisis';

    protected $fillable=[
        'id_bidang',
        'id_golongan',
        'nama_komisi',
        'detail_tugas',
        'visi_misi',
        'golongan'
    ];
    public function bidang(){
        return $this->belongsTo(Bidang::class,'id_bidang','id');
    }
    public function evaluasi(){
        return $this->hasMany(evaluasi::class);
    }
    public function kode(){
        return $this->hasMany(Kode::class,'id_komisi');
    }

    public function personalia(){
        return $this->hasMany(personalia::class);
    }
    public function golongan(){
        return $this->belongsTo(Golongan::class,'id_golongan','id');
    }
    public function pemasukanPrimer(){
        return $this->hasMany(pemasukanPrimer::class);
    }
    public function pepanthanKegiatan(){
        return $this->hasMany(PepanthanKegiatan::class);
    }
    public function pepanthanAnggaran(){
        return $this->hasMany(PepanthanAnggaran::class);
    }
}
