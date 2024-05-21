<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pepanthan extends Model
{
    use HasFactory;
    protected $table ='pepanthans';

    protected $fillable = [
        'nama_pepanthan',
        'id_komisi',
        'detail_tugas',
        'visi_misi'
        

    ];

    public function kegiatan(){
        return $this->hasMany(PepanthanKegiatan::class);
    }
    public function anggaran(){
        return $this->hasMany(PepanthanAnggaran::class);
    }
    public function evaluasi(){
        return $this->hasMany(PepanthanEvaluasi::class);
    }
    public function personalia(){
        return $this->hasMany(PepanthanPersonalia::class);
    }
    public function komisi(){
        return $this->belongsTo(Komisi::class,'id_komisi');
    }
  
}
