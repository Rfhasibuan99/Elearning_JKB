<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class izin_mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'izin_mahasiswa';

    protected $fillable = [
        'id_jadwal',
        'nama',
        'npm',
        'kelas',
        'prodi',
        'file_izin',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(MahasiswaModel::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalModel::class, 'id_jadwal', 'id_jadwal');
    }
}
