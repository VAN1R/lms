<?php namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Pengumuman, ActivityLog};
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumuman = Pengumuman::with('pembuat')->latest()->paginate(15);
        return view('admin.pengumuman.index', compact('pengumuman'));
    }

    public function create()
    {
        return view('admin.pengumuman.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'       => 'required|string|max:200',
            'isi'         => 'required|string',
            'prioritas'   => 'required|in:normal,penting,urgent',
            'target_role' => 'required|in:semua,guru,siswa',
        ]);

        $p = Pengumuman::create($validated + [
            'dibuat_oleh'  => auth()->id(),
            'published_at' => $request->has('publish') ? now() : null,
        ]);

        ActivityLog::catat('buat_pengumuman', "Pengumuman: {$p->judul}", [], $p);
        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        return view('admin.pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $validated = $request->validate([
            'judul'       => 'required|string|max:200',
            'isi'         => 'required|string',
            'prioritas'   => 'required|in:normal,penting,urgent',
            'target_role' => 'required|in:semua,guru,siswa',
        ]);

        $pengumuman->update($validated + [
            'published_at' => $request->has('publish') ? ($pengumuman->published_at ?? now()) : null,
        ]);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();
        return back()->with('success', 'Pengumuman dihapus.');
    }
}
