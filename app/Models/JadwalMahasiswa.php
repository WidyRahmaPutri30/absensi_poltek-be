<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalMahasiswa extends Model 
{
    use HasFactory;

    protected $table = 'jadwal_mahasiswas';

    protected $fillable = [
        'jadwal_id',
        'kelasmhs_id',
        'status_absen',
    ];

    public function jadwal(){
        return $this->belongsTo(Jadwal::class);
    }

    public function kelasmahasiswa(){
        return $this->belongsTo(KelasMahasiswa::class);
    }

}
