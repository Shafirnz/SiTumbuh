<?php

use App\Http\Controllers\AlatController;
use App\Http\Controllers\AnakController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Daftar alamat (URL) aplikasi SiTumbuh
|--------------------------------------------------------------------------
| Format: Route::metode('alamat', [Controller::class, 'fungsi'])->name('nama');
| "name" dipakai di Blade, contoh: route('anak.index') -> /anak
*/

Route::redirect('/', '/anak');

// ---------- Alat ukur IoT mengirim data ke sini (tanpa login, memakai ALAT_TOKEN) ----------
Route::post('/api/alat/pengukuran', [AlatController::class, 'terima']);

// ---------- Hanya untuk tamu (belum masuk) ----------
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);

    Route::get('/lupa-kata-sandi', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/lupa-kata-sandi', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-kata-sandi/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-kata-sandi', [AuthController::class, 'resetPassword'])->name('password.update');
});

// ---------- Hanya untuk pengguna yang sudah masuk ----------
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    // Data Anak
    Route::get('/anak/import/template', [AnakController::class, 'templateImport'])->name('anak.template');
    Route::post('/anak/import', [AnakController::class, 'import'])->name('anak.import');
    Route::resource('anak', AnakController::class)->parameters(['anak' => 'anak']);
    // resource() otomatis membuat 7 rute: index, create, store, show, edit, update, destroy

    // Kunjungan (formulir 3 langkah)
    Route::get('/kunjungan/baru', [KunjunganController::class, 'langkah1'])->name('kunjungan.baru');
    Route::post('/kunjungan/baru', [KunjunganController::class, 'simpanLangkah1']);
    Route::get('/kunjungan/baru/pengukuran', [KunjunganController::class, 'langkah2'])->name('kunjungan.pengukuran');
    Route::post('/kunjungan/baru/pengukuran', [KunjunganController::class, 'simpanLangkah2']);
    Route::get('/kunjungan/baru/hasil', [KunjunganController::class, 'langkah3'])->name('kunjungan.hasil');
    Route::post('/kunjungan/baru/hasil', [KunjunganController::class, 'simpan']);

    // Alat IoT: diambil halaman Pengukuran + halaman uji coba
    Route::get('/alat/terbaru', [AlatController::class, 'terbaru'])->name('alat.terbaru');
    Route::get('/alat/simulasi', [AlatController::class, 'simulasi'])->name('alat.simulasi');
    Route::post('/alat/simulasi', [AlatController::class, 'kirimSimulasi']);

    // Riwayat
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{kunjungan}', [RiwayatController::class, 'show'])->name('riwayat.show');
    Route::get('/riwayat/{kunjungan}/ubah', [RiwayatController::class, 'edit'])->name('riwayat.edit');
    Route::put('/riwayat/{kunjungan}', [RiwayatController::class, 'update'])->name('riwayat.update');
    Route::delete('/riwayat/{kunjungan}', [RiwayatController::class, 'destroy'])->name('riwayat.destroy');
});
