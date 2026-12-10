<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\Kunjungan;
use App\Models\PengukuranAlat;
use App\Services\PenilaianGizi;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Menu "Kunjungan Baru" — formulir 3 langkah:
 *   1. Data kunjungan  ->  2. Pengukuran  ->  3. Hasil pemantauan
 *
 * Selama langkah 1–3 data disimpan sementara di SESSION (key: "kunjungan_baru").
 * Data baru benar-benar masuk ke database saat tombol "Simpan" di langkah 3 ditekan.
 */
class KunjunganController extends Controller
{
    private const SESI = 'kunjungan_baru';

    // ---------------- LANGKAH 1 ----------------
    public function langkah1(Request $request)
    {
        // Dibuka dari menu = mulai kunjungan baru, isian lama dihapus.
        // Isian lama hanya dipertahankan jika kembali dari langkah 2 (?lanjut=1).
        if (! $request->boolean('lanjut')) {
            session()->forget(self::SESI);
        }

        $daftarAnak = Anak::with('posyandu')->orderBy('nama')->get();

        // Data untuk panel "Ringkasan data" (diisi otomatis lewat JavaScript)
        $ringkasan = $daftarAnak->mapWithKeys(fn (Anak $a) => [$a->id => [
            'nama' => $a->nama,
            'nik' => $a->nik,
            'tanggal_lahir' => $a->tanggal_lahir->translatedFormat('d M Y'),
            'tanggal_lahir_iso' => $a->tanggal_lahir->format('Y-m-d'),
            'usia' => $a->usiaTeks(),
            'jenis_kelamin' => $a->jenis_kelamin_label,
            'nama_ibu' => $a->nama_ibu,
            'nama_bapak' => $a->nama_bapak,
            'alamat' => $a->alamat,
            'posyandu' => $a->posyandu?->nama,
        ]]);

        return view('kunjungan.langkah1', [
            'daftarAnak' => $daftarAnak,
            'ringkasan' => $ringkasan,
            'draf' => session(self::SESI, []),
            'anakTerpilih' => $request->query('anak'),
        ]);
    }

    public function simpanLangkah1(Request $request)
    {
        $data = $request->validate([
            'anak_id' => ['required', 'exists:anak,id'],
            'ada_masalah' => ['required', 'in:ya,tidak'],
            'tanggal_kunjungan' => ['required', 'date', 'before_or_equal:today'],
            'keluhan' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'anak_id' => 'nama anak', 'tanggal_kunjungan' => 'tanggal kunjungan',
            'ada_masalah' => 'masalah pertumbuhan', 'keluhan' => 'keluhan',
        ]);

        // Tanggal kunjungan tidak boleh sebelum anak lahir
        $anak = Anak::find($data['anak_id']);
        if (Carbon::parse($data['tanggal_kunjungan'])->lt($anak->tanggal_lahir)) {
            return back()->withInput()->withErrors([
                'tanggal_kunjungan' => 'Tanggal kunjungan tidak boleh sebelum tanggal lahir anak.',
            ]);
        }

        // Gabungkan dengan draf lama (jika pengguna kembali dari langkah 2)
        session([self::SESI => array_merge(session(self::SESI, []), $data)]);

        return redirect()->route('kunjungan.pengukuran');
    }

    // ---------------- LANGKAH 2 ----------------
    public function langkah2()
    {
        if (! $draf = $this->drafAtauNull(1)) {
            return redirect()->route('kunjungan.baru');
        }

        return view('kunjungan.langkah2', [
            'draf' => $draf,
            'anak' => Anak::find($draf['anak_id']),
            // Hanya data alat yang masuk SETELAH halaman ini dibuka yang dipakai
            'idAwal' => PengukuranAlat::max('id') ?? 0,
        ]);
    }

    public function simpanLangkah2(Request $request, PenilaianGizi $penilai)
    {
        if (! $draf = $this->drafAtauNull(1)) {
            return redirect()->route('kunjungan.baru');
        }

        // Ganti koma menjadi titik, agar "11,2" juga diterima
        $request->merge([
            'berat_badan' => str_replace(',', '.', (string) $request->berat_badan),
            'tinggi_badan' => str_replace(',', '.', (string) $request->tinggi_badan),
        ]);
        $data = $request->validate([
            'berat_badan' => ['required', 'numeric', 'between:1,40'],
            'tinggi_badan' => ['required', 'numeric', 'between:40,130'],
            'cara_ukur' => ['nullable', 'in:berdiri'],   // "berdiri" = hasil kamera YOLO
        ], [], ['berat_badan' => 'berat badan', 'tinggi_badan' => 'tinggi badan']);

        $anak = Anak::find($draf['anak_id']);
        $usia = $anak->usiaBulan(Carbon::parse($draf['tanggal_kunjungan']));

        // Permenkes No. 2 Tahun 2020: anak di bawah 24 bulan seharusnya diukur
        // telentang (panjang badan). Kamera YOLO mengukur anak BERDIRI, jadi
        // hasilnya ditambah 0,7 cm agar setara panjang badan.
        $tinggiUkur = round((float) $data['tinggi_badan'], 1);
        $dikoreksi = ($data['cara_ukur'] ?? null) === 'berdiri' && $usia < 24;
        $data['tinggi_badan'] = $dikoreksi ? $tinggiUkur + 0.7 : $tinggiUkur;

        $hasil = $penilai->nilai($anak->jenis_kelamin, $usia, (float) $data['berat_badan'], (float) $data['tinggi_badan']);

        session([self::SESI => array_merge($draf, $data, $hasil, [
            'usia_bulan' => $usia,
            'tinggi_ukur' => $tinggiUkur,      // angka yang terbaca alat (untuk diisi ulang jika kembali)
            'dikoreksi_berdiri' => $dikoreksi,
        ])]);

        return redirect()->route('kunjungan.hasil');
    }

    // ---------------- LANGKAH 3 ----------------
    public function langkah3()
    {
        if (! $draf = $this->drafAtauNull(2)) {
            return redirect()->route('kunjungan.pengukuran');
        }

        return view('kunjungan.langkah3', [
            'k' => new Kunjungan(array_merge($draf, ['tanggal_kunjungan' => $draf['tanggal_kunjungan'].' '.now()->format('H:i')])),
            'anak' => Anak::find($draf['anak_id']),
            'tinggiUkur' => ! empty($draf['dikoreksi_berdiri']) ? $draf['tinggi_ukur'] : null,
        ]);
    }

    public function simpan(Request $request)
    {
        if (! $draf = $this->drafAtauNull(2)) {
            return redirect()->route('kunjungan.baru');
        }

        Kunjungan::create(array_merge($draf, [
            'user_id' => $request->user()->id,
            'ada_masalah' => $draf['ada_masalah'] === 'ya',
            'tanggal_kunjungan' => Carbon::parse($draf['tanggal_kunjungan'])->setTimeFrom(now()),
        ]));

        session()->forget(self::SESI);

        return redirect()->route('riwayat.index')->with('sukses', 'Hasil kunjungan berhasil disimpan.');
    }

    /** Ambil draf dari session, atau null jika langkah sebelumnya belum diisi. */
    private function drafAtauNull(int $langkahMinimal): ?array
    {
        $draf = session(self::SESI);
        if (! $draf || empty($draf['anak_id'])) {
            return null;
        }
        if ($langkahMinimal >= 2 && empty($draf['berat_badan'])) {
            return null;
        }

        return $draf;
    }
}
