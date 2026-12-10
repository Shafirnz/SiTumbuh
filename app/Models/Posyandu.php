<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Posyandu extends Model
{
    protected $table = 'posyandu';

    protected $fillable = ['nama', 'puskesmas', 'alamat'];

    /** Satu posyandu memiliki banyak anak. */
    public function anak(): HasMany
    {
        return $this->hasMany(Anak::class);
    }

    /** Label lokasi yang tampil di kartu anak. */
    public function getLabelAttribute(): string
    {
        return 'Posyandu '.$this->nama;
    }
}
