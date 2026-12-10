{{-- Lencana warna untuk status/kategori. Hijau = normal, kuning = waspada, merah = bahaya --}}
@props(['status'])
@php
    $s = strtolower((string) $status);
    $kelas = match (true) {
        $s === '' => 'lencana-waspada',
        str_contains($s, 'risiko') || str_contains($s, 'berisiko') || str_contains($s, 'tidak terukur') => 'lencana-waspada',
        str_contains($s, 'normal') || $s === 'tinggi' => 'lencana-normal',
        default => 'lencana-bahaya',
    };
@endphp
<span class="lencana {{ $kelas }}">{{ $status ?: '-' }}</span>
