<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'status',
        'password',
        'gambar',
        'mahasiswa_id',
        'dosen_id',
        'admin_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

public function mahasiswa() {
    return $this->hasOne(MahasiswaModel::class, 'user_id', 'id');
}

    public function dosen()
    {
        return $this->belongsTo(DosenModel::class, 'dosen_id', 'id_dosen');
    }

    public function verifikasi()
    {
        return $this->hasMany(Verifikasis::class, 'user_id', 'id');
    }
}