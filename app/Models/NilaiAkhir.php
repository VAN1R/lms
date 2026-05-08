<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class NilaiAkhir extends Model
{
    protected $table    = 'nilai_akhir';
    protected $fillable = ['siswa_id', 'mapel_id', 'kelas_id', 'tahun_ajaran_id', 'nilai_harian', 'nilai_uts', 'nilai_uas', 'nilai_akhir', 'predikat', 'catatan_guru'];

    public function siswa()       { return $this->belongsTo(User::class, 'siswa_id'); }
    public function mapel()       { return $this->belongsTo(MataPelajaran::class, 'mapel_id'); }
    public function kelas()       { return $this->belongsTo(Kelas::class); }
    public function tahunAjaran() { return $this->belongsTo(TahunAjaran::class); }

    public static function hitungPredikat(float $nilai): string
    {
        return match(true) {
            $nilai >= 90 => 'A',
            $nilai >= 80 => 'B',
            $nilai >= 70 => 'C',
            $nilai >= 60 => 'D',
            default      => 'E',
        };
    }
}
