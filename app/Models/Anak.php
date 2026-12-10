<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Anak extends Model
{
    protected $table = 'anak';

    protected $fillable = ['nik', 'nama', 'tanggal_lahir', 'jenis_kelamin', 'nama_ibu', 'nama_bapak', 'alamat', 'posyandu_id'];

    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date'];
    }

    // ---------- Relasi ----------

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class);
    }

    public function kunjunganTerakhir(): HasOne
    {
        return $this->hasOne(Kunjungan::class)->latestOfMany('tanggal_kunjungan');
    }

    // ---------- Atribut bantuan (dipanggil seperti $anak->inisial) ----------

    public function getInisialAttribute(): string
    {
        return strtoupper(mb_substr($this->nama, 0, 1));
    }

    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /** Usia dalam bulan penuh pada tanggal tertentu (default: hari ini). */
    public function usiaBulan(?Carbon $pada = null): int
    {
        return (int) $this->tanggal_lahir->diffInMonths($pada ?? now());
    }

    /** Usia dalam format "1 tahun 8 bulan". */
    public function usiaTeks(?Carbon $pada = null): string
    {
        return self::formatUsia($this->usiaBulan($pada));
    }

    public static function formatUsia(int $bulan): string
    {
        $tahun = intdiv($bulan, 12);
        $sisa = $bulan % 12;

        if ($tahun === 0) {
            return "$sisa bulan";
        }

        return $sisa === 0 ? "$tahun tahun" : "$tahun tahun $sisa bulan";
    }
}
