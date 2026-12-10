{{-- Menampilkan pesan sukses / gagal setelah menyimpan data --}}
@if (session('sukses'))
    <div class="notif notif-sukses"><x-icon name="check" /> <div>{{ session('sukses') }}</div></div>
@endif
@if (session('gagal_import'))
    <div class="notif notif-gagal"><x-icon name="alert" />
        <div>Beberapa baris tidak bisa diimpor:<ul>@foreach (session('gagal_import') as $g)<li>{{ $g }}</li>@endforeach</ul></div>
    </div>
@endif
@if ($errors->any())
    <div class="notif notif-gagal"><x-icon name="alert" /> <div>Periksa kembali isian Anda. {{ $errors->first() }}</div></div>
@endif
