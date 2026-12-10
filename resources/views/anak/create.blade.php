@extends('layouts.app')
@section('judul', 'Tambah Data Anak')

@section('konten')
    <x-remah :items="['Data Anak', 'Tambah']" />
    <div class="judul-halaman"><h1>Input data anak</h1><p>Silakan lengkapi identitas anak</p></div>

    <form method="POST" action="{{ route('anak.store') }}">
        @csrf
        @include('anak._form')
    </form>
@endsection
