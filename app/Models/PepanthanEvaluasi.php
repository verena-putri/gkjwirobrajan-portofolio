<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PepanthanEvaluasi extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'pepanthan_evaluasis';
    protected $fillable = [
        'id_pepanthan',
        'hasil_evaluasi',
        'tahun_evaluasi'
       
    ];

    public function pepanthan(){
        return $this->belongsTo(Pepanthan::class, 'id_pepanthan','id');
    }
}
