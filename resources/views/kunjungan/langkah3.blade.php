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
        <div class="baris-aksi" style="border-top:0">
            <a href="{{ route('kunjungan.pengukuran') }}" class="tombol tombol-garis tombol-lebar">Kembali</a>
            <button type="submit" class="tombol tombol-utama tombol-lebar">Simpan</button>
        </div>
    </form>
@endsection
