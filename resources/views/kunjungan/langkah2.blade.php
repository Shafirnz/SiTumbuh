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
                {{-- Gambar kamera dari program YOLO tim (situmbuh_yolo_stunting.py) --}}
                <img id="video" alt="">

                {{-- Marker posisi berdiri anak (garis putus-putus hijau) --}}
                <svg class="marker-badan" id="marker" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid meet" aria-hidden="true">
                    <circle cx="50" cy="12" r="7.5" />              {{-- kepala --}}
                    <line x1="50" y1="19.5" x2="50" y2="60" />      {{-- badan --}}
                    <line x1="50" y1="28" x2="35" y2="46" />        {{-- tangan kiri --}}
                    <line x1="50" y1="28" x2="65" y2="46" />        {{-- tangan kanan --}}
                    <line x1="50" y1="60" x2="40" y2="90" />        {{-- kaki kiri --}}
                    <line x1="50" y1="60" x2="60" y2="90" />        {{-- kaki kanan --}}
                    <ellipse cx="50" cy="93" rx="16" ry="3" />      {{-- titik pijakan kaki --}}
                </svg>

                <button type="button" class="placeholder" id="nyalakan">
                    <svg viewBox="0 0 24 24" class="ikon-kamera"><path d="M9 4.5 7.6 6.3H5a2.5 2.5 0 0 0-2.5 2.5v9A2.5 2.5 0 0 0 5 20.3h14a2.5 2.5 0 0 0 2.5-2.5v-9A2.5 2.5 0 0 0 19 6.3h-2.6L15 4.5Z" fill="#6b6b6b"/><circle cx="12" cy="13" r="3.6" fill="#ebebeb"/><circle cx="12" cy="13" r="1.6" fill="#6b6b6b"/></svg>
                    <span>Hubungkan kamera YOLO</span>
                    <small id="info-kamera"></small>
                </button>
            </div>

            {{-- Hasil ukur: bergerak langsung mengikuti alat IoT, lalu terkunci saat stabil --}}
            <div class="angka-ukur" id="angka-ukur">
                <label for="berat_badan">Berat Badan</label>
                <div class="baris">
                    <input id="berat_badan" name="berat_badan" inputmode="decimal" placeholder="--" value="{{ old('berat_badan', isset($draf['berat_badan']) ? number_format($draf['berat_badan'], 1, ',', '') : '') }}" autocomplete="off">
                    <span>kg</span>
                </div>
                <hr>
                <label for="tinggi_badan">Tinggi Badan</label>
                <div class="baris">
                    <input id="tinggi_badan" name="tinggi_badan" inputmode="decimal" placeholder="--" value="{{ old('tinggi_badan', isset($draf['tinggi_badan']) ? number_format($draf['tinggi_ukur'] ?? $draf['tinggi_badan'], 1, ',', '') : '') }}" autocomplete="off">
                    <span>cm</span>
                </div>

                <div class="status-alat" id="status-alat" data-keadaan="menunggu">
                    <i></i> <span>Menunggu data dari alat…</span>
                </div>
                <p class="petunjuk-alat" id="petunjuk-alat"></p>
                <button type="button" class="ukur-ulang" id="ukur-ulang" hidden>Ukur ulang</button>
                {{-- "berdiri" jika angka berasal dari kamera YOLO (dipakai untuk koreksi +0,7 cm) --}}
                <input type="hidden" name="cara_ukur" id="cara_ukur" value="{{ old('cara_ukur', $draf['cara_ukur'] ?? '') }}">
            </div>
        </div>

        <div class="baris-aksi tanpa-garis">
            <a href="{{ route('kunjungan.baru', ['lanjut' => 1]) }}" class="tombol tombol-garis tombol-lebar">Kembali</a>
            <button type="submit" class="tombol tombol-utama tombol-lebar">Simpan</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    // =====================================================================
    // Halaman ini membaca program YOLO tim (situmbuh_yolo_stunting.py):
    //   /stream      -> gambar kamera (sudah ada garis kalibrasi & kerangka tubuh)
    //   /api/status  -> tinggi & berat langsung, petunjuk posisi, hasil final
    //   /api/session/reset -> mulai pengukuran baru
    // Program YOLO sendiri yang memutuskan kapan hasil sudah presisi:
    //   tinggi final = median 15 frame yang stabil, berat final = timbangan LOCKED.
    // =====================================================================
    const ALAMAT_ALAT = {{ Js::from(rtrim(config('services.alat.kamera_url'), '/')) }};
    const PERINTAH_JALANKAN = 'Program YOLO belum berjalan. Jalankan: python situmbuh_yolo_stunting.py';

    const gambarKamera = document.getElementById('video');
    const tombolKamera = document.getElementById('nyalakan');
    const infoKamera = document.getElementById('info-kamera');
    const kotakKamera = document.getElementById('kamera');
    const inputBerat = document.getElementById('berat_badan');
    const inputTinggi = document.getElementById('tinggi_badan');
    const inputCara = document.getElementById('cara_ukur');
    const statusAlat = document.getElementById('status-alat');
    const petunjuk = document.getElementById('petunjuk-alat');
    const panel = document.getElementById('angka-ukur');
    const tombolUlang = document.getElementById('ukur-ulang');

    let tersambung = false;   // program YOLO bisa dihubungi
    let siap = false;         // sesi pengukuran baru sudah dimulai
    let terkunci = false;     // angka sudah final (dari alat atau diketik petugas)
    let sedangCek = false;

    const koma = (n, d = 1) => Number(n).toFixed(d).replace('.', ',');

    function ubahStatus(keadaan, teks, info = '') {
        statusAlat.dataset.keadaan = keadaan;    // menunggu | mengukur | terkunci | manual
        statusAlat.querySelector('span').textContent = teks;
        petunjuk.textContent = info;
    }

    // Angka "bergerak" halus dari nilai lama ke nilai baru
    function gerakkanAngka(input, nilaiBaru) {
        const awal = parseFloat(input.dataset.nilai || nilaiBaru);
        const mulai = performance.now();
        input.dataset.nilai = nilaiBaru;
        (function langkah(sekarang) {
            const t = Math.min(1, (sekarang - mulai) / 300);
            input.value = koma(awal + (nilaiBaru - awal) * t);
            if (t < 1 && !terkunci) requestAnimationFrame(langkah);
        })(mulai);
    }

    function kunci(berat, tinggi) {
        terkunci = true;
        inputBerat.value = koma(berat);
        inputTinggi.value = koma(tinggi);
        inputCara.value = 'berdiri';
        inputBerat.readOnly = inputTinggi.readOnly = true;
        panel.classList.add('terkunci');
        ubahStatus('terkunci', 'Terkunci — hasil sudah presisi');
        tombolUlang.hidden = false;
    }

    function bukaKunci() {
        terkunci = false;
        inputBerat.readOnly = inputTinggi.readOnly = false;
        inputBerat.value = inputTinggi.value = inputCara.value = '';
        delete inputBerat.dataset.nilai;
        delete inputTinggi.dataset.nilai;
        panel.classList.remove('terkunci');
        tombolUlang.hidden = true;
        ubahStatus('menunggu', 'Menunggu anak berdiri di titik ukur…');
    }

    // Mulai sesi baru di program YOLO, agar hasil anak sebelumnya tidak terbawa
    async function mulaiSesiBaru() {
        siap = false;
        try {
            await fetch(ALAMAT_ALAT + '/api/session/reset', { method: 'POST' });
            siap = true;
        } catch (e) { /* dicoba lagi pada pengecekan berikutnya */ }
    }

    tombolUlang.addEventListener('click', async function () {
        bukaKunci();
        await mulaiSesiBaru();
    });

    // Jika petugas mengetik sendiri, berhenti mengikuti alat
    [inputBerat, inputTinggi].forEach(input => input.addEventListener('input', function () {
        if (input.readOnly) return;
        terkunci = true;
        inputCara.value = '';
        tombolUlang.hidden = false;
        ubahStatus('manual', 'Diisi manual oleh petugas');
    }));

    // Jika kembali dari langkah 3, angka lama dipertahankan
    if (inputBerat.value && inputTinggi.value) {
        terkunci = true;
        tombolUlang.hidden = false;
        if (inputCara.value === 'berdiri') {
            inputBerat.readOnly = inputTinggi.readOnly = true;
            panel.classList.add('terkunci');
            ubahStatus('terkunci', 'Terkunci — hasil sudah presisi');
        } else {
            ubahStatus('manual', 'Diisi manual oleh petugas');
        }
    }

    function tampilkanKamera() {
        gambarKamera.src = ALAMAT_ALAT + '/stream';   // tanpa ?query: program YOLO mencocokkan alamat persis
        gambarKamera.style.display = 'block';
        kotakKamera.classList.add('tersambung');
        document.getElementById('marker').classList.add('tampil');
        tombolKamera.style.display = 'none';
    }

    function putus() {
        tersambung = siap = false;
        gambarKamera.removeAttribute('src');
        gambarKamera.style.display = 'none';
        kotakKamera.classList.remove('tersambung');
        document.getElementById('marker').classList.remove('tampil');
        tombolKamera.style.display = '';
        infoKamera.textContent = PERINTAH_JALANKAN;
        if (!terkunci) ubahStatus('menunggu', 'Alat belum terhubung');
    }

    async function cekAlat() {
        if (sedangCek) return;
        sedangCek = true;
        try {
            const res = await fetch(ALAMAT_ALAT + '/api/status', { cache: 'no-store' });
            const d = await res.json();

            if (!tersambung) {
                tersambung = true;
                tampilkanKamera();
                if (!terkunci) await mulaiSesiBaru();
                return;
            }
            if (terkunci) return;
            if (!siap) { await mulaiSesiBaru(); return; }

            if (!d.calib || !d.calib.locked) {
                ubahStatus('menunggu', 'Kamera belum dikalibrasi',
                    'Buka ' + ALAMAT_ALAT + ' lalu klik titik-titik marker dan tekan Kunci Kalibrasi.');
                return;
            }

            const s = d.sesi || {};
            // Hasil final dari program YOLO -> kunci
            if (s.tinggi_final_cm != null && s.berat_final_kg != null) {
                kunci(s.berat_final_kg, s.tinggi_final_cm);
                return;
            }

            // Belum final -> tampilkan angka yang sedang terbaca
            if (d.berat_live_kg != null && d.berat_live_kg >= 0.5) gerakkanAngka(inputBerat, d.berat_live_kg);
            if (s.tinggi_final_cm != null) gerakkanAngka(inputTinggi, s.tinggi_final_cm);
            else if (d.tinggi_live_cm != null) gerakkanAngka(inputTinggi, d.tinggi_live_cm);

            const catatan = [];
            if (!d.scale_ok) catatan.push('Timbangan belum terhubung.');
            if (s.state === 'KOSONG') {
                ubahStatus('menunggu', 'Menunggu anak berdiri di titik ukur…', catatan.join(' '));
            } else if (s.tinggi_final_cm != null) {
                catatan.unshift('Tinggi sudah stabil, menunggu berat stabil di timbangan.');
                ubahStatus('mengukur', 'Mengukur… tahan posisi anak', catatan.join(' '));
            } else {
                // Petunjuk posisi dari program YOLO, mis. "Turunkan kedua tangan"
                const arahan = d.status === 'Terukur'
                    ? 'Tahan posisi (' + (s.n_frame || 0) + '/' + (s.n_target || 15) + ' gambar stabil).'
                    : (d.status || '');
                catatan.unshift(arahan);
                ubahStatus('mengukur', 'Mengukur… tahan posisi anak', catatan.join(' '));
            }
        } catch (e) {
            putus();
        } finally {
            sedangCek = false;
        }
    }

    tombolKamera.addEventListener('click', cekAlat);
    cekAlat();
    setInterval(cekAlat, 400);
</script>
@endpush
