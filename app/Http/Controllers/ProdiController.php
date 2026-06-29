<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ProdiModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdiController extends Controller
{
    public function index()
    {
        $prodis = ProdiModel::all();
        return view('prodi.index', compact('prodis'));
    }

    public function tambah()
    {
        return view('prodi.create');
    }
    public function save(Request $request)
    {
        $request->validate([
            'nama_prodi' => 'required|string|max:255',
            'jenjang'    => 'required',
            'deskripsi'  => 'required',
            'logo'       => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('prodi_logos', 'public');
        }

        ProdiModel::create([
            'nama_prodi' => $request->nama_prodi,
            'jenjang'    => $request->jenjang,
            'deskripsi'  => $request->deskripsi,
            'logo'       => $logoPath,
        ]);

        return redirect()->back()->with('success', 'Program Studi berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $prodi = ProdiModel::findOrFail($id);

        $request->validate([
            'nama_prodi' => 'required|string|max:255',
            'jenjang'    => 'required',
            'deskripsi'  => 'required',
            'logo'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'nama_prodi' => $request->nama_prodi,
            'jenjang'    => $request->jenjang,
            'deskripsi'  => $request->deskripsi,
        ];

        if ($request->hasFile('logo')) {
            if ($prodi->logo) {
                Storage::disk('public')->delete($prodi->logo);
            }
            $data['logo'] = $request->file('logo')->store('prodi_logos', 'public');
        }

        $prodi->update($data);

        return redirect()->back()->with('success', 'Data Prodi berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $prodi = ProdiModel::findOrFail($id);

        if ($prodi->logo) {
            Storage::disk('public')->delete($prodi->logo);
        }

        $prodi->delete();

        return redirect()->back()->with('success', 'Program Studi telah dihapus.');
    }
}