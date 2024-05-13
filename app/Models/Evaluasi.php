<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluasi extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'evaluasis';


    protected $fillable = [
        'id_komisi',
        'hasil_evaluasi',
        'tahun'
    ];

    public function komisi(){
        return $this->belongsTo(Komisi::class,'id_komisi','id');
    }
}
