<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';
    protected $fillable = ['kelas_id', 'mapel_id', 'guru_id', 'tahun_ajaran_id', 'hari', 'jam_mulai', 'jam_selesai', 'jam_ke', 'ruangan'];
    protected $casts    = ['jam_mulai' => 'datetime:H:i', 'jam_selesai' => 'datetime:H:i'];

    public function kelas()       { return $this->belongsTo(Kelas::class); }
    public function mapel()       { return $this->belongsTo(MataPelajaran::class, 'mapel_id'); }
    public function guru()        { return $this->belongsTo(User::class, 'guru_id'); }
    public function tahunAjaran() { return $this->belongsTo(TahunAjaran::class); }
}
