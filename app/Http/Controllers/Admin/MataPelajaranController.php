<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{MataPelajaran, ActivityLog};
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $mapel = MataPelajaran::orderBy('nama')->get();
        return view('admin.mapel.index', compact('mapel'));
    }

    public function create()
    {
        return view('admin.mapel.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'  => 'required|string|max:100',
            'kode'  => 'required|string|max:10|unique:mata_pelajaran,kode',
            'warna' => 'nullable|string|max:20',
            'kkm'   => 'nullable|integer|min:0|max:100',
        ]);

        $mp = MataPelajaran::create($validated + ['kkm' => $validated['kkm'] ?? 75]);
        ActivityLog::catat('buat_mapel', "Mapel baru: {$mp->nama}");
        return redirect()->route('admin.mapel.index')->with('success', "Mapel {$mp->nama} berhasil dibuat.");
    }

    public function edit(MataPelajaran $mapel)
    {
        return view('admin.mapel.edit', compact('mapel'));
    }

    public function update(Request $request, MataPelajaran $mapel)
    {
        $validated = $request->validate([
            'nama'  => 'required|string|max:100',
            'kode'  => 'required|string|max:10|unique:mata_pelajaran,kode,'.$mapel->id,
            'warna' => 'nullable|string|max:20',
            'kkm'   => 'nullable|integer|min:0|max:100',
        ]);

        $mapel->update($validated);
        return redirect()->route('admin.mapel.index')->with('success', "Mapel diperbarui.");
    }

    public function destroy(MataPelajaran $mapel)
    {
        $mapel->update(['is_aktif' => false]);
        return back()->with('success', 'Mapel dinonaktifkan.');
    }
}
