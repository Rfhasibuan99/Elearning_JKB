<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MatakuliahModel;

class DosenModel extends Model
{
    protected $table = 'dosen';
    protected $primaryKey = 'id_dosen';
    public $timestamps = false;
    protected $fillable = [
        'user_id',
        'nidn',
        'nama_dosen',
        'matakuliah',
        'dosen_prodi',
        'dosen_jabatan',
        'gambar'
    ];

    // public function user()
    // {
    //     return $this->belongsTo(User::class, 'user_id', 'id');
    // }

    public function matakuliah_relasi()
    {
        return $this->hasMany(MatakuliahModel::class, 'id_dosen', 'id_dosen');
    }

    public function jadwal()
    {
        return $this->hasMany(JadwalModel::class, 'id_dosen', 'id_dosen');
    }
    public function user_relasi()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
