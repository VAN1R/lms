<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\{Jadwal, Tugas, PengumpulanTugas, Kehadiran, Nilai, Pengumuman, TahunAjaran, GuruMapelKelas};
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $guru = auth()->user();
        $ta   = TahunAjaran::aktif();

        // Hari ini dalam bahasa Indonesia (sesuai enum di DB)
        $hariIni = strtolower(Carbon::now()->locale('id')->isoFormat('dddd'));
        $hariMap = ['senin'=>'senin','selasa'=>'selasa','rabu'=>'rabu','kamis'=>'kamis','jumat'=>'jumat','sabtu'=>'sabtu','minggu'=>'minggu'];
        $hariDb  = $hariMap[$hariIni] ?? '';

        // Jadwal hari ini
        $jadwalHariIni = Jadwal::where('guru_id', $guru->id)
            ->where('hari', $hariDb)
            ->where('tahun_ajaran_id', $ta->id)
            ->with(['kelas', 'mapel'])
            ->orderBy('jam_mulai')
            ->get();

        // Kelas yang diampu (unik)
        $kelasDiampu = GuruMapelKelas::where('guru_id', $guru->id)
            ->where('tahun_ajaran_id', $ta->id)
            ->with(['kelas', 'mapel'])
            ->get();

        // Tugas perlu dinilai
        $tugasPerluDinilai = Tugas::where('guru_id', $guru->id)
            ->where('tahun_ajaran_id', $ta->id)
            ->where('status', 'aktif')
            ->with(['kelasTarget.siswa'])
            ->get()
            ->map(function ($tugas) {
                $tugas->belum_dinilai = PengumpulanTugas::where('tugas_id', $tugas->id)
                    ->where('status', 'sudah_kumpul')
                    ->count();
                return $tugas;
            })
            ->filter(fn($t) => $t->belum_dinilai > 0 || $t->created_at->gt(now()->subDays(7)))
            ->take(5);

        // Kehadiran kelas hari ini
        $kehadiranKelas = $kelasDiampu->groupBy('kelas_id')->map(function ($group) use ($hariDb) {
            $kelas      = $group->first()->kelas;
            $totalSiswa = $kelas->siswa()->count();
            $hadir      = Kehadiran::where('kelas_id', $kelas->id)
                ->where('tanggal', today())
                ->where('status', 'hadir')
                ->count();
            return [
                'nama'   => $kelas->nama,
                'hadir'  => $hadir,
                'total'  => $totalSiswa,
                'persen' => $totalSiswa > 0 ? round(($hadir / $totalSiswa) * 100) : 0,
            ];
        })->values();

        // Rekap nilai kelas pertama yang diampu
        $kelasRekap  = $kelasDiampu->first();
        $nilaiRekap  = [];
        if ($kelasRekap) {
            $siswaList = $kelasRekap->kelas->siswa()->with('user')->get();
            foreach ($siswaList->take(5) as $profil) {
                $nilaiSiswa = Nilai::where('siswa_id', $profil->user_id)
                    ->where('mapel_id', $kelasRekap->mapel_id)
                    ->where('kelas_id', $kelasRekap->kelas_id)
                    ->get();
                $nilaiRekap[] = [
                    'siswa'   => $profil->user,
                    'harian'  => $nilaiSiswa->where('komponen','harian')->avg('nilai'),
                    'uts'     => $nilaiSiswa->where('komponen','uts')->avg('nilai'),
                    'uas'     => $nilaiSiswa->where('komponen','uas')->avg('nilai'),
                    'rata'    => $nilaiSiswa->avg('nilai'),
                ];
            }
        }

        // Statistik
        $stats = [
            'perlu_dinilai'  => PengumpulanTugas::where('status','sudah_kumpul')
                ->whereHas('tugas', fn($q) => $q->where('guru_id', $guru->id))
                ->count(),
            'kelas_diampu'   => $kelasDiampu->pluck('kelas_id')->unique()->count(),
            'rata_kehadiran' => $kehadiranKelas->avg('persen') ?? 0,
            'tugas_aktif'    => Tugas::where('guru_id', $guru->id)->where('status','aktif')->count(),
        ];

        // Pengumuman untuk guru
        $pengumuman = Pengumuman::whereIn('target_role', ['semua', 'guru'])
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('guru.dashboard', compact(
            'jadwalHariIni', 'kelasDiampu', 'tugasPerluDinilai',
            'kehadiranKelas', 'nilaiRekap', 'kelasRekap',
            'stats', 'pengumuman', 'ta'
        ));
    }
}
