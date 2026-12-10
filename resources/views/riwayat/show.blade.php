@extends('layouts.app')
@section('judul', 'Detail Kunjungan')

@section('tagline', 'Sistem pemantauan pertumbuhan dan perkembangan anak')

@section('konten')
    <x-remah :items="['Riwayat', 'Detail']" />
    <div class="judul-halaman"><h1>Detail Kunjungan</h1></div>

    <div class="kartu">
        @include('kunjungan._hasil')

        <div class="grid-2" style="margin-top: 20px">
            <div class="kotak-angka"><div class="nama">Masalah pertumbuhan</div><div style="color:var(--teks); margin-top:6px">{{ $k->ada_masalah ? 'Ya' : 'Tidak' }}</div></div>
            <div class="kotak-angka"><div class="nama">Keluhan</div><div style="color:var(--teks); margin-top:6px">{{ $k->keluhan ?: '-' }}</div></div>
        </div>
        <p style="font-size: 13px; margin-top: 14px">Dicatat oleh: {{ $k->petugas?->name ?? '-' }}</p>

        <div class="baris-aksi">
            <a href="{{ route('riwayat.index') }}" class="tombol tombol-garis tombol-lebar">Kembali</a>
            <a href="{{ route('riwayat.edit', $k) }}" class="tombol tombol-utama tombol-lebar">Ubah</a>
        </div>
    </div>
@endsection
