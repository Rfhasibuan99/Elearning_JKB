<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalModel;
use App\Models\DosenModel;
use App\Models\MatakuliahModel;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JadwalController extends BaseController
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index()
    {
        Carbon::setLocale('id');
        $hariIni = Carbon::now()->translatedFormat('l');

        $semuaJadwal = JadwalModel::with(['matakuliah_relasi', 'dosen_relasi'])
            ->where('hari', $hariIni)
            ->get();

        $jadwalFormatted = $semuaJadwal->map(function ($item) {
            $item->nama_matkul = $item->matakuliah_relasi->nama_matakuliah ?? $item->matakuliah ?? 'Mata Kuliah';
            $item->nama_dosen = $item->dosen_relasi->nama_dosen ?? $item->dosen ?? 'Dosen';

            $waktu = explode(' - ', $item->jam);
            $item->jam_mulai_raw = isset($waktu[0]) ? str_replace(':', '.', trim($waktu[0])) : '00.00';
            $item->jam_selesai_raw = isset($waktu[1]) ? str_replace(':', '.', trim($waktu[1])) : '00.00';

            $item->kelas = $item->kelas ?? 'N/A';
            $item->pertemuan_ke = $item->pertemuan ?? '0';
            $item->sks = $item->sks ?? $item->matakuliah_relasi->sks ?? '0';

            return $item;
        });

        $jadwalKuliah = $jadwalFormatted->groupBy(function ($item) {
            return $item->nama_matkul . '-' . $item->kelas;
        })->map(function ($group) {
            $master = $group->first();
            $master->id = $master->id ?? $master->id_jadwal;

            $jamMulaiTerawal = $group->pluck('jam_mulai_raw')->sort()->first();
            $jamSelesaiTerakhir = $group->pluck('jam_selesai_raw')->sort()->last();

            $master->jam_mulai = $jamMulaiTerawal;
            $master->jam_selesai = $jamSelesaiTerakhir;

            return $master;
        })->values();

        return view('Mahasiswa.jadwal', compact('jadwalKuliah', 'hariIni'));
    }

    public function adminIndex()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $jadwalKuliah = JadwalModel::with(['matakuliah_relasi', 'dosen_relasi'])->get();
        return view('Admin.Jadwal.index', compact('jadwalKuliah'));
    }

    public function detailJadwal($id)
    {
        Carbon::setLocale('id');
        $jadwal = JadwalModel::with(['matakuliah_relasi', 'dosen_relasi'])->findOrFail($id);

        $waktu = explode(' - ', $jadwal->jam);
        $jam_mulai = isset($waktu[0]) ? str_replace(':', '.', trim($waktu[0])) : '00.00';
        $jam_selesai = isset($waktu[1]) ? str_replace(':', '.', trim($waktu[1])) : '00.00';
        $jadwal->waktu_formatted = $jam_mulai . ' - ' . $jam_selesai . ' WIB';

        $jadwal->nama_matkul = $jadwal->matakuliah_relasi->nama_matakuliah ?? $jadwal->matakuliah ?? 'Mata Kuliah';
        $jadwal->nama_dosen = $jadwal->dosen_relasi->nama_dosen ?? $jadwal->dosen ?? 'Dosen';
        $jadwal->pertemuan_ke = $jadwal->pertemuan ?? '0';

        return view('Mahasiswa.detail_jadwal', compact('jadwal'));
    }

    public function formIzin($id)
    {
        $jadwal = JadwalModel::with(['matakuliah_relasi'])->findOrFail($id);
        $jadwal->nama_matkul = $jadwal->matakuliah_relasi->nama_matakuliah ?? $jadwal->matakuliah ?? 'Mata Kuliah';

        return view('Mahasiswa.form_izin', compact('jadwal'));
    }

    public function simpanIzin(Request $request, $id)
    {
        $request->validate([
            'nama'      => 'required|string|max:150',
            'npm'       => 'required|string|max:50',
            'kelas'     => 'required|string|max:20',
            'prodi'     => 'required|string|max:100',
            'file_izin' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'file_izin.mimes' => 'Format file harus berupa PDF, JPG, JPEG, atau PNG.',
            'file_izin.max'   => 'Ukuran file maksimal adalah 2MB.'
        ]);

        $namaFile = null;
        if ($request->hasFile('file_izin')) {
            $file = $request->file('file_izin');
            $namaFile = 'izin_' . $request->npm . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/berkas_izin'), $namaFile);
        }

        DB::table('izin_mahasiswa')->insert([
            'id_jadwal'  => $id,
            'nama'       => $request->nama,
            'npm'        => $request->npm,
            'kelas'      => $request->kelas,
            'prodi'      => $request->prodi,
            'file_izin'  => $namaFile,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('Mahasiswa.detail_jadwal', $id)->with('success', 'Permohonan izin berhasil dikirim!');
    }

    public function tambah()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $list_dosen = DosenModel::all();
        $list_matkul = MatakuliahModel::all();

        return view('Jadwal.tambah', compact('list_dosen', 'list_matkul'));
    }

    public function simpan(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'hari'          => 'required',
            'jam'           => 'required',
            'id_matakuliah' => 'required|exists:matakuliah,id_matakuliah',
            'id_dosen'      => 'required|exists:dosen,id_dosen',
            'ruangan'       => 'required',
            'prodi'         => 'required',
            'sks'           => 'required|numeric',
        ]);

        JadwalModel::create($request->all());

        return redirect()->route('Admin.Jadwal.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function edit($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $jadwal = JadwalModel::findOrFail($id);
        $list_dosen = DosenModel::all();
        $list_matkul = MatakuliahModel::all();

        return view('Jadwal.edit', compact('jadwal', 'list_dosen', 'list_matkul'));
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $jadwal = JadwalModel::findOrFail($id);

        $request->validate([
            'hari'          => 'required',
            'jam'           => 'required',
            'id_matakuliah' => 'required|exists:matakuliah,id_matakuliah',
            'id_dosen'      => 'required|exists:dosen,id_dosen',
            'ruangan'       => 'required',
            'prodi'         => 'required',
            'sks'           => 'required|numeric',
        ]);

        $jadwal->update($request->all());

        return redirect()->route('Admin.Jadwal.index')->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function hapus($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $jadwal = JadwalModel::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('Admin.Jadwal.index')->with('success', 'Jadwal berhasil dihapus!');
    }
}