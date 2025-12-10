<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = [
        'nama',
        'nim',
        'email',
    ];

    public function laporans() {
        return $this->hasMany(Laporan::class);
    }
};
