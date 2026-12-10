{{-- Penunjuk langkah 1-2-3.
     $aktif = nomor langkah yang sedang dibuka, $nama = 3 label langkah (bisa diganti per halaman) --}}
@php $nama = $nama ?? ['Data kunjungan', 'Pengukuran', 'Hasil pemantauan']; @endphp
<div class="langkah">
    @foreach ($nama as $i => $teks)
        @php $no = $i + 1; @endphp
        <div class="{{ $no === $aktif ? 'aktif' : '' }}"><b>{{ $no }}</b> {{ $teks }}</div>
    @endforeach
</div>
