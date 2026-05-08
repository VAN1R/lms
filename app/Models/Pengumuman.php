<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengumuman extends Model
{
    use SoftDeletes;
    protected $table = 'pengumuman';
    protected $fillable = ['dibuat_oleh', 'judul', 'isi', 'prioritas', 'target_role', 'published_at', 'expired_at'];
    protected $casts    = ['published_at' => 'datetime', 'expired_at' => 'datetime'];

    public function pembuat() { return $this->belongsTo(User::class, 'dibuat_oleh'); }
    public function kelas()   { return $this->belongsToMany(Kelas::class, 'pengumuman_kelas'); }
}
