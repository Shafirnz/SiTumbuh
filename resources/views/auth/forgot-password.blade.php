@extends('layouts.guest')
@section('judul', 'Lupa Kata Sandi')

@section('konten')
    <h2>Lupa Kata Sandi</h2>
    <p class="sub">Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat kata sandi baru.</p>

    <x-notifikasi />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="isian">
            <label class="label" for="email">Email</label>
            <div class="input-ikon">
                <x-icon name="mail" />
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="input" placeholder="Masukkan email Anda" required>
            </div>
        </div>
        <button type="submit" class="tombol tombol-utama tombol-penuh">Kirim Tautan Reset</button>
    </form>

    <div class="daftar"><a href="{{ route('login') }}">Kembali ke halaman masuk</a></div>
@endsection
