<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengumuman;
use Illuminate\Support\Facades\Auth;

class PengumumanController extends Controller
{
    public function data_pengumuman()
    {

        $pengumumanTerbaru = Pengumuman::where('tanggal', '>=', now()->subDays(3))
            ->orderBy('tanggal', 'desc')
            ->get();

        $semuaPengumuman = Pengumuman::orderBy('tanggal', 'desc')->get();

        $user = Auth::user();


        if ($user->role === 'mahasiswa') {
            return view('Mahasiswa.Pengumuman.index', compact('pengumumanTerbaru', 'semuaPengumuman'));
        }

        if ($user->role === 'admin') {
            return view('Admin.Pengumuman.index', compact('pengumumanTerbaru', 'semuaPengumuman'));
        }

        if ($user->role === 'dosen') {
            return view('Dosen.Pengumuman.index', compact('pengumumanTerbaru', 'semuaPengumuman'));
        }

        abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
    }
    public function tambah()
    {
        return view('Admin.Pengumuman.tambah');
    }
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
            'status' => 'required',
            'tanggal' => 'required|date',
        ]);

        Pengumuman::create($request->all());

        return redirect()->route('Admin.Pengumuman.index')->with('success', 'Pengumuman berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        return view('Admin.Pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
            'status' => 'required',
            'tanggal' => 'required|date',
        ]);

        $pengumuman = Pengumuman::findOrFail($id);
        $pengumuman->update($request->all());

        return redirect()->route('Admin.Pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }
}
