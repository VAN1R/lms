<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mapel_id')->constrained('mata_pelajaran')->cascadeOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->enum('tipe', ['tugas', 'ulangan', 'ujian'])->default('tugas');
            $table->datetime('deadline');
            $table->integer('nilai_maks')->default(100);
            $table->enum('status', ['draft', 'aktif', 'selesai'])->default('draft');
            $table->timestamps();
            $table->softDeletes();
        });

        // Target kelas untuk tugas
        Schema::create('tugas_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')->constrained('tugas')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->unique(['tugas_id', 'kelas_id']);
        });

        // Pengumpulan tugas oleh siswa
        Schema::create('pengumpulan_tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')->constrained('tugas')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $table->string('file_path')->nullable();
            $table->text('catatan_siswa')->nullable();
            $table->timestamp('dikumpulkan_at')->nullable();
            $table->boolean('terlambat')->default(false);
            // Nilai dari guru
            $table->integer('nilai')->nullable();
            $table->text('feedback_guru')->nullable();
            $table->foreignId('dinilai_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('dinilai_at')->nullable();
            $table->enum('status', ['belum', 'sudah_kumpul', 'sudah_nilai'])->default('belum');
            $table->unique(['tugas_id', 'siswa_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumpulan_tugas');
        Schema::dropIfExists('tugas_kelas');
        Schema::dropIfExists('tugas');
    }
};
