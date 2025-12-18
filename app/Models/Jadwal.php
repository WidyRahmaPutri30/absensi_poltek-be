<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model 
{
    use HasFactory;

    protected $table = 'jadwals';

    protected $fillable = [
        'kelas_id',
        'kode_kelas',
        'kelas_kategori',
        'prodi_id',
        'semester',
        'matakuliah_id',
        'sks',
        'jam',
        'dosen_id',
        'ruangan',
    ];

    public function kelas(){
        return $this->belongsTo(Kelas::class);
    }

    public function prodi(){
        return $this->belongsTo(Prodi::class);
    }

    public function matakuliah(){
        return $this->belongsTo(Matakuliah::class);
    }

    public function dosen(){
        return $this->belongsTo(Dosen::class);
    }

    public function jadwalmahasiswa(){
        return $this->hasOne(JadwalMahasiswa::class);
    }

}
