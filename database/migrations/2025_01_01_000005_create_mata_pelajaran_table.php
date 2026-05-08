<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Master mata pelajaran
        Schema::create('mata_pelajaran', function (Blueprint $table) {
            $table->id();
            $table->string('nama');                 // e.g. "Matematika"
            $table->string('kode')->unique();       // e.g. "MTK"
            $table->string('warna')->default('#3B82F6'); // warna untuk UI
            $table->integer('kkm')->default(75);    // Kriteria Ketuntasan Minimal
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        // Relasi guru ↔ mapel ↔ kelas (siapa mengajar apa di kelas mana)
        Schema::create('guru_mapel_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mapel_id')->constrained('mata_pelajaran')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['guru_id', 'mapel_id', 'kelas_id', 'tahun_ajaran_id'], 'unique_guru_mapel_kelas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guru_mapel_kelas');
        Schema::dropIfExists('mata_pelajaran');
    }
};
