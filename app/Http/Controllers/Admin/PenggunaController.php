<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Kelas, ProfilGuru, ProfilSiswa, ActivityLog, TahunAjaran};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->get('role', 'siswa');
        $ta   = TahunAjaran::aktif();

        $users = User::where('role', $role)
            ->with($role === 'siswa' ? 'profilSiswa.kelas' : 'profilGuru')
            ->withTrashed(false)
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $kelasList = Kelas::where('tahun_ajaran_id', $ta->id)->where('is_aktif', true)->get();

        return view('admin.pengguna.index', compact('users', 'role', 'kelasList'));
    }

    public function create()
    {
        $ta        = TahunAjaran::aktif();
        $kelasList = Kelas::where('tahun_ajaran_id', $ta->id)->where('is_aktif', true)->get();
        return view('admin.pengguna.create', compact('kelasList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|in:guru,siswa',
            // Guru
            'nip'      => 'nullable|string|unique:profil_guru,nip',
            // Siswa
            'nis'      => 'nullable|string|unique:profil_siswa,nis',
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
        ]);

        if ($validated['role'] === 'guru') {
            ProfilGuru::create([
                'user_id' => $user->id,
                'nip'     => $validated['nip'] ?? null,
            ]);
        } else {
            ProfilSiswa::create([
                'user_id'  => $user->id,
                'nis'      => $validated['nis'] ?? null,
                'kelas_id' => $validated['kelas_id'] ?? null,
            ]);
        }

        ActivityLog::catat('create_user', "Membuat akun {$user->role}: {$user->name}", [], $user);

        return redirect()->route('admin.pengguna.index', ['role' => $validated['role']])
            ->with('success', "Akun {$user->name} berhasil dibuat.");
    }

    public function edit(User $pengguna)
    {
        $ta        = TahunAjaran::aktif();
        $kelasList = Kelas::where('tahun_ajaran_id', $ta->id)->where('is_aktif', true)->get();
        $pengguna->load(['profilGuru', 'profilSiswa.kelas']);
        return view('admin.pengguna.edit', compact('pengguna', 'kelasList'));
    }

    public function update(Request $request, User $pengguna)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => ['required', 'email', Rule::unique('users')->ignore($pengguna->id)],
            'password' => 'nullable|min:8|confirmed',
            'kelas_id' => 'nullable|exists:kelas,id',
            'nip'      => ['nullable', Rule::unique('profil_guru', 'nip')->ignore($pengguna->profilGuru?->id)],
            'nis'      => ['nullable', Rule::unique('profil_siswa', 'nis')->ignore($pengguna->profilSiswa?->id)],
        ]);

        $pengguna->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
            ...(isset($validated['password']) ? ['password' => Hash::make($validated['password'])] : []),
        ]);

        if ($pengguna->isGuru()) {
            $pengguna->profilGuru()->updateOrCreate(
                ['user_id' => $pengguna->id],
                ['nip' => $validated['nip'] ?? null]
            );
        } elseif ($pengguna->isSiswa()) {
            $pengguna->profilSiswa()->updateOrCreate(
                ['user_id' => $pengguna->id],
                ['nis' => $validated['nis'] ?? null, 'kelas_id' => $validated['kelas_id'] ?? null]
            );
        }

        ActivityLog::catat('update_user', "Update akun: {$pengguna->name}", [], $pengguna);

        return redirect()->route('admin.pengguna.index', ['role' => $pengguna->role])
            ->with('success', "Akun {$pengguna->name} berhasil diperbarui.");
    }

    public function destroy(User $pengguna)
    {
        ActivityLog::catat('delete_user', "Hapus akun: {$pengguna->name} ({$pengguna->role})");
        $pengguna->delete(); // SoftDelete
        return back()->with('success', "Akun berhasil dihapus.");
    }

    public function toggleAktif(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        ActivityLog::catat('toggle_user', "Akun {$user->name} {$status}");
        return back()->with('success', "Akun {$user->name} berhasil {$status}.");
    }
}
