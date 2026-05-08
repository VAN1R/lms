<?php namespace App\Http\Controllers\Siswa;
use App\Http\Controllers\Controller;
use App\Models\{Materi, MateriProgress, TahunAjaran};

class MateriController extends Controller
{
    public function index()
    {
        $siswa   = auth()->user();
        $ta      = TahunAjaran::aktif();
        $kelasId = $siswa->profilSiswa?->kelas_id;

        $materi = Materi::where('status','aktif')
            ->whereHas('kelas', fn($q) => $q->where('kelas.id', $kelasId))
            ->with(['mapel','guru','progress' => fn($q) => $q->where('siswa_id',$siswa->id)])
            ->orderBy('urutan')
            ->paginate(12);

        // Group by mapel
        $byMapel = $materi->getCollection()->groupBy('mapel_id');

        // Stats
        $totalMateri = Materi::where('status','aktif')
            ->whereHas('kelas', fn($q) => $q->where('kelas.id', $kelasId))->count();
        $sudahBaca   = MateriProgress::where('siswa_id', $siswa->id)
            ->whereNotNull('dibaca_at')->count();

        return view('siswa.materi.index', compact('materi','byMapel','totalMateri','sudahBaca'));
    }

    public function show(Materi $materi)
    {
        // Tandai sebagai dibaca
        MateriProgress::updateOrCreate(
            ['materi_id' => $materi->id, 'siswa_id' => auth()->id()],
            ['dibaca_at' => now()]
        );

        $materi->load(['mapel','guru','files','kelas']);

        // Navigasi prev/next
        $prev = Materi::where('mapel_id', $materi->mapel_id)
            ->where('urutan', '<', $materi->urutan)
            ->where('status','aktif')
            ->latest('urutan')->first();
        $next = Materi::where('mapel_id', $materi->mapel_id)
            ->where('urutan', '>', $materi->urutan)
            ->where('status','aktif')
            ->orderBy('urutan')->first();

        return view('siswa.materi.show', compact('materi','prev','next'));
    }
}
