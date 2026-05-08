<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Kelas, MataPelajaran, Kehadiran, Tugas, Pengumuman, ActivityLog, TahunAjaran};
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $ta = TahunAjaran::aktif();

        // ── Stat cards ────────────────────────────────────────────────────────
        $stats = [
            'total_siswa'    => User::where('role', 'siswa')->where('is_active', true)->count(),
            'total_guru'     => User::where('role', 'guru')->where('is_active', true)->count(),
            'total_mapel'    => MataPelajaran::where('is_aktif', true)->count(),
            'total_kelas'    => Kelas::where('tahun_ajaran_id', $ta->id)->where('is_aktif', true)->count(),
            'tugas_aktif'    => Tugas::where('tahun_ajaran_id', $ta->id)->where('status', 'aktif')->count(),
        ];

        // ── Kehadiran hari ini ─────────────────────────────────────────────────
        $today          = Carbon::today();
        $stats['hadir_hari_ini'] = Kehadiran::where('tanggal', $today)->where('status', 'hadir')->count();
        $stats['alpha_hari_ini'] = Kehadiran::where('tanggal', $today)->where('status', 'alpha')->count();

        // ── Kehadiran per kelas hari ini ──────────────────────────────────────
        $kehadiranPerKelas = Kelas::with('siswa')
            ->where('tahun_ajaran_id', $ta->id)
            ->where('is_aktif', true)
            ->get()
            ->map(function ($kelas) use ($today) {
                $totalSiswa = $kelas->siswa()->count();
                $hadir = Kehadiran::where('kelas_id', $kelas->id)
                    ->where('tanggal', $today)
                    ->where('status', 'hadir')
                    ->count();
                $pct = $totalSiswa > 0 ? round(($hadir / $totalSiswa) * 100) : 0;
                return [
                    'nama'   => $kelas->nama,
                    'hadir'  => $hadir,
                    'total'  => $totalSiswa,
                    'persen' => $pct,
                ];
            });

        // ── Aktivitas terkini ─────────────────────────────────────────────────
        $aktivitas = ActivityLog::with('user')
            ->latest()
            ->limit(10)
            ->get();

        // ── Pengumuman terbaru ────────────────────────────────────────────────
        $pengumuman = Pengumuman::with('pembuat')
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->limit(5)
            ->get();

        // ── Online sekarang (aktif dalam 15 menit terakhir) ──────────────────
        $onlineSekarang = User::where('last_login_at', '>=', now()->subMinutes(15))
            ->where('is_active', true)
            ->with(['profilSiswa.kelas'])
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'kehadiranPerKelas', 'aktivitas', 'pengumuman', 'onlineSekarang', 'ta'
        ));
    }
}
