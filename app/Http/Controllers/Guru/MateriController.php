<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\{Materi, MateriFile, MateriKelas, TahunAjaran, GuruMapelKelas, ActivityLog};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    public function index()
    {
        $guru    = auth()->user();
        $ta      = TahunAjaran::aktif();
        $filter  = request('filter', 'semua');

        $query   = Materi::where('guru_id', $guru->id)
            ->where('tahun_ajaran_id', $ta->id)
            ->with(['mapel','kelas','files']);

        if ($filter === 'aktif') $query->where('status','aktif');
        if ($filter === 'draft') $query->where('status','draft');

        $materi      = $query->latest()->paginate(12)->withQueryString();
        $kelasDiampu = GuruMapelKelas::where('guru_id', $guru->id)
            ->where('tahun_ajaran_id', $ta->id)
            ->with(['kelas','mapel'])
            ->get();

        $stats = [
            'total' => Materi::where('guru_id', $guru->id)->where('tahun_ajaran_id', $ta->id)->count(),
            'aktif' => Materi::where('guru_id', $guru->id)->where('tahun_ajaran_id', $ta->id)->where('status','aktif')->count(),
            'draft' => Materi::where('guru_id', $guru->id)->where('tahun_ajaran_id', $ta->id)->where('status','draft')->count(),
        ];

        return view('guru.materi.index', compact('materi','kelasDiampu','stats'));
    }

    public function create()
    {
        $ta          = TahunAjaran::aktif();
        $kelasDiampu = GuruMapelKelas::where('guru_id', auth()->id())
            ->where('tahun_ajaran_id', $ta->id)
            ->with(['kelas','mapel'])
            ->get();
        return view('guru.materi.create', compact('kelasDiampu','ta'));
    }

    public function store(Request $request)
    {
        $ta = TahunAjaran::aktif();

        $request->validate([
            'judul'       => 'required|string|max:200',
            'deskripsi'   => 'nullable|string',
            'mapel_id'    => 'required|exists:mata_pelajaran,id',
            'kelas_ids'   => 'required|array',
            'kelas_ids.*' => 'exists:kelas,id',
            'urutan'      => 'nullable|integer|min:1',
            'files.*'     => 'nullable|file|mimes:pdf,doc,docx,mp4,avi,mov,mkv,webm,ppt,pptx,xls,xlsx,zip|max:51200',
            'link_url'    => 'nullable|url|max:500',
            'link_nama'   => 'nullable|string|max:200',
        ]);

        $materi = Materi::create([
            'guru_id'         => auth()->id(),
            'mapel_id'        => $request->mapel_id,
            'tahun_ajaran_id' => $ta->id,
            'judul'           => $request->judul,
            'deskripsi'       => $request->deskripsi,
            'urutan'          => $request->urutan ?? 1,
            'status'          => $request->has('publish') ? 'aktif' : 'draft',
            'published_at'    => $request->has('publish') ? now() : null,
        ]);

        // Assign ke kelas
        foreach ($request->kelas_ids as $kelasId) {
            MateriKelas::create(['materi_id' => $materi->id, 'kelas_id' => $kelasId]);
        }

        // Upload file
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $i => $file) {
                $path = $file->store("materi/{$materi->id}", 'public');
                MateriFile::create([
                    'materi_id' => $materi->id,
                    'nama'      => $file->getClientOriginalName(),
                    'path'      => $path,
                    'tipe'      => $this->tipe($file->getClientOriginalExtension()),
                    'ukuran_kb' => round($file->getSize() / 1024),
                    'urutan'    => $i + 1,
                ]);
            }
        }

        // Link eksternal
        if ($request->filled('link_url')) {
            MateriFile::create([
                'materi_id' => $materi->id,
                'nama'      => $request->link_nama ?: $request->link_url,
                'path'      => $request->link_url,
                'tipe'      => 'link',
                'urutan'    => 99,
            ]);
        }

        ActivityLog::catat('buat_materi', "Materi baru: {$materi->judul}", [], $materi);

        return redirect()->route('guru.materi.index')
            ->with('success', 'Materi berhasil ' . ($request->has('publish') ? 'diterbitkan' : 'disimpan sebagai draft') . '.');
    }

    public function show(Materi $materi)
    {
        abort_if($materi->guru_id !== auth()->id(), 403);
        $materi->load(['mapel','files','kelas','progress.siswa']);

        // Progress per kelas
        $progressPerKelas = $materi->kelas->map(function ($k) use ($materi) {
            $total   = $k->siswa()->count();
            $dibaca  = $materi->progress->filter(fn($p) => $p->siswa?->profilSiswa?->kelas_id === $k->id)->count();
            return ['kelas' => $k, 'total' => $total, 'dibaca' => $dibaca,
                    'pct'   => $total > 0 ? round(($dibaca / $total) * 100) : 0];
        });

        return view('guru.materi.show', compact('materi','progressPerKelas'));
    }

    public function edit(Materi $materi)
    {
        abort_if($materi->guru_id !== auth()->id(), 403);
        $ta          = TahunAjaran::aktif();
        $kelasDiampu = GuruMapelKelas::where('guru_id', auth()->id())
            ->where('tahun_ajaran_id', $ta->id)
            ->with(['kelas','mapel'])
            ->get();
        $materi->load(['files','kelas']);
        return view('guru.materi.edit', compact('materi','kelasDiampu','ta'));
    }

    public function update(Request $request, Materi $materi)
    {
        abort_if($materi->guru_id !== auth()->id(), 403);

        $request->validate([
            'judul'       => 'required|string|max:200',
            'deskripsi'   => 'nullable|string',
            'mapel_id'    => 'required|exists:mata_pelajaran,id',
            'kelas_ids'   => 'required|array',
            'urutan'      => 'nullable|integer|min:1',
            'files.*'     => 'nullable|file|mimes:pdf,doc,docx,mp4,avi,mov,mkv,webm,ppt,pptx,xls,xlsx,zip|max:51200',
        ]);

        $materi->update([
            'judul'       => $request->judul,
            'deskripsi'   => $request->deskripsi,
            'mapel_id'    => $request->mapel_id,
            'urutan'      => $request->urutan ?? $materi->urutan,
            'status'      => $request->has('publish') ? 'aktif' : $materi->status,
            'published_at'=> $request->has('publish') ? ($materi->published_at ?? now()) : $materi->published_at,
        ]);

        // Sync kelas
        MateriKelas::where('materi_id', $materi->id)->delete();
        foreach ($request->kelas_ids as $kelasId) {
            MateriKelas::create(['materi_id' => $materi->id, 'kelas_id' => $kelasId]);
        }

        // Hapus file yang dipilih
        foreach ((array)$request->hapus_file as $fileId) {
            $f = MateriFile::find($fileId);
            if ($f) {
                if ($f->tipe !== 'link') Storage::disk('public')->delete($f->path);
                $f->delete();
            }
        }

        // Upload file baru
        if ($request->hasFile('files')) {
            $urutan = (MateriFile::where('materi_id', $materi->id)->max('urutan') ?? 0);
            foreach ($request->file('files') as $file) {
                $path = $file->store("materi/{$materi->id}", 'public');
                MateriFile::create([
                    'materi_id' => $materi->id,
                    'nama'      => $file->getClientOriginalName(),
                    'path'      => $path,
                    'tipe'      => $this->tipe($file->getClientOriginalExtension()),
                    'ukuran_kb' => round($file->getSize() / 1024),
                    'urutan'    => ++$urutan,
                ]);
            }
        }

        if ($request->filled('link_url')) {
            MateriFile::create([
                'materi_id' => $materi->id,
                'nama'      => $request->link_nama ?: $request->link_url,
                'path'      => $request->link_url,
                'tipe'      => 'link',
                'urutan'    => 99,
            ]);
        }

        return redirect()->route('guru.materi.index')->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Materi $materi)
    {
        abort_if($materi->guru_id !== auth()->id(), 403);
        foreach ($materi->files as $f) {
            if ($f->tipe !== 'link') Storage::disk('public')->delete($f->path);
        }
        $materi->delete();
        return back()->with('success', 'Materi berhasil dihapus.');
    }

    private function tipe(string $ext): string
    {
        return match(strtolower($ext)) {
            'pdf'                         => 'pdf',
            'mp4','avi','mov','mkv','webm' => 'video',
            'doc','docx'                   => 'docx',
            default                        => 'lainnya',
        };
    }
}
