@extends('layouts.app')
@section('judul', 'Riwayat')
@section('tagline', 'Sistem pemantauan pertumbuhan dan perkembangan anak')

@section('konten')
    <x-remah :items="['Riwayat']" />
    <div class="judul-halaman"><h1>Riwayat Pengukuran Anak</h1></div>
    <x-notifikasi />

    <form method="GET" class="kartu filter" style="margin-bottom: 24px">
        <div class="isian">
            <label class="label">Nama</label>
            <select name="anak_id" class="input" onchange="this.form.submit()">
                <option value="">Masukkan nama anak</option>
                @foreach ($daftarAnak as $a)
                    <option value="{{ $a->id }}" @selected(request('anak_id') == $a->id)>{{ $a->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="isian">
            <label class="label">Tanggal Mulai</label>
            <input type="date" name="mulai" value="{{ request('mulai') }}" class="input" onchange="this.form.submit()">
        </div>
        <div class="isian">
            <label class="label">Tanggal Selesai</label>
            <input type="date" name="selesai" value="{{ request('selesai') }}" class="input" onchange="this.form.submit()">
        </div>
        <a href="{{ route('riwayat.index') }}" class="tombol tombol-utama"><x-icon name="refresh" /> Reset</a>
    </form>

    <div class="tabel-wadah">
        <table class="tabel tabel-riwayat">
            <thead><tr><th>No</th><th>Nama</th><th>Usia</th><th>Tanggal Kunjungan</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($riwayat as $i => $k)
                <tr>
                    <td>{{ $riwayat->firstItem() + $i }}</td>
                    <td>{{ $k->anak->nama }}</td>
                    <td>{{ \App\Models\Anak::formatUsia($k->usia_bulan) }}</td>
                    <td>{{ $k->tanggal_kunjungan->format('d/m/Y') }}</td>
                    <td>
                        <div class="aksi-kecil">
                            <a href="{{ route('riwayat.show', $k) }}" class="aksi-lihat" title="Lihat"><x-icon name="search" /></a>
                            <a href="{{ route('riwayat.edit', $k) }}" class="aksi-ubah" title="Ubah"><x-icon name="edit" /></a>
                            <form method="POST" action="{{ route('riwayat.destroy', $k) }}" class="inline" data-konfirmasi="Hapus data kunjungan {{ $k->anak->nama }} tanggal {{ $k->tanggal_kunjungan->format('d/m/Y') }}?">
                                @csrf @method('DELETE')
                                <button type="submit" class="aksi-hapus" title="Hapus"><x-icon name="trash" /></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="kosong">Belum ada riwayat pengukuran.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Navigasi halaman (10 data per halaman) --}}
    @if ($riwayat->hasPages())
        <div class="paginasi">
            @foreach ($riwayat->getUrlRange(1, $riwayat->lastPage()) as $hal => $url)
                <a href="{{ $url }}" class="{{ $hal === $riwayat->currentPage() ? 'aktif' : '' }}">{{ $hal }}</a>
            @endforeach
        </div>
    @endif
@endsection
