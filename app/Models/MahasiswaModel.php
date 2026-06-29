<?php

namespace App\Models;

use App\Models\Verifikasi;
use Illuminate\Database\Eloquent\Model;

class MahasiswaModel extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'id_mahasiswa';
    
    protected $fillable = [
        'nim', 
        'nama_mahasiswa', 
        'prodi', 
        'angkatan', 
        'kelas', 
        'gambar'
    ];

    public function verifikasis()
    {
        return $this->hasMany(Verifikasis::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'mahasiswa_id', 'id_mahasiswa');
    }
}