<?php

namespace App\Services;

/**
 * PenilaianGizi
 * --------------
 * Menghitung z-score antropometri anak 0–60 bulan sesuai Standar WHO 2006
 * (metode LMS) dan mengelompokkannya sesuai Permenkes RI No. 2 Tahun 2020
 * tentang Standar Antropometri Anak.
 *
 * Cara pakai:
 *   $hasil = app(PenilaianGizi::class)->nilai('P', 20, 11.2, 85.0);
 *   $hasil['status_pertumbuhan']  // "Stunting"
 *
 * Data tabel WHO ada di resources/data/who_lms.json.
 * Setiap baris berisi [ukuran, L, M, S], dengan "ukuran" = umur (bulan)
 * atau panjang/tinggi badan (cm).
 */
class PenilaianGizi
{
    private array $tabel;

    public function __construct()
    {
        $this->tabel = json_decode(file_get_contents(resource_path('data/who_lms.json')), true);
    }

    /**
     * @param  string  $jk  'L' (laki-laki) atau 'P' (perempuan)
     * @param  int  $usiaBulan  umur dalam bulan penuh (0–60)
     * @param  float  $berat  berat badan (kg)
     * @param  float  $tinggi  panjang/tinggi badan (cm)
     */
    public function nilai(string $jk, int $usiaBulan, float $berat, float $tinggi): array
    {
        // 1) Hitung z-score untuk ketiga indikator
        $zBbu = $this->zDariUmur('bbu', $jk, $usiaBulan, $berat, true);
        $zTbu = $this->zDariUmur('tbu', $jk, $usiaBulan, $tinggi, false);
        // Di bawah 2 tahun memakai tabel Berat menurut Panjang Badan (BB/PB),
        // 2 tahun ke atas memakai tabel Berat menurut Tinggi Badan (BB/TB).
        $zBbtb = $this->zDariTinggi($usiaBulan < 24 ? 'bbpb' : 'bbtb', $jk, $tinggi, $berat);

        // 2) Kelompokkan
        $katBbu = $this->kategoriBbu($zBbu);
        $katTbu = $this->kategoriTbu($zTbu);
        $katBbtb = $this->kategoriBbtb($zBbtb);
        $status = $this->statusPertumbuhan($zTbu);

        return [
            'z_bbu' => $zBbu,
            'z_tbu' => $zTbu,
            'z_bbtb' => $zBbtb,
            'kategori_bbu' => $katBbu,
            'kategori_tbu' => $katTbu,
            'kategori_bbtb' => $katBbtb,
            'status_pertumbuhan' => $status,
            'rekomendasi' => $this->rekomendasi($status, $katBbu, $katBbtb),
        ];
    }

    // ------------------------------------------------------------------
    //  Rumus LMS WHO
    // ------------------------------------------------------------------

    /** z = ((X/M)^L − 1) / (L × S) */
    private function lms(float $x, float $l, float $m, float $s, bool $koreksi): float
    {
        $z = abs($l) < 1e-9 ? log($x / $m) / $s : (pow($x / $m, $l) - 1) / ($l * $s);

        // WHO menyarankan koreksi untuk indikator berat jika |z| > 3
        if ($koreksi && abs($z) > 3) {
            $sd = fn (float $k) => $m * pow(1 + $l * $s * $k, 1 / $l);
            if ($z > 3) {
                $z = 3 + ($x - $sd(3)) / ($sd(3) - $sd(2));
            } else {
                $z = -3 - ($sd(-3) - $x) / ($sd(-2) - $sd(-3));
            }
        }

        return round($z, 2);
    }

    private function zDariUmur(string $indikator, string $jk, int $bulan, float $x, bool $koreksi): ?float
    {
        if ($bulan < 0 || $bulan > 60 || $x <= 0) {
            return null;
        }
        $baris = null;
        foreach ($this->tabel[$indikator][$jk] as $b) {
            if ((int) $b[0] === $bulan) {
                $baris = $b; // untuk bulan 24 ada 2 baris; baris terakhir (tinggi berdiri) yang dipakai
            }
        }

        return $baris ? $this->lms($x, $baris[1], $baris[2], $baris[3], $koreksi) : null;
    }

