<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\{Tugas, PengumpulanTugas, Materi, Nilai, Kehadiran, Jadwal, Pengumuman, TahunAjaran, GuruMapelKelas};
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $siswa    = auth()->user();
        $ta       = TahunAjaran::aktif();
        $kelasId  = $siswa->profilSiswa?->kelas_id;
        $hariIni  = strtolower(Carbon::now()->locale('id')->isoFormat('dddd'));
        $hariMap  = ['senin'=>'senin','selasa'=>'selasa','rabu'=>'rabu','kamis'=>'kamis','jumat'=>'jumat','sabtu'=>'sabtu'];
        $hariDb   = $hariMap[$hariIni] ?? '';

        // Jadwal hari ini
        $jadwalHariIni = Jadwal::where('kelas_id', $kelasId)
            ->where('hari', $hariDb)
            ->where('tahun_ajaran_id', $ta->id)
            ->with(['mapel','guru'])
            ->orderBy('jam_mulai')
            ->get();

        // Tugas aktif & deadline
        $tugasAktif = Tugas::where('status','aktif')
            ->whereHas('kelasTarget', fn($q) => $q->where('kelas_id', $kelasId))
            ->with(['mapel','pengumpulan' => fn($q) => $q->where('siswa_id', $siswa->id)])
            ->orderBy('deadline')
            ->take(5)
            ->get();

        // Nilai terkini (5 terakhir)
        $nilaiTerkini = Nilai::where('siswa_id', $siswa->id)
            ->with('mapel')
            ->latest()
            ->take(5)
            ->get();

        // Rata-rata nilai
        $rataRata = Nilai::where('siswa_id', $siswa->id)->avg('nilai');

        // Materi terbaru untuk kelas
        $materiBaru = Materi::where('status','aktif')
            ->whereHas('kelas', fn($q) => $q->where('kelas.id', $kelasId))
            ->with('mapel','guru')
            ->latest('published_at')
            ->take(3)
            ->get();

        // Pengumuman
        $pengumuman = Pengumuman::whereIn('target_role',['semua','siswa'])
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->take(4)
            ->get();

        // Stats
        $stats = [
            'tugas_deadline_hari_ini' => Tugas::where('status','aktif')
                ->whereDate('deadline', today())
                ->whereHas('kelasTarget', fn($q) => $q->where('kelas_id', $kelasId))
                ->whereDoesntHave('pengumpulan', fn($q) => $q->where('siswa_id', $siswa->id))
                ->count(),
            'materi_belum_baca' => Materi::where('status','aktif')
                ->whereHas('kelas', fn($q) => $q->where('kelas.id', $kelasId))
                ->whereDoesntHave('progress', fn($q) => $q->where('siswa_id', $siswa->id))
                ->count(),
            'tugas_deadline_minggu' => Tugas::where('status','aktif')
                ->where('deadline','>=', now())
                ->where('deadline','<=', now()->addDays(7))
                ->whereHas('kelasTarget', fn($q) => $q->where('kelas_id', $kelasId))
                ->whereDoesntHave('pengumpulan', fn($q) => $q->where('siswa_id', $siswa->id))
                ->count(),
            'rata_nilai' => $rataRata ? round($rataRata) : 0,
        ];

        return view('siswa.dashboard', compact(
            'jadwalHariIni','tugasAktif','nilaiTerkini','materiBaru','pengumuman','stats','ta'
        ));
    }
}
