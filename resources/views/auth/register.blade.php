@extends('layouts.guest')
@section('judul', 'Daftar')

@section('konten')
    <h2>Buat Akun</h2>
    <p class="sub">Daftarkan akun petugas Posyandu / Puskesmas</p>

    <x-notifikasi />

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="isian">
            <label class="label" for="name">Nama lengkap</label>
            <input id="name" name="name" value="{{ old('name') }}" class="input" placeholder="Masukkan nama lengkap" required>
        </div>
        <div class="isian">
            <label class="label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input" placeholder="Masukkan email" required>
        </div>
        <div class="grid-2">
            <div class="isian">
                <label class="label" for="jabatan">Jabatan</label>
                <input id="jabatan" name="jabatan" value="{{ old('jabatan', 'Petugas kesehatan') }}" class="input">
            </div>
            <div class="isian">
                <label class="label" for="instansi">Instansi</label>
                <input id="instansi" name="instansi" value="{{ old('instansi', 'Puskesmas / Posyandu') }}" class="input">
            </div>
        </div>
        <div class="grid-2">
            <div class="isian">
                <label class="label" for="password">Kata sandi</label>
                <input id="password" type="password" name="password" class="input" placeholder="Min. 8 karakter" required>
            </div>
            <div class="isian">
                <label class="label" for="password_confirmation">Ulangi kata sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input" required>
            </div>
        </div>
        <button type="submit" class="tombol tombol-utama tombol-penuh">Daftar</button>
    </form>

    <div class="daftar">Sudah memiliki akun? <a href="{{ route('login') }}">Masuk</a></div>
@endsection
