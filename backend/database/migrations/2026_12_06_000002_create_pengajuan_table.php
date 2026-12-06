<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('dosen_id')->constrained('dosen')->restrictOnDelete();
            $table->string('judul', 200);
            $table->text('abstrak');
            $table->text('latar_belakang');
            $table->text('rumusan_masalah');
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'dibatalkan'])->default('menunggu');
            $table->string('alasan_penolakan', 500)->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->restrictOnDelete();
            $table->dateTime('diproses_pada')->nullable();
            // Null saat ditolak/dibatalkan agar banyak riwayat non-aktif tetap diizinkan di indeks unik.
            $table->unsignedBigInteger('kunci_aktif')->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan');
    }
};
