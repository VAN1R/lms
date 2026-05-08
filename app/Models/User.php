<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'avatar', 'is_active', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at'     => 'datetime',
        'is_active'         => 'boolean',
        'password'          => 'hashed',
    ];

    // ─── Role Helpers ────────────────────────────────────────
    public function isAdmin(): bool  { return $this->role === 'admin'; }
    public function isGuru(): bool   { return $this->role === 'guru'; }
    public function isSiswa(): bool  { return $this->role === 'siswa'; }

    // ─── Initials untuk avatar ───────────────────────────────
    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name);
        return strtoupper(
            count($words) >= 2
                ? $words[0][0] . $words[1][0]
                : substr($this->name, 0, 2)
        );
    }

    // ─── Relationships ───────────────────────────────────────
    public function profilGuru()
    {
        return $this->hasOne(ProfilGuru::class);
    }

    public function profilSiswa()
    {
        return $this->hasOne(ProfilSiswa::class);
    }

    public function kelasWali()
    {
        return $this->hasMany(Kelas::class, 'wali_kelas_id');
    }

    public function guruMapelKelas()
    {
        return $this->hasMany(GuruMapelKelas::class, 'guru_id');
    }

    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class, 'siswa_id');
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'siswa_id');
    }

    public function pengumpulanTugas()
    {
        return $this->hasMany(PengumpulanTugas::class, 'siswa_id');
    }

    public function pengumuman()
    {
        return $this->hasMany(Pengumuman::class, 'dibuat_oleh');
    }

    public function activityLog()
    {
        return $this->hasMany(ActivityLog::class);
    }
}
