<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\{Kehadiran, Jadwal, GuruMapelKelas, TahunAjaran, ActivityLog};
use Illuminate\Http\Request;
use Carbon\Carbon;

class KehadiranController extends Controller
{
    public function index()
    {
        $guru = auth()->user();
        $ta   = TahunAjaran::aktif();

        $kelasDiampu = GuruMapelKelas::where('guru_id', $guru->id)
            ->where('tahun_ajaran_id', $ta->id)
            ->with(['kelas.siswa.user', 'mapel'])
            ->get()
            ->unique('kelas_id');

        // Data kehadiran hari ini yang sudah diisi
        $sudahDiisi = Kehadiran::where('dicatat_oleh', $guru->id)
            ->where('tanggal', today())
            ->with('kelas', 'mapel')
            ->get()
            ->groupBy(fn($k) => $k->kelas_id . '_' . $k->mapel_id);

        return view('guru.kehadiran.index', compact('kelasDiampu', 'sudahDiisi', 'ta'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id'  => 'required|exists:kelas,id',
            'mapel_id'  => 'required|exists:mata_pelajaran,id',
            'tanggal'   => 'required|date',
            'kehadiran' => 'required|array',
            'kehadiran.*.siswa_id' => 'required|exists:users,id',
            'kehadiran.*.status'   => 'required|in:hadir,sakit,izin,alpha',
        ]);

        $guru    = auth()->user();
        $tanggal = $request->tanggal;

        foreach ($request->kehadiran as $item) {
            Kehadiran::updateOrCreate(
                [
                    'siswa_id' => $item['siswa_id'],
                    'mapel_id' => $request->mapel_id,
                    'tanggal'  => $tanggal,
                ],
                [
                    'kelas_id'     => $request->kelas_id,
                    'dicatat_oleh' => $guru->id,
                    'status'       => $item['status'],
                    'keterangan'   => $item['keterangan'] ?? null,
                ]
            );
        }

        ActivityLog::catat('input_kehadiran', "Input kehadiran kelas {$request->kelas_id} tanggal {$tanggal}");

        return back()->with('success', 'Kehadiran berhasil disimpan.');
    }
}
