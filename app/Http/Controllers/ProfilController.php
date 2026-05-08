<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\{ActivityLog, TahunAjaran};

class ProfilController extends Controller
{
    public function show()
    {
        $user  = auth()->user()->load(['profilGuru','profilSiswa.kelas.tahunAjaran']);
        $ta    = TahunAjaran::aktif();

        // Log aktivitas terkini milik user ini
        $aktivitas = ActivityLog::where('user_id', $user->id)
            ->latest()->take(10)->get();

        return view('profil.show', compact('user','ta','aktivitas'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            // Profil guru
            'nip'   => 'nullable|string|max:30',
            'no_hp' => 'nullable|string|max:20',
            // Profil siswa
            'nis'   => 'nullable|string|max:20',
            'nama_ortu'   => 'nullable|string|max:100',
            'no_hp_ortu'  => 'nullable|string|max:20',
            'alamat'      => 'nullable|string|max:500',
        ]);

        $user->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ]);

        if ($user->isGuru() && $user->profilGuru) {
            $user->profilGuru->update([
                'nip'   => $validated['nip'] ?? $user->profilGuru->nip,
                'no_hp' => $validated['no_hp'] ?? null,
                'alamat'=> $validated['alamat'] ?? null,
            ]);
        }

        if ($user->isSiswa() && $user->profilSiswa) {
            $user->profilSiswa->update([
                'nama_ortu'  => $validated['nama_ortu'] ?? null,
                'no_hp_ortu' => $validated['no_hp_ortu'] ?? null,
                'alamat'     => $validated['alamat'] ?? null,
            ]);
        }

        ActivityLog::catat('update_profil', 'User memperbarui profil');

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function gantiPassword(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'password_lama' => ['required', function ($attr, $val, $fail) use ($user) {
                if (!Hash::check($val, $user->password)) {
                    $fail('Password lama tidak sesuai.');
                }
            }],
            'password_baru'             => ['required', 'confirmed', Password::min(8)],
            'password_baru_confirmation'=> 'required',
        ], [
            'password_baru.min'       => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user->update(['password' => Hash::make($request->password_baru)]);

        ActivityLog::catat('ganti_password', 'User mengganti password');

        return back()->with('success', 'Password berhasil diubah. Silakan login ulang jika diperlukan.');
    }
}
