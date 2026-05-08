<?php namespace App\Http\Controllers\Siswa;
use App\Http\Controllers\Controller;
use App\Models\{Nilai, GuruMapelKelas, TahunAjaran};

class NilaiController extends Controller
{
    public function index()
    {
        $siswa   = auth()->user();
        $ta      = TahunAjaran::aktif();
        $kelasId = $siswa->profilSiswa?->kelas_id;

        // Ambil semua mapel yang diajarkan di kelas siswa
        $mapelList = GuruMapelKelas::where('kelas_id', $kelasId)
            ->where('tahun_ajaran_id', $ta->id)
            ->with(['mapel','guru'])
            ->get()
            ->unique('mapel_id');

        // Nilai per mapel
        $nilaiPerMapel = [];
        foreach ($mapelList as $gmk) {
            $nilaiSiswa = Nilai::where('siswa_id', $siswa->id)
                ->where('mapel_id', $gmk->mapel_id)
                ->where('tahun_ajaran_id', $ta->id)
                ->get();

            $harian = $nilaiSiswa->where('komponen','harian');
            $uts    = $nilaiSiswa->where('komponen','uts')->first()?->nilai;
            $uas    = $nilaiSiswa->where('komponen','uas')->first()?->nilai;
            $rata   = $nilaiSiswa->count() ? round($nilaiSiswa->avg('nilai'),1) : null;

            $nilaiPerMapel[] = [
                'mapel'    => $gmk->mapel,
                'guru'     => $gmk->guru,
                'harian'   => $harian->count() ? round($harian->avg('nilai'),1) : null,
                'uts'      => $uts,
                'uas'      => $uas,
                'rata'     => $rata,
                'detail'   => $nilaiSiswa->sortByDesc('created_at')->take(5),
                'bawah_kkm'=> $rata && $rata < $gmk->mapel->kkm,
            ];
        }

        $rataKeseluruhan = collect($nilaiPerMapel)->filter(fn($n) => $n['rata'])->avg('rata');

        return view('siswa.nilai.index', compact('nilaiPerMapel','rataKeseluruhan','ta'));
    }
}
