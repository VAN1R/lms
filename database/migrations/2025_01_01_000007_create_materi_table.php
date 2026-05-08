<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mapel_id')->constrained('mata_pelajaran')->cascadeOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->integer('urutan')->default(1);
            $table->enum('status', ['draft', 'aktif', 'selesai'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // File-file yang ada di dalam satu materi (PDF, video, dll)
        Schema::create('materi_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('materi_id')->constrained('materi')->cascadeOnDelete();
            $table->string('nama');
            $table->string('path');                 // path di storage
            $table->enum('tipe', ['pdf', 'video', 'docx', 'link', 'lainnya']);
            $table->integer('ukuran_kb')->nullable();
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });

        // Target kelas untuk materi (materi bisa ke banyak kelas)
        Schema::create('materi_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('materi_id')->constrained('materi')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->unique(['materi_id', 'kelas_id']);
        });

        // Tracking siswa yang sudah membaca/melihat materi
        Schema::create('materi_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('materi_id')->constrained('materi')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('dibaca_at')->nullable();
            $table->integer('durasi_detik')->default(0); // lama buka materi
            $table->unique(['materi_id', 'siswa_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi_progress');
        Schema::dropIfExists('materi_kelas');
        Schema::dropIfExists('materi_files');
        Schema::dropIfExists('materi');
    }
};
