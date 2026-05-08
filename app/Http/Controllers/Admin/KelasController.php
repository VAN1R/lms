<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Kelas, User, TahunAjaran, ActivityLog};
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $ta    = TahunAjaran::aktif();
        $kelas = Kelas::where('tahun_ajaran_id', $ta->id)
            ->with(['waliKelas','siswa'])
            ->withCount('siswa')
            ->get();

        return view('admin.kelas.index', compact('kelas', 'ta'));
    }

    public function create()
    {
        $ta       = TahunAjaran::aktif();
        $guruList = User::where('role','guru')->where('is_active',true)->get();
        return view('admin.kelas.create', compact('ta','guruList'));
    }

    public function store(Request $request)
    {
        $ta = TahunAjaran::aktif();
        $validated = $request->validate([
            'nama'          => 'required|string|max:20',
            'tingkat'       => 'required|in:10,11,12',
            'wali_kelas_id' => 'nullable|exists:users,id',
            'kapasitas'     => 'nullable|integer|min:1|max:50',
        ]);

        $kelas = Kelas::create([
            'nama'            => $validated['nama'],
            'tingkat'         => $validated['tingkat'],
            'wali_kelas_id'   => $validated['wali_kelas_id'] ?? null,
            'tahun_ajaran_id' => $ta->id,
            'kapasitas'       => $validated['kapasitas'] ?? 36,
        ]);

        ActivityLog::catat('buat_kelas', "Membuat kelas: {$kelas->nama}", [], $kelas);
        return redirect()->route('admin.kelas.index')->with('success', "Kelas {$kelas->nama} berhasil dibuat.");
    }

    public function edit(Kelas $kelas)
    {
        $guruList = User::where('role','guru')->where('is_active',true)->get();
        return view('admin.kelas.edit', compact('kelas','guruList'));
    }

    public function update(Request $request, Kelas $kelas)
    {
        $validated = $request->validate([
            'nama'          => 'required|string|max:20',
            'tingkat'       => 'required|in:10,11,12',
            'wali_kelas_id' => 'nullable|exists:users,id',
            'kapasitas'     => 'nullable|integer|min:1|max:50',
        ]);

        $kelas->update($validated);
        ActivityLog::catat('edit_kelas', "Edit kelas: {$kelas->nama}");
        return redirect()->route('admin.kelas.index')->with('success', "Kelas {$kelas->nama} berhasil diperbarui.");
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();
        return back()->with('success', 'Kelas berhasil dihapus.');
    }
}
