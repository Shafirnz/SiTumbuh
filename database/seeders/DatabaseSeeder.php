<?php

namespace Database\Seeders;

use App\Models\Anak;
use App\Models\Kunjungan;
use App\Models\Posyandu;
use App\Models\User;
use App\Services\PenilaianGizi;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Mengisi database dengan data contoh (sama seperti di desain).
 * Jalankan: php artisan migrate:fresh --seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun petugas untuk login
        $petugas = User::create([
            'name' => 'Petugas Kesehatan',
            'email' => 'petugas@situmbuh.id',
            'password' => 'password123',
            'jabatan' => 'Petugas kesehatan',
            'instansi' => 'Puskesmas / Posyandu',
        ]);

        // 2. Posyandu
        $pasirKaliki = Posyandu::create(['nama' => 'Pasir Kaliki', 'puskesmas' => 'Puskesmas Pasir Kaliki', 'alamat' => 'Kel. Pasir Kaliki, Cicendo, Bandung']);
        Posyandu::create(['nama' => 'Melati', 'puskesmas' => 'Puskesmas Pasir Kaliki', 'alamat' => 'Kel. Arjuna, Cicendo, Bandung']);
        Posyandu::create(['nama' => 'Mawar', 'puskesmas' => 'Puskesmas Sukajadi', 'alamat' => 'Kel. Sukawarna, Sukajadi, Bandung']);

        // 3. Data anak
        $ezra = Anak::create(['nik' => '3276000000000001', 'nama' => 'Ezra', 'tanggal_lahir' => '2023-06-13', 'jenis_kelamin' => 'L',
            'nama_ibu' => 'Sari', 'nama_bapak' => 'Budi', 'alamat' => 'Jl. Pasir Kaliki No. 12, Bandung', 'posyandu_id' => $pasirKaliki->id]);
        $daffa = Anak::create(['nik' => '3276000000000002', 'nama' => 'Daffa', 'tanggal_lahir' => '2024-03-21', 'jenis_kelamin' => 'L',
            'nama_ibu' => 'Dewi', 'nama_bapak' => 'Andi', 'alamat' => 'Jl. Cihampelas No. 5, Bandung', 'posyandu_id' => $pasirKaliki->id]);
        $shafira = Anak::create(['nik' => '3276000000000003', 'nama' => 'Shafira', 'tanggal_lahir' => '2025-03-21', 'jenis_kelamin' => 'P',
            'nama_ibu' => 'Rini', 'nama_bapak' => 'Hendra', 'alamat' => 'Jl. Sukajadi No. 8, Bandung', 'posyandu_id' => $pasirKaliki->id]);

        // 4. Kunjungan: [anak, waktu, berat (kg), tinggi (cm), keluhan]
        $daftarKunjungan = [
            [$daffa, '2026-12-01 09:00', 12.0, 89.5, 'Tidak ada keluhan, kunjungan rutin.'],
            [$daffa, '2026-12-01 14:00', 12.1, 89.6, 'Pengukuran ulang.'],
            [$ezra, '2026-12-02 09:30', 14.6, 98.0, 'Tidak ada keluhan, kunjungan rutin.'],
            [$ezra, '2026-12-02 13:15', 14.6, 98.2, 'Pengukuran ulang.'],
            [$shafira, '2026-12-03 10:24', 9.2, 76.0, 'Nafsu makan anak menurun.'],
        ];

        $penilai = new PenilaianGizi;

        foreach ($daftarKunjungan as [$anak, $waktu, $berat, $tinggi, $keluhan]) {
            $tanggal = Carbon::parse($waktu);
            $usia = $anak->usiaBulan($tanggal);
            $hasil = $penilai->nilai($anak->jenis_kelamin, $usia, $berat, $tinggi);

            Kunjungan::create(array_merge($hasil, [
                'anak_id' => $anak->id,
                'user_id' => $petugas->id,
                'tanggal_kunjungan' => $tanggal,
                'ada_masalah' => str_starts_with($hasil['status_pertumbuhan'], 'Stunting'),
                'keluhan' => $keluhan,
                'berat_badan' => $berat,
                'tinggi_badan' => $tinggi,
                'usia_bulan' => $usia,
            ]));
        }
    }
}
