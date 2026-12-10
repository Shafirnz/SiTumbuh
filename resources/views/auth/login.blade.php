@extends('layouts.guest')
@section('judul', 'Masuk')

@section('konten')
    <h2>Selamat Datang</h2>
    <p class="sub">Silakan masukkan akun Anda</p>

    <x-notifikasi />

    <form method="POST" action="{{ route('login') }}">
        @csrf {{-- token keamanan, WAJIB ada di setiap form POST --}}

        <div class="isian">
            <label class="label" for="email">Email</label>
            <div class="input-ikon">
                <x-icon name="mail" />
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') salah @enderror" placeholder="Masukkan email Anda" required autofocus>
            </div>
        </div>

        <div class="isian">
            <label class="label" for="password">Kata sandi</label>
            <div class="input-ikon">
                <x-icon name="lock" />
                <input id="password" type="password" name="password" class="input" placeholder="Masukkan kata sandi Anda" required>
                <button type="button" class="lihat-sandi" aria-label="Lihat kata sandi"><x-icon name="eye" /></button>
            </div>
        </div>

        <div class="baris-ingat">
            <label class="cek"><input type="checkbox" name="remember"> Ingat saya</label>
            <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
        </div>

        <button type="submit" class="tombol tombol-utama tombol-penuh">Masuk</button>
    </form>

    <div class="daftar">Belum memiliki akun? <a href="{{ route('register') }}">Daftar</a></div>
@endsection
