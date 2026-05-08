<?php namespace App\Http\Controllers\Siswa;
use App\Http\Controllers\Controller;
use App\Models\{Kehadiran, TahunAjaran};
use Carbon\Carbon;

class KehadiranController extends Controller
{
    public function index()
    {
        $siswa   = auth()->user();
        $kelasId = $siswa->profilSiswa?->kelas_id;

        // Ambil kehadiran 3 bulan terakhir
        $kehadiran = Kehadiran::where('siswa_id', $siswa->id)
            ->where('tanggal', '>=', now()->subMonths(3))
            ->with('mapel')
            ->orderByDesc('tanggal')
            ->get();

        // Rekap per status
        $rekap = [
            'hadir' => $kehadiran->where('status','hadir')->count(),
            'sakit' => $kehadiran->where('status','sakit')->count(),
            'izin'  => $kehadiran->where('status','izin')->count(),
            'alpha' => $kehadiran->where('status','alpha')->count(),
        ];
        $total = $kehadiran->count();
        $persen = $total > 0 ? round(($rekap['hadir'] / $total) * 100) : 0;

        // Per mapel
        $perMapel = $kehadiran->groupBy('mapel_id')->map(function($rows, $mapelId) {
            $total  = $rows->count();
            $hadir  = $rows->where('status','hadir')->count();
            return [
                'mapel'  => $rows->first()->mapel,
                'hadir'  => $hadir,
                'sakit'  => $rows->where('status','sakit')->count(),
                'izin'   => $rows->where('status','izin')->count(),
                'alpha'  => $rows->where('status','alpha')->count(),
                'total'  => $total,
                'persen' => $total > 0 ? round(($hadir / $total) * 100) : 0,
            ];
        })->values();

        // Riwayat 14 hari harian
        $riwayatHarian = collect();
        for ($i = 13; $i >= 0; $i--) {
            $tgl = Carbon::today()->subDays($i);
            $status = $kehadiran->where('tanggal', $tgl->toDateString())->first()?->status;
            $riwayatHarian->push(['tgl' => $tgl, 'status' => $status]);
        }

        return view('siswa.kehadiran.index', compact('rekap','persen','total','perMapel','riwayatHarian','kehadiran'));
    }
}