    private function zDariTinggi(string $indikator, string $jk, float $tinggi, float $berat): ?float
    {
        $data = $this->tabel[$indikator][$jk];
        $min = $data[0][0];
        $max = end($data)[0];
        if ($tinggi < $min || $tinggi > $max || $berat <= 0) {
            return null; // di luar jangkauan tabel WHO
        }
        // Tabel berjarak 0,5 cm -> interpolasi linear di antara dua baris
        for ($i = 0; $i < count($data) - 1; $i++) {
            [$h1, $l1, $m1, $s1] = $data[$i];
            [$h2, $l2, $m2, $s2] = $data[$i + 1];
            if ($tinggi >= $h1 && $tinggi <= $h2) {
                $t = ($tinggi - $h1) / ($h2 - $h1);

                return $this->lms($berat, $l1 + ($l2 - $l1) * $t, $m1 + ($m2 - $m1) * $t, $s1 + ($s2 - $s1) * $t, true);
            }
        }

        return null;
    }

    // ------------------------------------------------------------------
    //  Kategori (Permenkes No. 2 Tahun 2020)
    // ------------------------------------------------------------------

    private function kategoriBbu(?float $z): ?string
    {
        return match (true) {
            $z === null => null,
            $z < -3 => 'Berat Badan Sangat Kurang',
            $z < -2 => 'Berat Badan Kurang',
            $z <= 1 => 'Normal',
            default => 'Risiko Berat Badan Lebih',
        };
    }

    private function kategoriTbu(?float $z): ?string
    {
        return match (true) {
            $z === null => null,
            $z < -3 => 'Sangat Pendek (Stunting Berat)',
            $z < -2 => 'Pendek (Stunting)',
            $z <= 3 => 'Normal',
            default => 'Tinggi',
        };
    }

    private function kategoriBbtb(?float $z): ?string
    {
        return match (true) {
            $z === null => null,
            $z < -3 => 'Gizi Buruk',
            $z < -2 => 'Gizi Kurang',
            $z <= 1 => 'Normal',
            $z <= 2 => 'Berisiko Gizi Lebih',
            $z <= 3 => 'Gizi Lebih',
            default => 'Obesitas',
        };
    }

    /**
     * Status utama yang tampil besar di layar, berdasarkan TB/U.
     * "Risiko Stunting" (−2 ≤ z < −1) adalah peringatan dini milik aplikasi ini,
     * bukan kategori resmi Permenkes.
     */
    private function statusPertumbuhan(?float $zTbu): string
    {
        return match (true) {
            $zTbu === null => 'Tidak Terukur',
            $zTbu < -3 => 'Stunting Berat',
            $zTbu < -2 => 'Stunting',
            $zTbu < -1 => 'Risiko Stunting',
            default => 'Normal',
        };
    }

    private function rekomendasi(string $status, ?string $katBbu, ?string $katBbtb): string
    {
        $teks = match ($status) {
            'Stunting Berat' => 'Anak tergolong sangat pendek (stunting berat). Segera rujuk ke Puskesmas/dokter anak untuk pemeriksaan lanjutan, berikan konsultasi gizi, dan lakukan pemantauan rutin setiap bulan.',
            'Stunting' => 'Anak tergolong stunting (pendek). Disarankan untuk konsultasi gizi, memastikan asupan gizi seimbang, dan melakukan pemantauan rutin setiap bulan.',
            'Risiko Stunting' => 'Tinggi badan anak mendekati batas stunting. Perhatikan asupan protein hewani dan gizi seimbang, serta pantau pertumbuhan setiap bulan.',
            'Normal' => 'Pertumbuhan tinggi badan anak normal. Pertahankan pola makan gizi seimbang dan tetap datang ke Posyandu setiap bulan.',
            default => 'Data tidak dapat dinilai. Periksa kembali umur, berat, dan tinggi badan anak (standar WHO berlaku untuk usia 0–60 bulan).',
        };

        if (in_array($katBbtb, ['Gizi Buruk', 'Gizi Kurang'])) {
            $teks .= ' Berat badan menurut tinggi menunjukkan '.strtolower($katBbtb).', perlu penanganan gizi segera.';
        } elseif (in_array($katBbtb, ['Gizi Lebih', 'Obesitas'])) {
            $teks .= ' Berat badan menurut tinggi menunjukkan '.strtolower($katBbtb).', batasi makanan tinggi gula dan lemak.';
        } elseif ($katBbu && $katBbu !== 'Normal' && $katBbu !== 'Risiko Berat Badan Lebih') {
            $teks .= ' Berat badan menurut umur juga kurang, tingkatkan asupan makanan bergizi.';
        }

        return $teks;
    }
}
