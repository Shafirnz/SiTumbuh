<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel "kunjungan": setiap kali anak datang dan diukur.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anak_id')->constrained('anak')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // petugas yang mencatat
            $table->dateTime('tanggal_kunjungan');

            // Langkah 1: data kunjungan
            $table->boolean('ada_masalah')->default(false);
            $table->text('keluhan')->nullable();

            // Langkah 2: hasil pengukuran
            $table->decimal('berat_badan', 5, 2);  // kg
            $table->decimal('tinggi_badan', 5, 1); // cm
            $table->unsignedSmallInteger('usia_bulan');

            // Langkah 3: hasil perhitungan z-score (standar WHO)
            $table->decimal('z_bbu', 5, 2)->nullable();  // Berat Badan menurut Umur
            $table->decimal('z_tbu', 5, 2)->nullable();  // Tinggi Badan menurut Umur
            $table->decimal('z_bbtb', 5, 2)->nullable(); // Berat Badan menurut Tinggi Badan
            $table->string('kategori_bbu')->nullable();
            $table->string('kategori_tbu')->nullable();
            $table->string('kategori_bbtb')->nullable();
            $table->string('status_pertumbuhan');        // Normal / Risiko Stunting / Stunting / Stunting Berat
            $table->text('rekomendasi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
