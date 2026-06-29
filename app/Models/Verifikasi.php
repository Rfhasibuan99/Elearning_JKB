<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Verifikasis extends Model
{
    protected $table = 'verifikasis';
    protected $fillable = [
        'user_id', 'id_mahasiswa', 'id_jadwal', 'status', 'keterangan', 'tanggal'
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(MahasiswaModel::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalModel::class, 'id_jadwal', 'id_jadwal');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}