<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';
    protected $fillable = ['siswa_id', 'mapel_id', 'kelas_id', 'tahun_ajaran_id', 'guru_id', 'komponen', 'keterangan', 'nilai', 'bobot'];
    protected $casts    = ['nilai' => 'decimal:2'];

    public function siswa()       { return $this->belongsTo(User::class, 'siswa_id'); }
    public function mapel()       { return $this->belongsTo(MataPelajaran::class, 'mapel_id'); }
    public function kelas()       { return $this->belongsTo(Kelas::class); }
    public function guru()        { return $this->belongsTo(User::class, 'guru_id'); }
    public function tahunAjaran() { return $this->belongsTo(TahunAjaran::class); }
}

// ────────────────────────────────────────────────────────────────────────────
// Simpan file ini sebagai: app/Models/NilaiAkhir.php
// ────────────────────────────────────────────────────────────────────────────
