<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PepanthanPersonalia extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'pepanthan_personalias';
    protected $fillable = [
        'id_pepanthan',
        'nama_personalia',
        'jabatan',
        'tahun_mulai_jabatan',
        'tahun_akhir_jabatan'
    ];

    public function pepanthan(){
        return $this->belongsTo(Pepanthan::class, 'id_pepanthan','id');
    }
}
