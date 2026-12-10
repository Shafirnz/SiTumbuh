<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'SiTumbuh') — SiTumbuh</title>
    <link rel="stylesheet" href="{{ asset('css/situmbuh.css') }}">
    @stack('head')
</head>
<body>
<div class="aplikasi">
    {{-- ============ MENU SAMPING ============ --}}
    <aside class="sidebar" id="sidebar">
        <x-logo />

        <nav class="menu">
            <a href="{{ route('anak.index') }}" class="{{ request()->routeIs('anak.*') ? 'aktif' : '' }}">
                <x-icon name="users" /> Data Anak
            </a>
            <a href="{{ route('kunjungan.baru') }}" class="{{ request()->routeIs('kunjungan.*') ? 'aktif' : '' }}">
                <x-icon name="user-plus" /> Kunjungan Baru
            </a>
            <a href="{{ route('riwayat.index') }}" class="{{ request()->routeIs('riwayat.*') ? 'aktif' : '' }}">
                <x-icon name="history" /> Riwayat
            </a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="menu keluar">
            @csrf
            <button type="submit"><x-icon name="logout" /> Keluar</button>
        </form>
    </aside>

    {{-- ============ BAGIAN KANAN ============ --}}
    <div class="utama">
        <header class="topbar">
            <button class="tombol-menu" type="button" onclick="document.getElementById('sidebar').classList.toggle('terbuka')" aria-label="Buka menu">
                <x-icon name="dashboard" />
            </button>
            {{-- Teks ini bisa diganti per halaman dengan @section('tagline', '...') --}}
            <span class="tagline">@yield('tagline', 'Sistem pemantauan tumbuh dan kembang anak')</span>
            <div class="pengguna">
                <div class="avatar">{{ auth()->user()->inisial }}</div>
                <div>
                    <strong>{{ auth()->user()->jabatan }}</strong>
                    <small>{{ auth()->user()->instansi }}</small>
                </div>
            </div>
        </header>

        <main class="konten">
            @yield('konten')
        </main>

        <footer class="footer">@ {{ date('Y') }} by Apexera</footer>
    </div>
</div>

<script>
    // Tombol hapus: minta konfirmasi dulu sebelum data benar-benar dihapus
    document.addEventListener('submit', function (e) {
        const pesan = e.target.dataset.konfirmasi;
        if (pesan && !confirm(pesan)) e.preventDefault();
    });
</script>
@stack('scripts')
</body>
</html>
