<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dosen', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('nama');
            $table->string('bidang');
            $table->unsignedTinyInteger('kuota_maks')->default(5);
            $table->unsignedTinyInteger('kuota_terisi')->default(0);
            $table->timestamps();
        });

        DB::statement('ALTER TABLE dosen ADD CONSTRAINT chk_dosen_kuota_maks CHECK (kuota_maks BETWEEN 1 AND 20)');
        DB::statement('ALTER TABLE dosen ADD CONSTRAINT chk_dosen_kuota_terisi CHECK (kuota_terisi >= 0 AND kuota_terisi <= kuota_maks)');
    }

    public function down(): void
    {
        Schema::dropIfExists('dosen');
    }
};
