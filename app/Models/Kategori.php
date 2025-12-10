<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    /**
     * Get all of the Laporans for the Kategori
     */
    public function laporans()
    {
        return $this->hasMany(Laporan::class);
    }
}
