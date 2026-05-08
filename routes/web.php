<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\KehadiranController as AdminKehadiran;
use App\Http\Controllers\Admin\JadwalController as AdminJadwal;
use App\Http\Controllers\Admin\PengumumanController;

// ── AUTH ──────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/', fn() => redirect()->route('login'));

// ── ADMIN ─────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth','role:admin'])->group(function () {
    Route::get('/dashboard',    [AdminDashboard::class, 'index'])->name('dashboard');
    Route::resource('pengguna', PenggunaController::class);
    Route::post('pengguna/{user}/toggle-aktif', [PenggunaController::class, 'toggleAktif'])->name('pengguna.toggle-aktif');
    Route::resource('kelas',      KelasController::class);
    Route::resource('mapel',      MataPelajaranController::class);
    Route::get('kehadiran',       [AdminKehadiran::class, 'index'])->name('kehadiran.index');
    Route::get('kehadiran/{kelas}',[AdminKehadiran::class, 'show'])->name('kehadiran.show');
    Route::resource('jadwal',     AdminJadwal::class);
    Route::resource('pengumuman', PengumumanController::class);
});

// ── GURU ──────────────────────────────────────────────────────
Route::prefix('guru')->name('guru.')->middleware(['auth','role:guru'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Guru\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('materi', \App\Http\Controllers\Guru\MateriController::class);
    Route::resource('tugas',  \App\Http\Controllers\Guru\TugasController::class);
    Route::get('kehadiran',  [\App\Http\Controllers\Guru\KehadiranController::class, 'index'])->name('kehadiran.index');
    Route::post('kehadiran', [\App\Http\Controllers\Guru\KehadiranController::class, 'store'])->name('kehadiran.store');
    Route::get('nilai',      [\App\Http\Controllers\Guru\NilaiController::class,  'index'])->name('nilai.index');
    Route::post('nilai',     [\App\Http\Controllers\Guru\NilaiController::class,  'store'])->name('nilai.store');
    Route::get('jadwal',     [\App\Http\Controllers\Guru\JadwalController::class, 'index'])->name('jadwal.index');
    Route::patch('tugas/pengumpulan/{pengumpulan}/nilai', function (
        \App\Models\PengumpulanTugas $pengumpulan,
        \Illuminate\Http\Request $request
    ) {
        $request->validate(['nilai' => 'required|numeric|min:0|max:100']);
        $pengumpulan->update([
            'nilai'         => $request->nilai,
            'feedback_guru' => $request->feedback_guru,
            'dinilai_oleh'  => auth()->id(),
            'dinilai_at'    => now(),
            'status'        => 'sudah_nilai',
        ]);
        \App\Models\ActivityLog::catat('nilai_tugas', "Nilai tugas: {$request->nilai}");
        return back()->with('success', 'Nilai berhasil disimpan.');
    })->name('guru.pengumpulan.nilai');
});

// ── SISWA ─────────────────────────────────────────────────────
Route::prefix('siswa')->name('siswa.')->middleware(['auth','role:siswa'])->group(function () {
    Route::get('/dashboard',            [\App\Http\Controllers\Siswa\DashboardController::class, 'index'])->name('dashboard');
    Route::get('materi',                [\App\Http\Controllers\Siswa\MateriController::class,    'index'])->name('materi.index');
    Route::get('materi/{materi}',       [\App\Http\Controllers\Siswa\MateriController::class,    'show'])->name('materi.show');
    Route::get('tugas',                 [\App\Http\Controllers\Siswa\TugasController::class,     'index'])->name('tugas.index');
    Route::post('tugas/{tugas}/kumpul', [\App\Http\Controllers\Siswa\TugasController::class,     'kumpul'])->name('tugas.kumpul');
    Route::get('nilai',                 [\App\Http\Controllers\Siswa\NilaiController::class,     'index'])->name('nilai.index');
    Route::get('jadwal',                [\App\Http\Controllers\Siswa\JadwalController::class,    'index'])->name('jadwal.index');
    Route::get('kehadiran',             [\App\Http\Controllers\Siswa\KehadiranController::class, 'index'])->name('kehadiran.index');
});

// ── EXPORT (Admin & Guru) ──────────────────────────────────────
Route::middleware(['auth'])->prefix('export')->name('export.')->group(function () {
    // Nilai kelas → CSV (guru & admin)
    Route::get('nilai', [\App\Http\Controllers\Export\ExportController::class, 'nilaiExcel'])
        ->name('nilai');

    // Kehadiran harian / bulanan → CSV (admin)
    Route::get('kehadiran/{kelas}', [\App\Http\Controllers\Export\ExportController::class, 'kehadiranExcel'])
        ->name('kehadiran');

    // Rekap kehadiran bulanan per siswa → CSV (admin)
    Route::get('kehadiran-rekap/{kelas}', [\App\Http\Controllers\Export\ExportController::class, 'kehadiranRekapBulanan'])
        ->name('kehadiran.rekap');

    // Rapor sementara semua mapel → CSV (admin)
    Route::get('rapor/{kelas}', [\App\Http\Controllers\Export\ExportController::class, 'raporSementara'])
        ->name('rapor');
});

// ── EXPORT CENTER (Admin) ─────────────────────────────────────
Route::get('admin/export', function () {
    return view('admin.export.index');
})->middleware(['auth','role:admin'])->name('admin.export.index');

// ── PROFIL (semua role) ───────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profil',            [App\Http\Controllers\ProfilController::class, 'show'])->name('profil.show');
    Route::put('/profil',            [App\Http\Controllers\ProfilController::class, 'update'])->name('profil.update');
    Route::patch('/profil/password', [App\Http\Controllers\ProfilController::class, 'gantiPassword'])->name('profil.password');
});

// ── ADMIN NILAI REKAP ─────────────────────────────────────────
Route::get('admin/nilai', function () {
    $ta = App\Models\TahunAjaran::aktif();
    return view('admin.nilai.index', compact('ta'));
})->middleware(['auth','role:admin'])->name('admin.nilai.index');
