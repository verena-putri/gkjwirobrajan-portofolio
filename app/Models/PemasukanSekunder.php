<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemasukanSekunder extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'pemasukan_sekunders';

    protected $fillable=[
        'id_pemasukan_primer',
        'rabg',
        'rabg_perubahan',
        'asal_dana'
        
    ];

    public function pemasukanPrimer(){
        return $this->belongsTo(PemasukanPrimer::class,'id_pemasukan_primer','id');
    }
    public function pemasukanTersier(){
        return $this->hasOne(PemasukanTersier::class,'id_pemasukan_sekunder','id');
    }
}
