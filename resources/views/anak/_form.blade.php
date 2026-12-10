{{-- Formulir data anak — dipakai oleh halaman Tambah (create) dan Ubah (edit) --}}
<div class="kartu kartu-form">
    <div class="kartu-judul">
        <div><h2>Data anak</h2><p>Isi data sesuai buku KIA atau identitas anak.</p></div>
        <span class="catatan-wajib"><span class="wajib">*</span> Wajib diisi</span>
    </div>

    <div class="isian">
        <label class="label" for="nama">Nama lengkap anak <span class="wajib">*</span></label>
        <input id="nama" name="nama" value="{{ old('nama', $anak->nama) }}" class="input @error('nama') salah @enderror" placeholder="Masukkan nama lengkap anak">
        @error('nama') <div class="pesan-salah">{{ $message }}</div> @enderror
    </div>

    <div class="isian">
        <label class="label" for="nik">NIK <span class="wajib">*</span></label>
        <input id="nik" name="nik" value="{{ old('nik', $anak->nik) }}" class="input @error('nik') salah @enderror" placeholder="Masukkan NIK" inputmode="numeric" maxlength="16">
        @error('nik') <div class="pesan-salah">{{ $message }}</div> @enderror
    </div>

    <div class="grid-2">
        <div class="isian">
            <label class="label" for="tanggal_lahir">Tanggal lahir <span class="wajib">*</span></label>
            <input id="tanggal_lahir" type="date" name="tanggal_lahir" max="{{ date('Y-m-d') }}" value="{{ old('tanggal_lahir', $anak->tanggal_lahir?->format('Y-m-d')) }}" class="input @error('tanggal_lahir') salah @enderror">
            @error('tanggal_lahir') <div class="pesan-salah">{{ $message }}</div> @enderror
        </div>
        <div class="isian">
            <label class="label" for="jenis_kelamin">Jenis Kelamin <span class="wajib">*</span></label>
            @php $jk = old('jenis_kelamin', $anak->jenis_kelamin); @endphp
            <select id="jenis_kelamin" name="jenis_kelamin" class="input @error('jenis_kelamin') salah @enderror">
                <option value="">Pilih jenis kelamin</option>
                <option value="L" @selected($jk === 'L')>Laki-laki</option>
                <option value="P" @selected($jk === 'P')>Perempuan</option>
            </select>
            @error('jenis_kelamin') <div class="pesan-salah">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="grid-2">
        <div class="isian">
            <label class="label" for="nama_ibu">Nama Ibu <span class="wajib">*</span></label>
            <input id="nama_ibu" name="nama_ibu" value="{{ old('nama_ibu', $anak->nama_ibu) }}" class="input @error('nama_ibu') salah @enderror" placeholder="Masukkan nama ibu">
            @error('nama_ibu') <div class="pesan-salah">{{ $message }}</div> @enderror
        </div>
        <div class="isian">
            <label class="label" for="nama_bapak">Nama Bapak <span class="wajib">*</span></label>
            <input id="nama_bapak" name="nama_bapak" value="{{ old('nama_bapak', $anak->nama_bapak) }}" class="input @error('nama_bapak') salah @enderror" placeholder="Masukkan nama bapak">
            @error('nama_bapak') <div class="pesan-salah">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="isian">
        <label class="label" for="alamat">Alamat <span class="wajib">*</span></label>
        <input id="alamat" name="alamat" value="{{ old('alamat', $anak->alamat) }}" class="input @error('alamat') salah @enderror" placeholder="Masukkan alamat">
        @error('alamat') <div class="pesan-salah">{{ $message }}</div> @enderror
    </div>

    <div class="isian">
        <label class="label" for="posyandu_id">Nama posyandu <span class="wajib">*</span></label>
        <select id="posyandu_id" name="posyandu_id" class="input @error('posyandu_id') salah @enderror">
            <option value="">Pilih nama posyandu</option>
            @foreach ($daftarPosyandu as $p)
                <option value="{{ $p->id }}" @selected(old('posyandu_id', $anak->posyandu_id) == $p->id)>Posyandu {{ $p->nama }}</option>
            @endforeach
        </select>
        @error('posyandu_id') <div class="pesan-salah">{{ $message }}</div> @enderror
    </div>

    <div class="baris-aksi">
        <a href="{{ route('anak.index') }}" class="tombol tombol-garis tombol-lebar">Kembali</a>
        <button type="submit" class="tombol tombol-utama tombol-lebar">Simpan</button>
    </div>
</div>
