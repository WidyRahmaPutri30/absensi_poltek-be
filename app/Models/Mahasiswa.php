<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model 
{
    use HasFactory;

    protected $table = 'mahasiswas';

    protected $fillable = [
        'user_id',
        'nim',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'alamat',
        'prodis_id',
        'periode',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function prodi(){
        return $this->belongsTo(Prodi::class);
    }

    public function kelasmahasiswa(){
        return $this->hasOne(KelasMahasiswa::class);
    }

    public function nilai(){
        return $this->hasOne(Nilai::class);
    }

}
