@extends('layouts.app')
@section('judul', 'Kunjungan Baru')

@section('konten')
    <x-remah :items="['Kunjungan Baru', 'Data Kunjungan']" />
    <div class="judul-halaman">
        <h1>Input kunjungan baru</h1>
    </div>
    @include('kunjungan._langkah', ['aktif' => 1, 'nama' => ['Data kunjungan', 'Pengukuran', 'Hasil pemantauan']])

    @php $pilihan = old('anak_id', $draf['anak_id'] ?? $anakTerpilih); @endphp

    <div class="dua-kolom">
        <form method="POST" action="{{ route('kunjungan.baru') }}" class="kartu kartu-form">
            @csrf
            <div class="kartu-judul">
                <div>
                    <h2>Data kunjungan</h2>
                    <p>Lengkapi data kunjungan sebelum memulai pengukuran pertumbuhan</p>
                </div>
                <span class="catatan-wajib"><span class="wajib">*</span> Wajib diisi</span>
            </div>

            @if ($daftarAnak->isEmpty())
                <div class="notif notif-gagal"><x-icon name="alert" />
                    <div>Belum ada data anak. <a href="{{ route('anak.create') }}">Tambahkan data anak</a> terlebih dahulu.
                    </div>
                </div>
            @endif

            <div class="isian">
                <label class="label" for="anak_id">Nama anak <span class="wajib">*</span></label>
                <select id="anak_id" name="anak_id" class="input @error('anak_id') salah @enderror">
                    <option value="">Pilih nama anak</option>
                    @foreach ($daftarAnak as $a)
                        <option value="{{ $a->id }}" @selected($pilihan == $a->id)>{{ $a->nama }}</option>
                    @endforeach
                </select>
                @error('anak_id')
                <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="isian">
                {{-- Terisi otomatis dari data anak yang dipilih --}}
                <label class="label" for="tanggal_kunjungan">Tanggal kunjungan <span class="wajib">*</span></label>
                <input id="tanggal_kunjungan" name="tanggal_kunjungan" type="date" max="{{ date('Y-m-d') }}"
                    value="{{ old('tanggal_kunjungan', $draf['tanggal_kunjungan'] ?? date('Y-m-d')) }}"
                    class="input @error('tanggal_kunjungan') salah @enderror">
                @error('tanggal_kunjungan')
                <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="isian">
                <label class="label" for="ada_masalah">Apakah anak memiliki masalah pertumbuhan? <span
                        class="wajib">*</span></label>
                @php $masalah = old('ada_masalah', $draf['ada_masalah'] ?? ''); @endphp
                <select id="ada_masalah" name="ada_masalah" class="input @error('ada_masalah') salah @enderror">
                    <option value="">Pilih opsi</option>
                    <option value="ya" @selected($masalah === 'ya')>Ya</option>
                    <option value="tidak" @selected($masalah === 'tidak')>Tidak</option>
                </select>
                @error('ada_masalah')
                <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="isian">
                <label class="label" for="keluhan">Keluhan <span class="wajib">*</span></label>
                <textarea id="keluhan" name="keluhan" class="input @error('keluhan') salah @enderror"
                    placeholder="Tuliskan keluhan pada anak">{{ old('keluhan', $draf['keluhan'] ?? '') }}</textarea>
                @error('keluhan')
                <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="baris-aksi">
                <a href="{{ route('anak.index') }}" class="tombol tombol-garis tombol-lebar">Kembali</a>
                <button type="submit" class="tombol tombol-utama tombol-lebar">Simpan</button>
            </div>
        </form>

        {{-- Panel ringkasan, diisi otomatis saat nama anak dipilih --}}
        <div class="kartu ringkasan">
            <h2>Ringkasan data</h2>
            <dl>
                <dt>Nama anak</dt>
                <dd id="r-nama">—</dd>
                <dt>NIK</dt>
                <dd id="r-nik">—</dd>
                <dt>Tanggal Lahir</dt>
                <dd id="r-tanggal_lahir">—</dd>
                <dt>Usia</dt>
                <dd id="r-usia">—</dd>
                <dt>Jenis Kelamin</dt>
                <dd id="r-jenis_kelamin">—</dd>
                <dt>Nama Ibu</dt>
                <dd id="r-nama_ibu">—</dd>
                <dt>Nama Bapak</dt>
                <dd id="r-nama_bapak">—</dd>
                <dt>Alamat</dt>
                <dd id="r-alamat">—</dd>
                <dt>Posyandu</dt>
                <dd id="r-posyandu">—</dd>
            </dl>
            <small>Ringkasan mengikuti data yang Anda isi</small>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const dataAnak = {{ Js::from($ringkasan) }};
        const pilih = document.getElementById('anak_id');
        function isiRingkasan() {
            const a = dataAnak[pilih.value] || {};
            ['nama', 'nik', 'tanggal_lahir', 'usia', 'jenis_kelamin', 'nama_ibu', 'nama_bapak', 'alamat', 'posyandu'].forEach(function (k) {
                document.getElementById('r-' + k).textContent = a[k] || '—';
            });
        }
        pilih.addEventListener('change', isiRingkasan);
        isiRingkasan();
    </script>
@endpush