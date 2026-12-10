<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\Posyandu;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Menu "Data Anak": tampil, tambah, ubah, hapus, dan import data anak.
 */
class AnakController extends Controller
{
    /** Daftar anak (halaman berisi kartu-kartu). */
    public function index(Request $request)
    {
        $anak = Anak::with('posyandu')
            ->when($request->filled('nama'), fn ($q) => $q->where('nama', 'like', '%'.$request->nama.'%'))
            ->when($request->filled('jenis_kelamin'), fn ($q) => $q->where('jenis_kelamin', $request->jenis_kelamin))
            ->when($request->filled('posyandu_id'), fn ($q) => $q->where('posyandu_id', $request->posyandu_id))
            ->orderBy('id')
            ->get();

        return view('anak.index', [
            'anak' => $anak,
            'daftarPosyandu' => Posyandu::orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('anak.create', ['anak' => new Anak, 'daftarPosyandu' => Posyandu::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        Anak::create($this->validasi($request));

        return redirect()->route('anak.index')->with('sukses', 'Data anak berhasil disimpan.');
    }

    /** Detail satu anak. */
    public function show(Anak $anak)
    {
        $anak->load(['posyandu', 'kunjungan' => fn ($q) => $q->orderByDesc('tanggal_kunjungan')]);

        return view('anak.show', compact('anak'));
    }

    public function edit(Anak $anak)
    {
        return view('anak.edit', ['anak' => $anak, 'daftarPosyandu' => Posyandu::orderBy('nama')->get()]);
    }

    public function update(Request $request, Anak $anak)
    {
        $anak->update($this->validasi($request, $anak));

        return redirect()->route('anak.index')->with('sukses', 'Data anak berhasil diperbarui.');
    }

    public function destroy(Anak $anak)
    {
        $anak->delete(); // riwayat kunjungan anak ikut terhapus (cascade)

        return redirect()->route('anak.index')->with('sukses', 'Data anak berhasil dihapus.');
    }

    /** Aturan validasi yang dipakai saat tambah & ubah. */
    private function validasi(Request $request, ?Anak $anak = null): array
    {
        return $request->validate([
            'nik' => ['required', 'digits:16', Rule::unique('anak', 'nik')->ignore($anak?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today', 'after:'.now()->subYears(6)->toDateString()],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'nama_ibu' => ['required', 'string', 'max:100'],
            'nama_bapak' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:255'],
            'posyandu_id' => ['required', 'exists:posyandu,id'],
        ], [
            'tanggal_lahir.after' => 'Aplikasi ini untuk balita (di bawah 6 tahun).',
        ], [
            'nik' => 'NIK', 'nama' => 'nama lengkap anak', 'tanggal_lahir' => 'tanggal lahir',
            'jenis_kelamin' => 'jenis kelamin', 'nama_ibu' => 'nama ibu', 'nama_bapak' => 'nama bapak',
            'alamat' => 'alamat', 'posyandu_id' => 'nama posyandu',
        ]);
    }

    // ------------------------------------------------------------------
    //  IMPORT dari file CSV (bisa dibuat dari Excel: File > Save As > CSV)
    // ------------------------------------------------------------------

    public function import(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:csv,txt', 'max:2048']], [], ['file' => 'file CSV']);

        $baris = file($request->file('file')->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $pemisah = substr_count($baris[0] ?? '', ';') > substr_count($baris[0] ?? '', ',') ? ';' : ',';
        $header = array_map(fn ($h) => strtolower(trim($h, " \t\n\r\0\x0B\xEF\xBB\xBF")), str_getcsv(array_shift($baris), $pemisah));

        $berhasil = 0;
        $gagal = [];
        foreach ($baris as $i => $isi) {
            $kolom = str_getcsv($isi, $pemisah);
            if (count($kolom) !== count($header)) {
                $gagal[] = 'Baris '.($i + 2).': jumlah kolom tidak sesuai';

                continue;
            }
            $data = array_combine($header, array_map('trim', $kolom));

            // Posyandu dicari berdasarkan nama; jika belum ada, dibuat otomatis
            $posyandu = Posyandu::firstOrCreate(
                ['nama' => $data['posyandu'] ?? '-'],
                ['puskesmas' => 'Puskesmas '.($data['posyandu'] ?? '-')]
            );
            $jk = strtoupper(substr($data['jenis_kelamin'] ?? '', 0, 1));
            try {
                $tgl = Carbon::parse(str_replace('/', '-', $data['tanggal_lahir'] ?? ''))->toDateString();
            } catch (\Throwable) {
                $tgl = null;
            }

            $nilai = [
                'nik' => $data['nik'] ?? null,
                'nama' => $data['nama'] ?? null,
                'tanggal_lahir' => $tgl,
                'jenis_kelamin' => $jk,
                'nama_ibu' => $data['nama_ibu'] ?? null,
                'nama_bapak' => $data['nama_bapak'] ?? null,
                'alamat' => $data['alamat'] ?? null,
                'posyandu_id' => $posyandu->id,
            ];
            $v = Validator::make($nilai, [
                'nik' => ['required', 'digits:16', 'unique:anak,nik'],
                'nama' => ['required'],
                'tanggal_lahir' => ['required', 'date'],
                'jenis_kelamin' => ['required', 'in:L,P'],
                'nama_ibu' => ['required'],
                'nama_bapak' => ['required'],
                'alamat' => ['required'],
            ]);
            if ($v->fails()) {
                $gagal[] = 'Baris '.($i + 2).': '.$v->errors()->first();

                continue;
            }
            Anak::create($nilai);
            $berhasil++;
        }

        return redirect()->route('anak.index')
            ->with('sukses', "$berhasil data anak berhasil diimpor.")
            ->with('gagal_import', $gagal);
    }

    /** Unduh contoh file CSV untuk import. */
    public function templateImport()
    {
        $isi = "nik,nama,tanggal_lahir,jenis_kelamin,nama_ibu,nama_bapak,alamat,posyandu\n"
            ."3276000000000099,Nama Anak,2024-01-31,L,Nama Ibu,Nama Bapak,Jl. Contoh No. 1,Pasir Kaliki\n";

        return response($isi, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template-import-anak.csv"',
        ]);
    }
}
