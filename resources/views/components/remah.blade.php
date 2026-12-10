{{-- Breadcrumb. Pemakaian: <x-remah :items="['Menu Utama', 'Dashboard']" /> --}}
@props(['items'])
<div class="remah">
    @foreach ($items as $i => $item)
        <span>{{ $item }}</span>@if (! $loop->last) / @endif
    @endforeach
</div>
