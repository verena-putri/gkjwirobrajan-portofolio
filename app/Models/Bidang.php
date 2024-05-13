<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table='bidangs';

    protected $fillable=[
        'nama_bidang',
        'detail_tugas'

    ];

    public function komisi(){
        return $this->hasMany(Komisi::class);
    }
}
