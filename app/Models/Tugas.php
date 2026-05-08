<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tugas extends Model
{
    use SoftDeletes;

    protected $table = 'tugas';
    protected $fillable = ['guru_id','mapel_id','tahun_ajaran_id','judul','deskripsi','tipe','deadline','nilai_maks','status'];
    protected $casts    = ['deadline' => 'datetime'];

    public function guru()        { return $this->belongsTo(User::class, 'guru_id'); }
    public function mapel()       { return $this->belongsTo(MataPelajaran::class, 'mapel_id'); }
    public function tahunAjaran() { return $this->belongsTo(TahunAjaran::class); }
    public function kelasTarget() { return $this->hasMany(TugasKelas::class); }
    public function pengumpulan() { return $this->hasMany(PengumpulanTugas::class); }
}
