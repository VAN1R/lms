<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MateriProgress extends Model
{
    protected $table    = 'materi_progress';
    protected $fillable = ['materi_id','siswa_id','dibaca_at','durasi_detik'];
    protected $casts    = ['dibaca_at' => 'datetime'];

    public function materi() { return $this->belongsTo(Materi::class); }
    public function siswa()  { return $this->belongsTo(User::class, 'siswa_id'); }
}
