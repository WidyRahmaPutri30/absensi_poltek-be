<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model 
{
    use HasFactory;

    protected $table = 'dosens';

    protected $fillable = [
        'user_id',
        'nip',
        'nidn',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'alamat',
        'status',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function pengumuman(){
        return $this->hasOne(Pengumuman::class);
    }

    public function matakuliah(){
        return $this->hasOne(Matakuliah::class);
    }

    public function nilai(){
        return $this->hasOne(Nilai::class);
    }

    public function jadwal(){
        return $this->hasOne(Jadwal::class);
    }
}
