<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdiModel extends Model
{
    protected $table = 'prodi';
    protected $fillable = ['nama_prodi', 'jenjang', 'deskripsi', 'logo'];
    protected $Timestamps = false;
    
}
