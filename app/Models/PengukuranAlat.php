<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Satu kiriman data dari alat ukur IoT. */
class PengukuranAlat extends Model
{
    protected $table = 'pengukuran_alat';

    protected $fillable = ['kode_alat', 'berat_badan', 'tinggi_badan'];

    protected function casts(): array
    {
        return ['berat_badan' => 'float', 'tinggi_badan' => 'float'];
    }
}
