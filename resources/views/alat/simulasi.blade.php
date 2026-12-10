@extends('layouts.app')
@section('judul', 'Simulasi Alat IoT')

@section('konten')
    <x-remah :items="['Alat IoT', 'Simulasi']" />
    <div class="judul-halaman">
        <h1>Simulasi Alat IoT</h1>
        <p>Halaman ini meniru alat ukur. Buka halaman <b>Pengukuran</b> di tab lain, lalu jalankan simulasi dari sini.</p>
    </div>
    <x-notifikasi />

    <form method="POST" class="kartu kartu-form" style="max-width: 680px" id="form-simulasi">
        @csrf
        <div class="grid-2">
            <div class="isian">
                <label class="label" for="berat">Berat badan akhir (kg)</label>
                <input id="berat" name="berat" type="number" step="0.1" value="11.2" class="input">
            </div>
            <div class="isian">
                <label class="label" for="tinggi">Tinggi badan akhir (cm)</label>
                <input id="tinggi" name="tinggi" type="number" step="0.1" value="85" class="input">
            </div>
        </div>
        <p id="info-simulasi" style="font-size: 13px; min-height: 20px"></p>
        <div class="baris-aksi">
            <a href="{{ route('kunjungan.pengukuran') }}" target="_blank" class="tombol tombol-garis">Buka halaman Pengukuran</a>
            <div style="display: flex; gap: 8px">
                <button class="tombol tombol-garis-primer">Kirim sekali</button>
                <button type="button" class="tombol tombol-utama" id="mulai-simulasi">Simulasi pengukuran langsung</button>
            </div>
        </div>
    </form>

    <div class="tabel-wadah" style="max-width: 680px; margin-top: 20px">
        <table class="tabel">
            <thead><tr><th>Waktu</th><th>Alat</th><th>Berat</th><th>Tinggi</th></tr></thead>
            <tbody>
            @forelse ($terakhir as $u)
                <tr><td>{{ $u->created_at->format('d/m H:i:s') }}</td><td>{{ $u->kode_alat }}</td><td>{{ $u->berat_badan }} kg</td><td>{{ $u->tinggi_badan }} cm</td></tr>
            @empty
                <tr><td colspan="4" class="kosong">Belum ada data dari alat.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
<script>
    // Meniru anak naik ke timbangan: angka naik & bergoyang dulu, lalu stabil.
    // Data dikirim setiap 0,3 detik, persis seperti alat ESP32 sungguhan.
    document.getElementById('mulai-simulasi').addEventListener('click', async function () {
        const tombol = this;
        const info = document.getElementById('info-simulasi');
        const targetBerat = parseFloat(document.getElementById('berat').value);
        const targetTinggi = parseFloat(document.getElementById('tinggi').value);
        const token = document.querySelector('meta[name="csrf-token"]').content;
        const acak = (besar) => (Math.random() * 2 - 1) * besar;

        tombol.disabled = true;
        const jumlahLangkah = 30;
        for (let i = 1; i <= jumlahLangkah; i++) {
            const naik = 1 - Math.exp(-i / 2);                  // mendekati nilai akhir
            const goyang = i < 14 ? 1 : 0.08;                    // goyang besar di awal, kecil saat stabil
            const berat = targetBerat * naik + acak(0.6 * goyang);
            const tinggi = targetTinggi * Math.min(1, 0.85 + i / 40) + acak(3 * goyang);

            await fetch('{{ route('alat.simulasi') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ berat: Math.max(0, berat).toFixed(2), tinggi: Math.max(0, tinggi).toFixed(1) }),
            });
            info.textContent = `Mengirim data ${i}/${jumlahLangkah}: ${berat.toFixed(2)} kg, ${tinggi.toFixed(1)} cm`;
            await new Promise(r => setTimeout(r, 300));
        }
        info.textContent = 'Simulasi selesai. Cek halaman Pengukuran: angka seharusnya sudah terkunci.';
        tombol.disabled = false;
    });
</script>
@endpush
