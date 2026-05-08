<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $fillable = ['nama', 'tingkat', 'wali_kelas_id', 'tahun_ajaran_id', 'kapasitas', 'is_aktif'];
    protected $casts    = ['is_aktif' => 'boolean'];

    public function waliKelas()    { return $this->belongsTo(User::class, 'wali_kelas_id'); }
    public function tahunAjaran()  { return $this->belongsTo(TahunAjaran::class); }
    public function siswa()        { return $this->hasMany(ProfilSiswa::class); }
    public function jadwal()       { return $this->hasMany(Jadwal::class); }
    public function kehadiran()    { return $this->hasMany(Kehadiran::class); }
    public function guruMapel()    { return $this->hasMany(GuruMapelKelas::class); }

    public function getJumlahSiswaAttribute(): int
    {
        return $this->siswa()->count();
    }
}
