<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $user->load(['mahasiswa', 'dosen', ]);

        return view('Admin.profil', compact('user'));
    }
    public function updatePassword(Request $request)
{
    $request->validate([
        'password' => 'required|min:8|confirmed',
    ]);

    /** @var User $user */
    $user = Auth::user();
    $user->password = Hash::make($request->password);
    
    if ($user->status === 'verify') {
        $user->status = 'active';
    }

    $user->save();

    return back()->with('success', 'Password berhasil diperbarui dan akun kini aktif!');
}
}
