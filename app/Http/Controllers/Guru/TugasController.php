<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\{Tugas, TugasKelas, PengumpulanTugas, GuruMapelKelas, TahunAjaran, ActivityLog};
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index()
    {
        $guru = auth()->user();
        $ta   = TahunAjaran::aktif();

        $tugas = Tugas::where('guru_id', $guru->id)
            ->where('tahun_ajaran_id', $ta->id)
            ->with(['mapel'])
            ->withCount([
                'pengumpulan as total_kumpul' => fn($q) => $q->whereIn('status',['sudah_kumpul','sudah_nilai']),
                'pengumpulan as belum_dinilai' => fn($q) => $q->where('status','sudah_kumpul'),
            ])
            ->latest()
            ->paginate(15);

        $kelasDiampu = GuruMapelKelas::where('guru_id', $guru->id)
            ->where('tahun_ajaran_id', $ta->id)
            ->with(['kelas', 'mapel'])
            ->get();

        return view('guru.tugas.index', compact('tugas', 'kelasDiampu'));
    }

    public function create()
    {
        $ta          = TahunAjaran::aktif();
        $kelasDiampu = GuruMapelKelas::where('guru_id', auth()->id())
            ->where('tahun_ajaran_id', $ta->id)
            ->with(['kelas', 'mapel'])
            ->get();
        return view('guru.tugas.create', compact('kelasDiampu', 'ta'));
    }

    public function store(Request $request)
    {
        $ta = TahunAjaran::aktif();
        $validated = $request->validate([
            'judul'     => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'mapel_id'  => 'required|exists:mata_pelajaran,id',
            'kelas_ids' => 'required|array',
            'tipe'      => 'required|in:tugas,ulangan,ujian',
            'deadline'  => 'required|date',
            'nilai_maks'=> 'nullable|integer|min:1|max:100',
        ]);

        $tugas = Tugas::create([
            'guru_id'         => auth()->id(),
            'mapel_id'        => $validated['mapel_id'],
            'tahun_ajaran_id' => $ta->id,
            'judul'           => $validated['judul'],
            'deskripsi'       => $validated['deskripsi'],
            'tipe'            => $validated['tipe'],
            'deadline'        => $validated['deadline'],
            'nilai_maks'      => $validated['nilai_maks'] ?? 100,
            'status'          => $request->has('publish') ? 'aktif' : 'draft',
        ]);

        foreach ($validated['kelas_ids'] as $kelasId) {
            TugasKelas::create(['tugas_id' => $tugas->id, 'kelas_id' => $kelasId]);
        }

        ActivityLog::catat('buat_tugas', "Membuat tugas: {$tugas->judul}", [], $tugas);

        return redirect()->route('guru.tugas.index')->with('success', 'Tugas berhasil dibuat.');
    }

    public function show(Tugas $tugas)
    {
        $tugas->load(['mapel', 'kelasTarget.kelas.siswa.user']);

        // Semua pengumpulan untuk tugas ini
        $pengumpulan = PengumpulanTugas::where('tugas_id', $tugas->id)
            ->with('siswa.profilSiswa.kelas')
            ->get()
            ->keyBy('siswa_id');

        // Daftar semua siswa yang harusnya mengumpulkan
        $siswaList = collect();
        foreach ($tugas->kelasTarget as $tugasKelas) {
            foreach ($tugasKelas->kelas->siswa as $profil) {
                $siswaList->push([
                    'siswa'       => $profil->user,
                    'kelas'       => $tugasKelas->kelas,
                    'pengumpulan' => $pengumpulan->get($profil->user_id),
                ]);
            }
        }

        return view('guru.tugas.show', compact('tugas', 'siswaList'));
    }

    public function destroy(Tugas $tugas)
    {
        $tugas->delete();
        return back()->with('success', 'Tugas dihapus.');
    }
}
