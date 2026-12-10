<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel "pengukuran_alat": setiap angka yang dikirim alat IoT disimpan di sini.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengukuran_alat', function (Blueprint $table) {
            $table->id();
            $table->string('kode_alat')->default('alat-1'); // nama alat (kalau punya lebih dari satu)
            $table->decimal('berat_badan', 5, 2);           // kg
            $table->decimal('tinggi_badan', 5, 1);          // cm
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengukuran_alat');
    }
};
