<?php

namespace App\Http\Controllers;

use App\Models\PengukuranAlat;
use Illuminate\Http\Request;

/**
 * Penghubung antara alat ukur IoT dan halaman Pengukuran.
 *
 *  Alat IoT  --POST /api/alat/pengukuran-->  Laravel (disimpan ke tabel pengukuran_alat)
 *  Halaman Pengukuran  --GET /alat/terbaru (tiap 1,5 detik)-->  angka terbaru
 */
class AlatController extends Controller
{
    /** Dipanggil oleh ALAT IoT untuk mengirim hasil ukur. */
    public function terima(Request $request)
    {
        // 1. Cek kata kunci alat (agar orang lain tidak bisa mengirim data palsu)
        $token = $request->header('X-Alat-Token') ?? $request->input('token');
        if ($token !== config('services.alat.token')) {
            return response()->json(['pesan' => 'Token alat salah'], 401);
        }

        // 2. Periksa formatnya. Rentang dibuat longgar karena alat mengirim data
        //    terus-menerus (termasuk saat anak baru naik ke timbangan).
        //    Angka final tetap divalidasi saat petugas menekan Simpan.
        $data = $request->validate([
            'berat' => ['required', 'numeric', 'between:0,200'],
            'tinggi' => ['required', 'numeric', 'between:0,250'],
            'kode_alat' => ['nullable', 'string', 'max:50'],
        ]);

        // 3. Simpan
        $ukur = PengukuranAlat::create([
            'kode_alat' => $data['kode_alat'] ?? 'alat-1',
            'berat_badan' => $data['berat'],
            'tinggi_badan' => $data['tinggi'],
        ]);

        return response()->json(['pesan' => 'Data diterima', 'id' => $ukur->id], 201);
    }

    /**
     * Dipanggil oleh HALAMAN PENGUKURAN untuk mengambil angka terbaru.
     * Hanya mengembalikan data yang masuk SETELAH halaman dibuka (?setelah=id).
     */
    public function terbaru(Request $request)
    {
        $ukur = PengukuranAlat::where('id', '>', (int) $request->query('setelah', 0))->latest('id')->first();

        return response()->json($ukur ? [
            'ada' => true,
            'id' => $ukur->id,
            'berat' => $ukur->berat_badan,
            'tinggi' => $ukur->tinggi_badan,
            'waktu' => $ukur->created_at->format('H:i:s'),
        ] : ['ada' => false]);
    }

    /** Halaman untuk MENIRU alat IoT (uji coba tanpa alat). */
    public function simulasi()
    {
        return view('alat.simulasi', ['terakhir' => PengukuranAlat::latest('id')->take(5)->get()]);
    }

    public function kirimSimulasi(Request $request)
    {
        $data = $request->validate([
            'berat' => ['required', 'numeric', 'between:0,200'],
            'tinggi' => ['required', 'numeric', 'between:0,250'],
        ]);
        PengukuranAlat::create(['kode_alat' => 'simulasi', 'berat_badan' => $data['berat'], 'tinggi_badan' => $data['tinggi']]);

        // Dipanggil dari tombol "Simulasi pengukuran langsung" (JavaScript)
        if ($request->wantsJson()) {
            return response()->json(['pesan' => 'ok']);
        }

        return back()->with('sukses', "Data uji terkirim: {$data['berat']} kg, {$data['tinggi']} cm");
    }
}
