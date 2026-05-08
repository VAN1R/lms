<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Materi extends Model
{
    use SoftDeletes;

    protected $table = 'materi';
    protected $fillable = ['guru_id','mapel_id','tahun_ajaran_id','judul','deskripsi','urutan','status','published_at'];
    protected $casts    = ['published_at' => 'datetime'];

    public function guru()        { return $this->belongsTo(User::class, 'guru_id'); }
    public function mapel()       { return $this->belongsTo(MataPelajaran::class, 'mapel_id'); }
    public function tahunAjaran() { return $this->belongsTo(TahunAjaran::class); }
    public function files()       { return $this->hasMany(MateriFile::class); }
    public function kelas()       { return $this->belongsToMany(Kelas::class, 'materi_kelas'); }
    public function progress()    { return $this->hasMany(MateriProgress::class); }
}

// ────────────────────────────────────────────────────────────
// Save as: app/Models/MateriFile.php
// ────────────────────────────────────────────────────────────
