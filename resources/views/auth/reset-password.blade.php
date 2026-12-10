@extends('layouts.guest')
@section('judul', 'Buat Kata Sandi Baru')

@section('konten')
    <h2>Kata Sandi Baru</h2>
    <p class="sub">Silakan buat kata sandi baru untuk akun Anda.</p>

    <x-notifikasi />

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="isian">
            <label class="label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $email) }}" class="input" required>
        </div>
        <div class="isian">
            <label class="label" for="password">Kata sandi baru</label>
            <input id="password" type="password" name="password" class="input" required>
        </div>
        <div class="isian">
            <label class="label" for="password_confirmation">Ulangi kata sandi baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="input" required>
        </div>
        <button type="submit" class="tombol tombol-utama tombol-penuh">Simpan Kata Sandi</button>
    </form>
@endsection
