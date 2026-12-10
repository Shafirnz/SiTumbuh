<?php

// Pesan kesalahan validasi dalam Bahasa Indonesia.
// ":attribute" akan diganti dengan nama kolom, contoh: "nama lengkap anak".
return [
    'required' => ':Attribute wajib diisi.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'unique' => ':Attribute sudah terdaftar.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'string' => ':Attribute harus berupa teks.',
    'numeric' => ':Attribute harus berupa angka.',
    'date' => ':Attribute bukan tanggal yang valid.',
    'digits' => ':Attribute harus :digits digit angka.',
    'in' => ':Attribute yang dipilih tidak valid.',
    'exists' => ':Attribute yang dipilih tidak ditemukan.',
    'file' => ':Attribute harus berupa file.',
    'mimes' => ':Attribute harus berupa file bertipe: :values.',
    'before_or_equal' => ':Attribute tidak boleh melebihi hari ini.',
    'after' => ':Attribute harus setelah :date.',
    'between' => [
        'numeric' => ':Attribute harus di antara :min dan :max.',
    ],
    'max' => [
        'string' => ':Attribute maksimal :max karakter.',
        'file' => ':Attribute maksimal :max kilobyte.',
        'numeric' => ':Attribute maksimal :max.',
    ],
    'min' => [
        'string' => ':Attribute minimal :min karakter.',
    ],
    'password' => [
        'min' => ':Attribute minimal :min karakter.',
    ],
    'attributes' => [
        'email' => 'email',
        'password' => 'kata sandi',
    ],
];
