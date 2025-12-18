<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prodi extends Model 
{
    use HasFactory;

    protected $table = 'prodis';

    protected $fillable = [
        'program_studi',
        'kode_prodi',
        'status',
    ];

    public function mahasiswa(){
        return $this->hasOne(Mahasiswa::class);
    }

    public function matakuliah(){
        return $this->hasOne(Matakuliah::class);
    }

    public function jadwal(){
        return $this->hasOne(Jadwal::class);
    }

    public function nilai(){
        return $this->hasOne(Nilai::class);
    }

}
