<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nilai per komponen (tugas harian, UTS, UAS, dll)
        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mapel_id')->constrained('mata_pelajaran')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->foreignId('guru_id')->constrained('users', 'id')->cascadeOnDelete();
            $table->enum('komponen', ['harian', 'uts', 'uas', 'praktik', 'sikap']);
            $table->string('keterangan')->nullable(); // label bebas: "UH 1", "Quiz", dll
            $table->decimal('nilai', 5, 2);
            $table->integer('bobot')->default(1);   // bobot komponen untuk rata-rata
            $table->timestamps();
        });

        // Rekap nilai akhir per mapel per siswa per semester (disimpan saat rapor digenerate)
        Schema::create('nilai_akhir', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mapel_id')->constrained('mata_pelajaran')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->decimal('nilai_harian', 5, 2)->nullable();
            $table->decimal('nilai_uts', 5, 2)->nullable();
            $table->decimal('nilai_uas', 5, 2)->nullable();
            $table->decimal('nilai_akhir', 5, 2)->nullable();
            $table->string('predikat')->nullable();   // A, B, C, D
            $table->text('catatan_guru')->nullable();
            $table->timestamps();

            $table->unique(['siswa_id', 'mapel_id', 'tahun_ajaran_id'], 'unique_nilai_akhir');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_akhir');
        Schema::dropIfExists('nilai');
    }
};
