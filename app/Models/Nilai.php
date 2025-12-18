<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model 
{
    use HasFactory;

    protected $table = 'nilais';

    protected $fillable = [
        'mahasiswa_id',
        'matakuliah_id',
        'dosen_id',
        'prodi_id',
        'kelas_id',
        'absensi',
        'tugas_1',
        'tugas_2',
        'tugas_3',
        'tugas_4',
        'rata_rata',
        'uts',
        'uas',
        'nilai_akhir',
        'huruf',
    ];

    public function mahasiswa(){
        return $this->belongsTo(Mahasiswa::class);
    }

    public function matakuliah(){
        return $this->belongsTo(Matakuliah::class);
    }

    public function dosen(){
        return $this->belongsTo(Dosen::class);
    }

    public function prodi(){
        return $this->belongsTo(Prodi::class);
    }

    public function kelas(){
        return $this->belongsTo(Kelas::class);
    }

}
