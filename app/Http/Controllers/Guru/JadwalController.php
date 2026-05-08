<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\{Jadwal, TahunAjaran};

class JadwalController extends Controller
{
    public function index()
    {
        $guru = auth()->user();
        $ta   = TahunAjaran::aktif();

        $hari = ['senin','selasa','rabu','kamis','jumat','sabtu'];

        $jadwal = Jadwal::where('guru_id', $guru->id)
            ->where('tahun_ajaran_id', $ta->id)
            ->with(['kelas', 'mapel'])
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('hari');

        // Jam unik untuk baris
        $jamList = Jadwal::where('guru_id', $guru->id)
            ->where('tahun_ajaran_id', $ta->id)
            ->select('jam_mulai','jam_selesai','jam_ke')
            ->distinct()
            ->orderBy('jam_ke')
            ->get();

        $hariIniDb = strtolower(\Carbon\Carbon::now()->locale('id')->isoFormat('dddd'));

        return view('guru.jadwal.index', compact('jadwal', 'hari', 'jamList', 'hariIniDb', 'ta'));
    }
}
