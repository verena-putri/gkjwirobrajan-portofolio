<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PepanthanRencanaRealisasi extends Model
{
    use HasFactory;
    protected $table ='pepanthanrencanarealisasis';

    protected $fillable = [
        'id_pepanthan',
        'nama_kegiatan',
        'waktu',
        'keterangan',
        'tahun',
        

    ];

    public function pepanthan(){
        return $this->belongsTo(Pepanthan::class,'id_pepanthan','id');
    }
   
}
