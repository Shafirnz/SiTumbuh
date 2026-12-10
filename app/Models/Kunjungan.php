<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';

    protected $fillable = [
        'anak_id', 'user_id', 'tanggal_kunjungan', 'ada_masalah', 'keluhan',
        'berat_badan', 'tinggi_badan', 'usia_bulan',
        'z_bbu', 'z_tbu', 'z_bbtb', 'kategori_bbu', 'kategori_tbu', 'kategori_bbtb',
        'status_pertumbuhan', 'rekomendasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'datetime',
            'ada_masalah' => 'boolean',
            'berat_badan' => 'float',
            'tinggi_badan' => 'float',
            'z_bbu' => 'float',
            'z_tbu' => 'float',
            'z_bbtb' => 'float',
        ];
    }

    public function anak(): BelongsTo
    {
        return $this->belongsTo(Anak::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Apakah status pertumbuhan termasuk stunting (pendek / sangat pendek). */
    public function getIsStuntingAttribute(): bool
    {
        return str_starts_with($this->status_pertumbuhan, 'Stunting');
    }
}
