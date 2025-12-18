<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model 
{
    use HasFactory;

    protected $table = 'pengumumans';

    protected $fillable = [
        'waktu',
        'dosen_id',
        'pengumuman',
    ];

    public function dosen(){
        return $this->belongsTo(Dosen::class);
    }


}
