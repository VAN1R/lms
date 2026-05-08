<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PengumpulanTugas extends Model
{
    protected $table    = 'pengumpulan_tugas';
    protected $fillable = ['tugas_id','siswa_id','file_path','catatan_siswa','dikumpulkan_at','terlambat','nilai','feedback_guru','dinilai_oleh','dinilai_at','status'];
    protected $casts    = ['dikumpulkan_at' => 'datetime', 'dinilai_at' => 'datetime', 'terlambat' => 'boolean'];

    public function tugas()  { return $this->belongsTo(Tugas::class); }
    public function siswa()  { return $this->belongsTo(User::class, 'siswa_id'); }
    public function penilai(){ return $this->belongsTo(User::class, 'dinilai_oleh'); }
}
