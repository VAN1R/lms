<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\{Nilai, GuruMapelKelas, TahunAjaran, ActivityLog};
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $guru = auth()->user();
        $ta   = TahunAjaran::aktif();

        $kelasDiampu = GuruMapelKelas::where('guru_id', $guru->id)
            ->where('tahun_ajaran_id', $ta->id)
            ->with(['kelas.siswa.user', 'mapel'])
            ->get();

        // Pilih kelas + mapel dari query string atau default ke yang pertama
        $selectedKelasMapel = $kelasDiampu->first();
        if (request('kelas_mapel')) {
            [$kelasId, $mapelId] = explode('_', request('kelas_mapel'));
            $selectedKelasMapel = $kelasDiampu
                ->where('kelas_id', $kelasId)
                ->where('mapel_id', $mapelId)
                ->first() ?? $selectedKelasMapel;
        }

        // Ambil nilai siswa untuk kelas & mapel yang dipilih
        $nilaiRekap = [];
        $rekapSiswa = [];
        if ($selectedKelasMapel) {
            $siswaList = $selectedKelasMapel->kelas->siswa()->with('user')->get();
            foreach ($siswaList as $profil) {
                $nilaiSiswa = Nilai::where('siswa_id', $profil->user_id)
                    ->where('mapel_id', $selectedKelasMapel->mapel_id)
                    ->where('kelas_id', $selectedKelasMapel->kelas_id)
                    ->where('tahun_ajaran_id', $ta->id)
                    ->get();

                $harian = $nilaiSiswa->where('komponen','harian')->avg('nilai');
                $uts    = $nilaiSiswa->where('komponen','uts')->first()?->nilai;
                $uas    = $nilaiSiswa->where('komponen','uas')->first()?->nilai;
                $rata   = $nilaiSiswa->count() ? round($nilaiSiswa->avg('nilai'), 1) : null;
                $kkm    = $selectedKelasMapel->mapel->kkm;

                $rekapSiswa[] = [
                    'siswa'   => $profil->user,
                    'harian'  => $harian ? round($harian, 1) : null,
                    'uts'     => $uts,
                    'uas'     => $uas,
                    'rata'    => $rata,
                    'bawah_kkm' => $rata && $rata < $kkm,
                ];
            }
        }

        // Stat cards — rata2 per kelas
        $avgPerKelas = $kelasDiampu->map(function ($gmk) use ($ta) {
            $avg = Nilai::where('guru_id', auth()->id())
                ->where('mapel_id', $gmk->mapel_id)
                ->where('kelas_id', $gmk->kelas_id)
                ->where('tahun_ajaran_id', $ta->id)
                ->avg('nilai');
            return [
                'label' => $gmk->kelas->nama . ' ' . $gmk->mapel->kode,
                'avg'   => $avg ? round($avg, 1) : null,
            ];
        })->take(3);

        return view('guru.nilai.index', compact('kelasDiampu', 'selectedKelasMapel', 'rekapSiswa', 'avgPerKelas', 'ta'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'   => 'required|exists:users,id',
            'mapel_id'   => 'required|exists:mata_pelajaran,id',
            'kelas_id'   => 'required|exists:kelas,id',
            'komponen'   => 'required|in:harian,uts,uas,praktik,sikap',
            'keterangan' => 'nullable|string|max:100',
            'nilai'      => 'required|numeric|min:0|max:100',
        ]);

        $ta = TahunAjaran::aktif();

        Nilai::create([
            'siswa_id'        => $request->siswa_id,
            'mapel_id'        => $request->mapel_id,
            'kelas_id'        => $request->kelas_id,
            'tahun_ajaran_id' => $ta->id,
            'guru_id'         => auth()->id(),
            'komponen'        => $request->komponen,
            'keterangan'      => $request->keterangan,
            'nilai'           => $request->nilai,
        ]);

        ActivityLog::catat('input_nilai', "Input nilai siswa ID {$request->siswa_id}");

        return back()->with('success', 'Nilai berhasil disimpan.');
    }
}
