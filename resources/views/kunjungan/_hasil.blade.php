{{-- Isi kartu hasil pengukuran. Dipakai di Langkah 3 dan di Riwayat > Lihat.
     Variabel: $k (Kunjungan) dan $anak (Anak) --}}
@php
    $s = $k->status_pertumbuhan;
    $kelasStatus = str_starts_with($s, 'Stunting') ? 'bahaya' : ($s === 'Normal' ? 'normal' : 'waspada');
    $angka = fn ($z) => $z === null ? '-' : str_replace('.', ',', number_format($z, 1));
@endphp
<div class="kartu-judul" style="border:0; margin-bottom:6px">
    <h2>Hasil Pengukuran</h2>
    <span>{{ $k->tanggal_kunjungan->translatedFormat('d M Y, H:i') }}</span>
</div>

<div class="profil-anak">
    <div class="avatar besar">{{ $anak->inisial }}</div>
    <div>
        <h2>{{ $anak->nama }}</h2>
        <div class="meta"><span>{{ $anak->jenis_kelamin_label }}</span><span class="titik"></span><span>{{ \App\Models\Anak::formatUsia($k->usia_bulan) }}</span></div>
    </div>
</div>

<div class="grid-3">
    <div class="kotak-angka"><div class="nama">Berat Badan</div><div class="nilai">{{ number_format($k->berat_badan, 1, ',', '.') }} kg</div></div>
    <div class="kotak-angka"><div class="nama">Tinggi Badan</div><div class="nilai">{{ number_format($k->tinggi_badan, 1, ',', '.') }} cm</div></div>
    <div class="kotak-angka {{ $kelasStatus }}"><div class="nama">Status Pertumbuhan</div><div class="nilai">{{ $s }}</div></div>
</div>

<h3 style="margin: 28px 0 14px">Indikator Antropometri (Standar WHO)</h3>
<div class="tabel-wadah">
    <table class="tabel">
        <thead><tr><th>Indikator</th><th>Hasil (Z-Score)</th><th>Kategori</th></tr></thead>
        <tbody>
            <tr><td>BB/U (Berat Badan menurut Umur)</td><td><b>{{ $angka($k->z_bbu) }}</b></td><td><x-lencana-status :status="$k->kategori_bbu" /></td></tr>
            <tr><td>TB/U (Tinggi Badan menurut Umur)</td><td><b>{{ $angka($k->z_tbu) }}</b></td><td><x-lencana-status :status="$k->kategori_tbu" /></td></tr>
            <tr><td>BB/TB (Berat Badan menurut Tinggi Badan)</td><td><b>{{ $angka($k->z_bbtb) }}</b></td><td><x-lencana-status :status="$k->kategori_bbtb" /></td></tr>
        </tbody>
    </table>
</div>

<div class="rekomendasi">
    <h3>Rekomendasi</h3>
    <p>{{ $k->rekomendasi }}</p>
</div>
