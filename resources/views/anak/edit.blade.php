@extends('layouts.app')
@section('judul', 'Ubah Data Anak')

@section('konten')
    <x-remah :items="['Data Anak', 'Ubah']" />
    <div class="judul-halaman"><h1>Ubah data anak</h1><p>Perbarui identitas {{ $anak->nama }}</p></div>

    <form method="POST" action="{{ route('anak.update', $anak) }}">
        @csrf
        @method('PUT') {{-- form HTML hanya mengenal GET/POST, jadi PUT "ditiru" dengan @method --}}
        @include('anak._form')
    </form>
@endsection
