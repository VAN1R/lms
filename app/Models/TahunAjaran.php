<?php
// ─── app/Models/TahunAjaran.php ──────────────────────────────────────────────
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajaran';
    protected $fillable = ['nama', 'semester', 'tanggal_mulai', 'tanggal_selesai', 'is_aktif'];
    protected $casts = ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date', 'is_aktif' => 'boolean'];

    public function kelas()      { return $this->hasMany(Kelas::class); }
    public function jadwal()     { return $this->hasMany(Jadwal::class); }
    public function materi()     { return $this->hasMany(Materi::class); }
    public function tugas()      { return $this->hasMany(Tugas::class); }
    public function nilaiAkhir() { return $this->hasMany(NilaiAkhir::class); }

    public static function aktif(): self
    {
        return static::where('is_aktif', true)->firstOrFail();
    }

    public function getNamaLengkapAttribute(): string
    {
        return "{$this->nama} — Semester " . ucfirst($this->semester);
    }
}
