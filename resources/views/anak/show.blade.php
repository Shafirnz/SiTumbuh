@extends('layouts.app')
@section('judul', 'Detail Anak')

@section('konten')
    <x-remah :items="['Data Anak', 'Detail']" />
    <div class="judul-halaman"><h1>Detail anak</h1></div>

    <div class="kartu">
        <div class="profil-resume" style="margin-top:0">
            <div class="id">
                <div class="avatar besar">{{ $anak->inisial }}</div>
                <div><h2>{{ $anak->nama }}</h2><small>{{ $anak->usiaTeks() }} · NIK {{ $anak->nik }}</small></div>
            </div>
            <div><small>Jenis Kelamin</small><strong>{{ $anak->jenis_kelamin_label }}</strong></div>
            <div><small>Posyandu</small><strong>{{ $anak->posyandu?->nama }}</strong></div>
            <div><small>Nama Ibu / Bapak</small><strong>{{ $anak->nama_ibu }} / {{ $anak->nama_bapak }}</strong></div>
        </div>
        <p style="margin: -6px 0 18px"><b>Alamat:</b> {{ $anak->alamat }}</p>

        <h3 style="margin: 8px 0 12px">Riwayat kunjungan ({{ $anak->kunjungan->count() }})</h3>
        <div class="tabel-wadah">
            <table class="tabel tengah">
                <thead><tr><th>Tanggal</th><th>Usia</th><th>Berat</th><th>Tinggi</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($anak->kunjungan as $k)
                    <tr>
                        <td>{{ $k->tanggal_kunjungan->translatedFormat('d M Y') }}</td>
                        <td>{{ \App\Models\Anak::formatUsia($k->usia_bulan) }}</td>
                        <td>{{ number_format($k->berat_badan, 1, ',', '.') }} kg</td>
                        <td>{{ number_format($k->tinggi_badan, 1, ',', '.') }} cm</td>
                        <td><x-lencana-status :status="$k->status_pertumbuhan" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="kosong">Belum ada kunjungan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="baris-aksi">
            <a href="{{ route('anak.index') }}" class="tombol tombol-garis tombol-lebar">Kembali</a>
            <div style="display:flex; gap:8px">
                <a href="{{ route('anak.edit', $anak) }}" class="tombol tombol-garis-primer">Ubah</a>
                <a href="{{ route('kunjungan.baru', ['anak' => $anak->id]) }}" class="tombol tombol-utama">Kunjungan Baru</a>
            </div>
        </div>
    </div>
@endsection
