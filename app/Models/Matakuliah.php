<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model 
{
    use HasFactory;

    protected $table = 'matakuliahs';

    protected $fillable = [
        'nama_matakuliah',
        'prodi_id',
        'dosen_id',
        'kode_matakuliah',
    ];

    public function prodi(){
        return $this->belongsTo(Prodi::class);
    }

    public function dosen(){
        return $this->belongsTo(Dosen::class);
    }

    public function jadwal(){
        return $this->hasOne(Jadwal::class);
    }

    public function nilai(){
        return $this->hasOne(Nilai::class);
    }

}
