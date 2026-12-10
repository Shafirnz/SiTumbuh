@extends('layouts.app')
@section('judul', 'Ubah Kunjungan')

@section('tagline', 'Sistem pemantauan pertumbuhan dan perkembangan anak')

@section('konten')
    <x-remah :items="['Riwayat', 'Ubah']" />
    <div class="judul-halaman"><h1>Ubah data kunjungan</h1><p>{{ $k->anak->nama }} — z-score akan dihitung ulang otomatis setelah disimpan.</p></div>

    <form method="POST" action="{{ route('riwayat.update', $k) }}" class="kartu">
        @csrf @method('PUT')
        <div class="kartu-judul"><h2>Data kunjungan</h2><span class="catatan-wajib"><span class="wajib">*</span> Wajib diisi</span></div>

        <div class="grid-2">
            <div class="isian">
                <label class="label">Tanggal kunjungan <span class="wajib">*</span></label>
                <input type="date" name="tanggal_kunjungan" max="{{ date('Y-m-d') }}" value="{{ old('tanggal_kunjungan', $k->tanggal_kunjungan->format('Y-m-d')) }}" class="input @error('tanggal_kunjungan') salah @enderror">
                @error('tanggal_kunjungan') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>
            <div class="isian">
                <label class="label">Masalah pertumbuhan? <span class="wajib">*</span></label>
                @php $m = old('ada_masalah', $k->ada_masalah ? 'ya' : 'tidak'); @endphp
                <select name="ada_masalah" class="input">
                    <option value="ya" @selected($m === 'ya')>Ya</option>
                    <option value="tidak" @selected($m === 'tidak')>Tidak</option>
                </select>
            </div>
            <div class="isian">
                <label class="label">Berat badan (kg) <span class="wajib">*</span></label>
                <input name="berat_badan" inputmode="decimal" value="{{ old('berat_badan', $k->berat_badan) }}" class="input @error('berat_badan') salah @enderror">
                @error('berat_badan') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>
            <div class="isian">
                <label class="label">Tinggi badan (cm) <span class="wajib">*</span></label>
                <input name="tinggi_badan" inputmode="decimal" value="{{ old('tinggi_badan', $k->tinggi_badan) }}" class="input @error('tinggi_badan') salah @enderror">
                @error('tinggi_badan') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="isian">
            <label class="label">Keluhan <span class="wajib">*</span></label>
            <textarea name="keluhan" class="input @error('keluhan') salah @enderror">{{ old('keluhan', $k->keluhan) }}</textarea>
            @error('keluhan') <div class="pesan-salah">{{ $message }}</div> @enderror
        </div>

        <div class="baris-aksi">
            <a href="{{ route('riwayat.index') }}" class="tombol tombol-garis tombol-lebar">Kembali</a>
            <button type="submit" class="tombol tombol-utama tombol-lebar">Simpan</button>
        </div>
    </form>
@endsection
