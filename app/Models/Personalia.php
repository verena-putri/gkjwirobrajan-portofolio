<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personalia extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'personalias';
    protected $fillable = [
        'id_komisi',
        'jabatan',
        'nama_personalia'
    ];

    public function komisi(){
        return $this->belongsTo(Komisi::class,'id_komisi','id');
    }
}
