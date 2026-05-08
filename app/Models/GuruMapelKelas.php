<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class GuruMapelKelas extends Model
{
    protected $table    = 'guru_mapel_kelas';
    protected $fillable = ['guru_id', 'mapel_id', 'kelas_id', 'tahun_ajaran_id'];

    public function guru()        { return $this->belongsTo(User::class, 'guru_id'); }
    public function mapel()       { return $this->belongsTo(MataPelajaran::class, 'mapel_id'); }
    public function kelas()       { return $this->belongsTo(Kelas::class); }
    public function tahunAjaran() { return $this->belongsTo(TahunAjaran::class); }
}
