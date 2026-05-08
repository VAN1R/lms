<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    protected $table = 'kehadiran';
    protected $fillable = ['siswa_id', 'kelas_id', 'mapel_id', 'jadwal_id', 'dicatat_oleh', 'tanggal', 'status', 'keterangan'];
    protected $casts    = ['tanggal' => 'date'];

    public function siswa()       { return $this->belongsTo(User::class, 'siswa_id'); }
    public function kelas()       { return $this->belongsTo(Kelas::class); }
    public function mapel()       { return $this->belongsTo(MataPelajaran::class, 'mapel_id'); }
    public function dicatatOleh() { return $this->belongsTo(User::class, 'dicatat_oleh'); }
}
