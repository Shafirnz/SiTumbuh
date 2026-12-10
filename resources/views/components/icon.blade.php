{{-- Pemakaian: <x-icon name="users" />  (daftar nama ikon ada di config/ikon.php) --}}
@props(['name'])
<svg {{ $attributes->merge(['class' => 'ikon']) }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! config('ikon.'.$name) !!}</svg>
