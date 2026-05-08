<?php namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Kehadiran, Kelas, TahunAjaran};

class KehadiranController extends Controller
{
    public function index()
    {
        $ta        = TahunAjaran::aktif();
        $kelasList = Kelas::where('tahun_ajaran_id', $ta->id)->with('siswa')->get();

        $rekapHariIni = $kelasList->map(function ($k) {
            $total = $k->siswa()->count();
            $stats = Kehadiran::where('kelas_id', $k->id)
                ->where('tanggal', today())
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total','status');
            return [
                'kelas'  => $k,
                'total'  => $total,
                'hadir'  => $stats['hadir'] ?? 0,
                'sakit'  => $stats['sakit'] ?? 0,
                'izin'   => $stats['izin']  ?? 0,
                'alpha'  => $stats['alpha'] ?? 0,
                'persen' => $total > 0 ? round((($stats['hadir']??0)/$total)*100) : 0,
            ];
        });

        return view('admin.kehadiran.index', compact('kelasList','rekapHariIni','ta'));
    }

    public function show(Kelas $kelas)
    {
        $tanggal  = request('tanggal', today()->toDateString());
        $kehadiran = Kehadiran::where('kelas_id', $kelas->id)
            ->where('tanggal', $tanggal)
            ->with(['siswa','mapel','dicatatOleh'])
            ->get();

        return view('admin.kehadiran.show', compact('kelas','kehadiran','tanggal'));
    }
}
