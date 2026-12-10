<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\Kunjungan;
use App\Services\PenilaianGizi;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Menu "Riwayat": daftar semua hasil pengukuran + lihat, ubah, hapus.
 */
class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $riwayat = Kunjungan::with('anak')
            ->when($request->filled('anak_id'), fn ($q) => $q->where('anak_id', $request->anak_id))
            ->when($request->filled('mulai'), fn ($q) => $q->whereDate('tanggal_kunjungan', '>=', $request->mulai))
            ->when($request->filled('selesai'), fn ($q) => $q->whereDate('tanggal_kunjungan', '<=', $request->selesai))
            ->orderByDesc('tanggal_kunjungan')
            ->paginate(10)
            ->withQueryString();

        return view('riwayat.index', [
            'riwayat' => $riwayat,
            'daftarAnak' => Anak::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function show(Kunjungan $kunjungan)
    {
        return view('riwayat.show', ['k' => $kunjungan->load('anak.posyandu', 'petugas'), 'anak' => $kunjungan->anak]);
    }

    public function edit(Kunjungan $kunjungan)
    {
        return view('riwayat.edit', ['k' => $kunjungan->load('anak')]);
    }

    public function update(Request $request, Kunjungan $kunjungan, PenilaianGizi $penilai)
    {
        $request->merge([
            'berat_badan' => str_replace(',', '.', (string) $request->berat_badan),
            'tinggi_badan' => str_replace(',', '.', (string) $request->tinggi_badan),
        ]);
        $data = $request->validate([
            'tanggal_kunjungan' => ['required', 'date', 'before_or_equal:today'],
            'ada_masalah' => ['required', 'in:ya,tidak'],
            'keluhan' => ['required', 'string', 'max:1000'],
            'berat_badan' => ['required', 'numeric', 'between:1,40'],
            'tinggi_badan' => ['required', 'numeric', 'between:40,130'],
        ], [], ['tanggal_kunjungan' => 'tanggal kunjungan', 'berat_badan' => 'berat badan', 'tinggi_badan' => 'tinggi badan']);

        // Hitung ulang z-score karena berat/tinggi/tanggal bisa berubah
        $anak = $kunjungan->anak;
        $tanggal = Carbon::parse($data['tanggal_kunjungan'])->setTimeFrom($kunjungan->tanggal_kunjungan);
        $usia = $anak->usiaBulan($tanggal);
        $hasil = $penilai->nilai($anak->jenis_kelamin, $usia, (float) $data['berat_badan'], (float) $data['tinggi_badan']);

        $kunjungan->update(array_merge($data, $hasil, [
            'tanggal_kunjungan' => $tanggal,
            'ada_masalah' => $data['ada_masalah'] === 'ya',
            'usia_bulan' => $usia,
        ]));

        return redirect()->route('riwayat.index')->with('sukses', 'Data kunjungan berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();

        return back()->with('sukses', 'Data kunjungan berhasil dihapus.');
    }
}
