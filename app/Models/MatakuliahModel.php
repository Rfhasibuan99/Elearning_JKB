<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatakuliahModel extends Model
{
    protected $table = 'matakuliah';
    protected $primaryKey = 'id_matakuliah';
    protected $fillable = [
        'id_dosen', 'nama_matakuliah', 'kode_matakuliah', 'sks', 'prodi'
    ];

    public function dosen_relasi()
    {
        return $this->belongsTo(DosenModel::class, 'id_dosen', 'id_dosen');
    }

    public function jadwal()
    {
        return $this->hasMany(JadwalModel::class, 'id_matakuliah', 'id_matakuliah');
    }
}