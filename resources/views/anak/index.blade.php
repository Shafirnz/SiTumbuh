@extends('layouts.app')
@section('judul', 'Data Anak')

@section('konten')
    <x-remah :items="['Data Anak']" />
    <x-notifikasi />

    {{-- ===== Filter ===== --}}
    <form method="GET" class="kartu filter">
        <div class="isian" style="flex-grow: 1.2">
            <label class="label">Nama</label>
            <input type="search" name="nama" value="{{ request('nama') }}" class="input" placeholder="Masukkan nama anak" onchange="this.form.submit()">
        </div>
        <div class="isian">
            <label class="label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="input" onchange="this.form.submit()">
                <option value="">Semua Jenis Kelamin</option>
                <option value="L" @selected(request('jenis_kelamin') === 'L')>Laki-laki</option>
                <option value="P" @selected(request('jenis_kelamin') === 'P')>Perempuan</option>
            </select>
        </div>
        <div class="isian">
            <label class="label">Lokasi</label>
            <select name="posyandu_id" class="input" onchange="this.form.submit()">
                <option value="">Semua Lokasi</option>
                @foreach ($daftarPosyandu as $p)
                    <option value="{{ $p->id }}" @selected(request('posyandu_id') == $p->id)>Posyandu {{ $p->nama }}</option>
                @endforeach
            </select>
        </div>
        <a href="{{ route('anak.index') }}" class="tombol tombol-utama"><x-icon name="refresh" /> Reset</a>
    </form>

    {{-- ===== Judul daftar + tombol Tambah / Import ===== --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin: 18px 4px 14px; gap: 10px; flex-wrap: wrap">
        <span style="font-size: 17px">Menampilkan {{ $anak->count() }} data anak</span>
        <div style="display:flex; gap: 8px">
            <a href="{{ route('anak.create') }}" class="tombol tombol-garis-primer"><x-icon name="user-plus" /> Tambah</a>
            <button type="button" class="tombol tombol-utama" onclick="document.getElementById('dialog-import').showModal()"><x-icon name="upload" /> Import</button>
        </div>
    </div>

    {{-- ===== Kartu-kartu anak ===== --}}
    <div class="grid-3">
        @forelse ($anak as $a)
            <div class="kartu kartu-anak">
                <div class="kepala">
                    <div class="avatar besar">{{ $a->inisial }}</div>
                    <div>
                        <h3>{{ $a->nama }}</h3>
                        <div>NIK {{ $a->nik }}</div>
                    </div>
                    <span class="lencana lencana-lokasi"><x-icon name="pin" /> {{ $a->posyandu?->label }}</span>
                </div>
                <div class="info-hijau">
                    <div><strong>Tanggal Lahir</strong>{{ $a->tanggal_lahir->translatedFormat('d M Y') }}</div>
                    <div class="kanan"><strong>Jenis Kelamin</strong>
                        <span class="kelamin {{ $a->jenis_kelamin }}"><x-icon :name="$a->jenis_kelamin === 'L' ? 'mars' : 'venus'" /> {{ $a->jenis_kelamin_label }}</span>
                    </div>
                </div>
                <div class="aksi-kecil">
                    <a href="{{ route('anak.show', $a) }}" class="aksi-lihat" title="Lihat detail"><x-icon name="search" /></a>
                    <a href="{{ route('anak.edit', $a) }}" class="aksi-ubah" title="Ubah"><x-icon name="edit" /></a>
                    <form method="POST" action="{{ route('anak.destroy', $a) }}" class="inline" data-konfirmasi="Hapus data {{ $a->nama }} beserta seluruh riwayat kunjungannya?">
                        @csrf @method('DELETE')
                        <button type="submit" class="aksi-hapus" title="Hapus"><x-icon name="trash" /></button>
                    </form>
                </div>
            </div>
        @empty
            <div class="kartu kosong" style="grid-column: 1 / -1">Belum ada data anak. Klik <b>Tambah</b> untuk menambahkan.</div>
        @endforelse
    </div>

    {{-- ===== Jendela Import (dialog HTML bawaan) ===== --}}
    <dialog id="dialog-import" style="border:0; border-radius:16px; padding:0; width:min(520px, 92vw)">
        <form method="POST" action="{{ route('anak.import') }}" enctype="multipart/form-data" class="kartu" style="box-shadow:none; border:0">
            @csrf
            <div class="kartu-judul"><div><h2>Import Data Anak</h2><p>Unggah file <b>.csv</b> (dari Excel: File &rsaquo; Save As &rsaquo; CSV).</p></div></div>
            <div class="isian">
                <input type="file" name="file" accept=".csv,text/csv" class="input" style="padding-top:11px" required>
            </div>
            <p style="font-size:14px">Kolom wajib: <code>nik, nama, tanggal_lahir, jenis_kelamin, nama_ibu, nama_bapak, alamat, posyandu</code>.
                <a href="{{ route('anak.template') }}">Unduh contoh file</a>.</p>
            <div class="baris-aksi">
                <button type="button" class="tombol tombol-garis" onclick="this.closest('dialog').close()">Batal</button>
                <button type="submit" class="tombol tombol-utama">Import</button>
            </div>
        </form>
    </dialog>
@endsection
