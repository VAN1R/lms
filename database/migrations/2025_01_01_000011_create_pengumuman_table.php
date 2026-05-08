<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dibuat_oleh')->constrained('users')->cascadeOnDelete();
            $table->string('judul');
            $table->text('isi');
            $table->enum('prioritas', ['normal', 'penting', 'urgent'])->default('normal');
            // Target: null = semua, atau spesifik role/kelas
            $table->enum('target_role', ['semua', 'guru', 'siswa'])->default('semua');
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Pengumuman ke kelas tertentu (optional, null = semua kelas)
        Schema::create('pengumuman_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengumuman_id')->constrained('pengumuman')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->unique(['pengumuman_id', 'kelas_id']);
        });

        // Tracking siapa yang sudah baca pengumuman
        Schema::create('pengumuman_dibaca', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengumuman_id')->constrained('pengumuman')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('dibaca_at');
            $table->unique(['pengumuman_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman_dibaca');
        Schema::dropIfExists('pengumuman_kelas');
        Schema::dropIfExists('pengumuman');
    }
};
