@extends('layouts.app')
@section('judul', 'Hasil Pengukuran')
@section('tagline', 'Sistem pemantauan pertumbuhan dan perkembangan anak')

@section('konten')
    <x-remah :items="['Kunjungan Baru', 'Hasil Pengukuran']" />
    <div class="judul-halaman"><h1>Hasil Pengukuran</h1></div>
    @include('kunjungan._langkah', ['aktif' => 3, 'nama' => ['Data Batita', 'Pengukuran', 'Hasil Pengukuran']])

    <form method="POST" action="{{ route('kunjungan.hasil') }}" class="kartu">
        @csrf
        @include('kunjungan._hasil')
        @if ($tinggiUkur)
            <p class="catatan-koreksi">
                Tinggi terbaca kamera {{ number_format($tinggiUkur, 1, ',', '.') }} cm (diukur berdiri).
                Karena usia anak di bawah 24 bulan, nilai ditambah 0,7 cm menjadi panjang badan
                {{ number_format($k->tinggi_badan, 1, ',', '.') }} cm sesuai Permenkes No. 2 Tahun 2020.
            </p>
        @endif
        <div class="baris-aksi" style="border-top:0">
            <a href="{{ route('kunjungan.pengukuran') }}" class="tombol tombol-garis tombol-lebar">Kembali</a>
            <button type="submit" class="tombol tombol-utama tombol-lebar">Simpan</button>
        </div>
    </form>
@endsection
