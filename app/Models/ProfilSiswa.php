<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ProfilSiswa extends Model
{
    protected $table    = 'profil_siswa';
    protected $fillable = ['user_id', 'nis', 'nisn', 'kelas_id', 'no_hp', 'tanggal_lahir', 'alamat', 'nama_ortu', 'no_hp_ortu'];
    protected $casts    = ['tanggal_lahir' => 'date'];

    public function user()  { return $this->belongsTo(User::class); }
    public function kelas() { return $this->belongsTo(Kelas::class); }
}
