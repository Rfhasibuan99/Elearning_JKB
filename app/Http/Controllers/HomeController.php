<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DosenModel;
use App\Models\Mahasiswa;
use App\Models\MahasiswaModel;
use App\Models\Verifikasis;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(){
        $jumlahDosen = DosenModel::count();
        $jumlahMahasiswa = MahasiswaModel::count();
        
    if (!Auth::check()) {
            return redirect()->route('login'); 
        }
        $user = Auth::user();

        if ($user->role == 'admin') {
            return view('Admin.layout.home', compact('jumlahDosen', 'jumlahMahasiswa')); 
        } elseif ($user->role == 'dosen') {
            return view('Dosen.layout.home', compact('jumlahDosen', 'jumlahMahasiswa')); 
        } else if ($user->role == 'mahasiswa') {
            return view('Mahasiswa.layout.home', compact('jumlahDosen', 'jumlahMahasiswa')); 
        }

    }
}
