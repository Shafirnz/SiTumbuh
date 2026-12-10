@extends('layouts.app')
@section('judul', 'Pengukuran')

@section('konten')
    <x-remah :items="['Kunjungan Baru', 'Pengukuran']" />
    <div class="judul-halaman"><h1>Pengukuran</h1></div>
    @include('kunjungan._langkah', ['aktif' => 2, 'nama' => ['Data Batita', 'Pengukuran', 'Hasil Pemantauan']])
    <x-notifikasi />

    <form method="POST" action="{{ route('kunjungan.pengukuran') }}" class="kartu kartu-ukur">
        @csrf
        <h2>Posisikan Subjek di Depan Kamera</h2>
        <p class="sub-ukur">Pastikan subjek berada pada titik yang ditentukan dan terlihat seluruh badan terlihat jelas dalam frame</p>

        <div class="pengukuran">
            <div class="kamera" id="kamera">
                <video id="video" autoplay playsinline muted></video>
                <div class="bingkai" id="bingkai"></div>
                <button type="button" class="placeholder" id="nyalakan">
                    <svg viewBox="0 0 24 24" class="ikon-kamera"><path d="M9 4.5 7.6 6.3H5a2.5 2.5 0 0 0-2.5 2.5v9A2.5 2.5 0 0 0 5 20.3h14a2.5 2.5 0 0 0 2.5-2.5v-9A2.5 2.5 0 0 0 19 6.3h-2.6L15 4.5Z" fill="#6b6b6b"/><circle cx="12" cy="13" r="3.6" fill="#ebebeb"/><circle cx="12" cy="13" r="1.6" fill="#6b6b6b"/></svg>
                    <span>Nyalakan kamera</span>
                    <small id="info-kamera"></small>
                </button>
            </div>

            {{-- Hasil ukur. Untuk sekarang diisi manual oleh petugas. --}}
            <div class="angka-ukur">
                <label for="berat_badan">Berat Badan</label>
                <div class="baris">
                    <input id="berat_badan" name="berat_badan" inputmode="decimal" placeholder="--" value="{{ old('berat_badan', $draf['berat_badan'] ?? '') }}" autocomplete="off">
                    <span>kg</span>
                </div>
                <hr>
                <label for="tinggi_badan">Tinggi Badan</label>
                <div class="baris">
                    <input id="tinggi_badan" name="tinggi_badan" inputmode="decimal" placeholder="--" value="{{ old('tinggi_badan', $draf['tinggi_badan'] ?? '') }}" autocomplete="off">
                    <span>cm</span>
                </div>
            </div>
        </div>

        <div class="baris-aksi tanpa-garis">
            <a href="{{ route('kunjungan.baru') }}" class="tombol tombol-garis tombol-lebar">Kembali</a>
            <button type="submit" class="tombol tombol-utama tombol-lebar">Simpan</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    // Menyalakan kamera laptop/HP (butuh izin pengguna).
    // Catatan: browser hanya mengizinkan kamera di https:// atau http://localhost / 127.0.0.1
    document.getElementById('nyalakan').addEventListener('click', async function () {
        const info = document.getElementById('info-kamera');
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
            const video = document.getElementById('video');
            video.srcObject = stream;
            video.style.display = 'block';
            document.getElementById('bingkai').style.display = 'block';
            this.style.display = 'none';
        } catch (e) {
            info.textContent = 'Kamera tidak dapat dibuka: ' + e.message;
        }
    });
</script>
@endpush
