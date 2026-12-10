{{-- Logo SiTumbuh. Pemakaian: <x-logo /> --}}
<a href="{{ route('anak.index') }}" {{ $attributes->merge(['class' => 'logo']) }}>
    <svg viewBox="0 0 40 44" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <circle cx="19" cy="6" r="5" fill="#0b8185"/>
        <path d="M19 14c-6 0-13-4-16-9 0 9 6 15 12 16l-2 19c0 2 3 2 4 0l2-8 2 8c1 2 4 2 4 0l-2-19s-4-7-4-7z" fill="#0b8185"/>
        <path d="M21 20c6-1 13-6 15-14-6 1-12 5-15 14z" fill="#7cc49a"/>
    </svg>
    <span>Si<b>Tumbuh</b></span>
</a>
