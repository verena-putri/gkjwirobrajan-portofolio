<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Golongan extends Model
{
    use HasFactory;
    protected $table = 'golongans';

    
    protected $fillable=[
        'nama_golongan',
        'status_golongan',
        'detail_status'
    ];

    public function komisi(){
        return $this->hasMany(Komisi::class);
    }
    public function kode(){
        return $this->hasMany(Kode::class,'id_golongan','id');
    }


}
