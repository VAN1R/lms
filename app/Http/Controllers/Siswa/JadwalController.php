<?php namespace App\Http\Controllers\Siswa;
use App\Http\Controllers\Controller;
use App\Models\{Jadwal, TahunAjaran};

class JadwalController extends Controller
{
    public function index()
    {
        $siswa   = auth()->user();
        $ta      = TahunAjaran::aktif();
        $kelasId = $siswa->profilSiswa?->kelas_id;
        $hari    = ['senin','selasa','rabu','kamis','jumat','sabtu'];

        $jadwal = Jadwal::where('kelas_id', $kelasId)
            ->where('tahun_ajaran_id', $ta->id)
            ->with(['mapel','guru'])
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('hari');

        $jamList = Jadwal::where('kelas_id', $kelasId)
            ->where('tahun_ajaran_id', $ta->id)
            ->select('jam_mulai','jam_selesai','jam_ke')
            ->distinct()
            ->orderBy('jam_ke')
            ->get();

        $hariIniDb = strtolower(\Carbon\Carbon::now()->locale('id')->isoFormat('dddd'));

        // Jadwal hari ini dengan status kehadiran
        $jadwalHariIni = isset($jadwal[$hariIniDb]) ? $jadwal[$hariIniDb]->sortBy('jam_ke') : collect();

        return view('siswa.jadwal.index', compact('jadwal','hari','jamList','hariIniDb','jadwalHariIni','ta'));
    }
}
