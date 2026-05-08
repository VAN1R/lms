<?php namespace App\Http\Controllers\Siswa;
use App\Http\Controllers\Controller;
use App\Models\{Tugas, PengumpulanTugas, TahunAjaran, ActivityLog};
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index()
    {
        $siswa   = auth()->user();
        $ta      = TahunAjaran::aktif();
        $kelasId = $siswa->profilSiswa?->kelas_id;

        // Tugas aktif (belum dikumpul)
        $tugasAktif = Tugas::where('status','aktif')
            ->whereHas('kelasTarget', fn($q) => $q->where('kelas_id', $kelasId))
            ->with(['mapel','guru','pengumpulan' => fn($q) => $q->where('siswa_id',$siswa->id)])
            ->orderBy('deadline')
            ->get();

        // Tugas selesai (sudah dikumpul atau dinilai)
        $tugasSelesai = PengumpulanTugas::where('siswa_id', $siswa->id)
            ->whereIn('status',['sudah_kumpul','sudah_nilai'])
            ->with(['tugas.mapel'])
            ->latest('dikumpulkan_at')
            ->take(10)
            ->get();

        // Stats
        $stats = [
            'deadline_hari_ini' => $tugasAktif->filter(fn($t) => $t->deadline->isToday() && !$t->pengumpulan->count())->count(),
            'belum_kumpul'      => $tugasAktif->filter(fn($t) => !$t->pengumpulan->count())->count(),
            'sudah_kumpul'      => PengumpulanTugas::where('siswa_id',$siswa->id)->count(),
            'rata_nilai'        => PengumpulanTugas::where('siswa_id',$siswa->id)->whereNotNull('nilai')->avg('nilai'),
        ];

        return view('siswa.tugas.index', compact('tugasAktif','tugasSelesai','stats'));
    }

    public function kumpul(Request $request, Tugas $tugas)
    {
        $request->validate([
            'catatan_siswa' => 'nullable|string|max:500',
        ]);

        $siswa   = auth()->user();
        $lewat   = $tugas->deadline->isPast();

        PengumpulanTugas::updateOrCreate(
            ['tugas_id' => $tugas->id, 'siswa_id' => $siswa->id],
            [
                'catatan_siswa'  => $request->catatan_siswa,
                'dikumpulkan_at' => now(),
                'terlambat'      => $lewat,
                'status'         => 'sudah_kumpul',
            ]
        );

        ActivityLog::catat('kumpul_tugas', "Siswa mengumpulkan tugas: {$tugas->judul}", [], $tugas);

        return back()->with('success', 'Tugas berhasil dikumpulkan' . ($lewat ? ' (terlambat)' : '') . '.');
    }
}
