<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table    = 'mata_pelajaran';
    protected $fillable = ['nama', 'kode', 'warna', 'kkm', 'is_aktif'];
    protected $casts    = ['is_aktif' => 'boolean'];

    public function guruMapelKelas() { return $this->hasMany(GuruMapelKelas::class, 'mapel_id'); }
    public function jadwal()         { return $this->hasMany(Jadwal::class, 'mapel_id'); }
    public function materi()         { return $this->hasMany(Materi::class, 'mapel_id'); }
    public function tugas()          { return $this->hasMany(Tugas::class, 'mapel_id'); }
    public function nilai()          { return $this->hasMany(Nilai::class, 'mapel_id'); }
    public function kehadiran()      { return $this->hasMany(Kehadiran::class, 'mapel_id'); }
}
