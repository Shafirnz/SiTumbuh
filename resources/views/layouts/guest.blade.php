<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Masuk') — SiTumbuh</title>
    <link rel="stylesheet" href="{{ asset('css/situmbuh.css') }}">
</head>
<body>
<div class="halaman-tamu">
    <div class="kartu-login">
        {{-- Panel kiri: foto & judul --}}
        <div class="panel-foto">
            <div class="teks">
                <h1>Sistem Pemantauan<br>Tumbuh dan Kembang Anak</h1>
                <p>LAYANAN KESEHATAN IBU &amp; ANAK</p>
            </div>
            <img src="{{ asset('images/login-ibu-anak.jpg') }}" alt="Ibu menggendong anak">
        </div>

        {{-- Panel kanan: formulir --}}
        <div class="form-login">
            <x-logo />
            @yield('konten')
            <div class="hak-cipta">@ {{ date('Y') }} by Apexera</div>
        </div>
    </div>
</div>
<script>
    // Tombol mata: tampilkan / sembunyikan kata sandi
    document.querySelectorAll('.lihat-sandi').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = btn.parentElement.querySelector('input');
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });
</script>
</body>
</html>
