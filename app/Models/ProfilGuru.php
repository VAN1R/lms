<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ProfilGuru extends Model
{
    protected $table    = 'profil_guru';
    protected $fillable = ['user_id', 'nip', 'no_hp', 'tanggal_lahir', 'alamat'];
    protected $casts    = ['tanggal_lahir' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
}
