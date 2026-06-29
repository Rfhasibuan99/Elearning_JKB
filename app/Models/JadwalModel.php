<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Verifikasi;

class JadwalModel extends Model
{
    protected $table = 'jadwal';
    protected $primaryKey = 'id_jadwal';
    protected $fillable = [
        'id_matakuliah', 'id_dosen', 'hari', 'jam', 'ruangan', 'prodi'
    ];

    public function matakuliah_relasi()
    {
        return $this->belongsTo(MatakuliahModel::class, 'id_matakuliah', 'id_matakuliah');
    }

    public function dosen_relasi()
    {
        return $this->belongsTo(DosenModel::class, 'id_dosen', 'id_dosen');
    }

    public function verifikasis()
    {
        return $this->hasMany(Verifikasis::class, 'id_jadwal', 'id_jadwal');
    }
}