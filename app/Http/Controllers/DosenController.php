<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DosenModel;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Pengumuman;

class DosenController extends BaseController
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function home()
    {
        $jumlahMahasiswa = DB::table('mahasiswa')->count();
        $jumlahDosen = DB::table('dosen')->count();
        $jumlahKehadiran = DB::table('sesi_kuliah')->count();
        $pengumuman = Pengumuman::where('tanggal', '>=', now()->subDays(3))
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('Dosen.layout.home', compact('jumlahMahasiswa', 'jumlahDosen', 'jumlahKehadiran', 'pengumuman'));
    }

    public function index()
    {
        $dosen = DosenModel::all();
        return view('Dosen.index', compact('dosen'));
    }

    public function detail($id)
    {
        $dosen = DosenModel::findOrFail($id);
        return view('Dosen.detail', compact('dosen'));
    }

    public function profil($id)
    {
        $dosen = DosenModel::where('id_dosen', $id)->firstOrFail();
        return view('Dosen.profil', compact('dosen'));
    }

    public function tambah()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }
        return view('Dosen.tambah');
    }

    public function simpan(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'nidn'        => 'required|unique:dosen,nidn',
            'nama_dosen'  => 'required',
            'matakuliah'  => 'required',
            'gambar'      => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'nidn'          => $request->nidn,
            'nama_dosen'    => $request->nama_dosen,
            'matkuliah'     => $request->matakuliah,
            'dosen_prodi'   => $request->dosen_prodi,
            'dosen_jabatan' => $request->dosen_jabatan,
        ];

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('images/dosen'), $nama_file);
            $data['gambar'] = $nama_file;
        }

        DosenModel::create($data);
        return redirect()->route('Admin.dosen')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function edit($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }
        $dosen = DosenModel::findOrFail($id);
        return view('Admin.edit_dosen', compact('dosen'));
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $dosen = DosenModel::findOrFail($id);

        $request->validate([
            'nidn'        => 'required|unique:dosen,nidn,' . $id . ',id_dosen',
            'nama_dosen'  => 'required',
            'matakuliah'  => 'required',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'nidn'          => $request->nidn,
            'nama_dosen'    => $request->nama_dosen,
            'matkuliah'     => $request->matakuliah,
            'dosen_prodi'   => $request->dosen_prodi,
            'dosen_jabatan' => $request->dosen_jabatan,
        ];

        if ($request->hasFile('gambar')) {
            $pathLama = public_path('images/dosen/' . $dosen->gambar);
            if ($dosen->gambar && file_exists($pathLama)) {
                unlink($pathLama);
            }

            $file = $request->file('gambar');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('images/dosen'), $nama_file);
            $data['gambar'] = $nama_file;
        }

        $dosen->update($data);
        return redirect()->route('Admin.dosen')->with('success', 'Data Berhasil Diperbarui');
    }

    public function hapus($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $dosen = DosenModel::findOrFail($id);
        if ($dosen->gambar && file_exists(public_path('images/dosen/' . $dosen->gambar))) {
            unlink(public_path('images/dosen/' . $dosen->gambar));
        }

        $dosen->delete();
        return redirect()->route('Admin.dosen')->with('success', 'Data Berhasil Dihapus');
    }

    public function jadwal()
    {
        $currentUserId = Auth::id();
        $dosen = DB::table('dosen')->where('user_id', $currentUserId)->first();

        if (!$dosen) {
            return redirect()->back();
        }

        Carbon::setLocale('id');
        $hariIni = Carbon::now()->isoFormat('dddd');

        $jadwalMengajar = DB::table('jadwal')
            ->leftJoin('tugas', 'jadwal.id_jadwal', '=', 'tugas.id_jadwal')
            ->where('jadwal.dosen', $dosen->nama_dosen)
            ->where('jadwal.hari', $hariIni)
            ->select('jadwal.*', 'tugas.id_tugas')
            ->orderBy('jadwal.jam', 'asc')
            ->get();

        $sesiAktif = DB::table('sesi_kuliah')
            ->whereIn('id_jadwal', $jadwalMengajar->pluck('id_jadwal'))
            ->whereDate('tanggal', Carbon::today())
            ->where('status', 'aktif')
            ->pluck('id_jadwal')
            ->toArray();

        return view('Dosen.Jadwal.index', compact('jadwalMengajar', 'dosen', 'sesiAktif', 'hariIni'));
    }

    public function absensiIndex($id)
    {
        $jadwal = DB::table('jadwal')->where('id_jadwal', $id)->first();
        if (!$jadwal) {
            return redirect()->back();
        }

        $mahasiswa = DB::table('mahasiswa')->where('kelas', $jadwal->kelas)->orderBy('nama_mahasiswa', 'asc')->get();
        $sesi = DB::table('sesi_kuliah')->where('id_jadwal', $id)->whereDate('tanggal', Carbon::today())->first();
        $daftarTugas = DB::table('tugas')->where('id_jadwal', $id)->orderBy('created_at', 'desc')->get();

        return view('Dosen.absensi', compact('jadwal', 'mahasiswa', 'sesi', 'daftarTugas'));
    }

    public function simpanAbsenManual(Request $request)
    {
        $request->validate([
            'id_jadwal' => 'required',
            'nim'       => 'required',
            'status'    => 'required|in:hadir,izin,alpa',
        ]);

        $sesi = DB::table('sesi_kuliah')
            ->where('id_jadwal', $request->id_jadwal)
            ->whereDate('tanggal', Carbon::today())
            ->first();

        if (!$sesi) {
            $idSesi = DB::table('sesi_kuliah')->insertGetId([
                'id_jadwal'     => $request->id_jadwal,
                'tanggal'       => Carbon::today(),
                'token_barcode' => 'MANUAL-' . Str::random(12) . '-' . $request->id_jadwal,
                'status'        => 'aktif',
                'created_at'    => now(),
                'updated_at'    => now()
            ]);
        } else {
            $idSesi = $sesi->id_sesi;
        }

        $cekKehadiran = DB::table('kehadiran')
            ->where('id_sesi', $idSesi)
            ->where('nim', $request->nim)
            ->first();

        if ($cekKehadiran) {
            DB::table('kehadiran')->where('id_kehadiran', $cekKehadiran->id_kehadiran)->update([
                'status' => $request->status,
                'updated_at' => now()
            ]);
        } else {
            DB::table('kehadiran')->insert([
                'id_sesi'    => $idSesi,
                'nim'        => $request->nim,
                'status'     => $request->status,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        return redirect()->back()->with('success', 'Status kehadiran berhasil diperbarui secara manual.');
    }

    public function mulaiKuliah($id)
    {
        $cekSesi = DB::table('sesi_kuliah')->where('id_jadwal', $id)->whereDate('tanggal', Carbon::today())->first();
        $tokenBaru = 'ABSEN-' . Str::random(12) . '-' . $id;

        if (!$cekSesi) {
            DB::table('sesi_kuliah')->insert([
                'id_jadwal'     => $id,
                'tanggal'       => Carbon::today(),
                'token_barcode' => $tokenBaru,
                'status'        => 'aktif',
                'created_at'    => now(),
                'updated_at'    => now()
            ]);
        } else {
            DB::table('sesi_kuliah')->where('id_sesi', $cekSesi->id_sesi)->update([
                'status'        => 'aktif',
                'token_barcode' => $cekSesi->token_barcode ?? $tokenBaru,
                'updated_at'    => now()
            ]);
        }

        return redirect()->back()->with('success', 'Sistem absensi kamera (Barcode) berhasil diaktifkan.');
    }

    public function akhiriKuliah($id)
    {
        DB::table('sesi_kuliah')
            ->where('id_jadwal', $id)
            ->whereDate('tanggal', Carbon::today())
            ->update([
                'status' => 'selesai',
                'token_barcode' => null,
                'updated_at' => now()
            ]);

        return redirect()->back()->with('success', 'Perkuliahan selesai, barcode dinonaktifkan.');
    }

    public function simpanTugas(Request $request, $id)
    {
        $jadwal = DB::table('jadwal')->where('id_jadwal', $id)->first();
        if (!$jadwal) {
            return redirect()->back();
        }

        $request->validate([
            'judul_tugas' => 'required|string|max:255',
            'deskripsi'   => 'required',
            'deadline'    => 'required',
        ]);

        DB::table('tugas')->insert([
            'id_jadwal'   => $id,
            'kelas'       => $jadwal->kelas,
            'judul_tugas' => $request->judul_tugas,
            'deskripsi'   => $request->deskripsi,
            'deadline'    => $request->deadline,
            'created_at'  => now(),
            'updated_at'  => now()
        ]);

        return redirect()->back();
    }

    public function simpanTugastanpaId(Request $request)
    {
        $request->validate([
            'id_jadwal'     => 'required',
            'judul_tugas'   => 'required|string|max:255',
            'deskripsi'     => 'required',
            'deadline'      => 'required',
            'file_lampiran' => 'nullable|file|mimes:pdf,docx,zip|max:10240',
        ]);

        $jadwal = DB::table('jadwal')->where('id_jadwal', $request->id_jadwal)->first();
        if (!$jadwal) {
            return redirect()->back()->with('error', 'Jadwal kuliah tidak valid.');
        }

        $data = [
            'id_jadwal'   => $request->id_jadwal,
            'kelas'       => $jadwal->kelas,
            'judul_tugas' => $request->judul_tugas,
            'deskripsi'   => $request->deskripsi,
            'deadline'    => $request->deadline,
            'file'        => null,
            'created_at'  => now(),
            'updated_at'  => now()
        ];

        if ($request->hasFile('file_lampiran')) {
            $file = $request->file('file_lampiran');
            $nama_file = time() . "_" . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . "." . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/tugas'), $nama_file);
            $data['file'] = $nama_file;
        }

        DB::table('tugas')->insert($data);

        return redirect()->route('Dosen.Jadwal.index')->with('success', 'Tugas kuliah berhasil diterbitkan ke mahasiswa.');
    }

    public function cari()
    {
        return view('Admin.dosen');
    }

    public function pengumumanIndex()
    {
        $semuaPengumuman = Pengumuman::where('status', '!=', 'hidden')
            ->orderBy('created_at', 'desc')
            ->get();

        $pengumumanTerbaru = $semuaPengumuman;

        return view('Dosen.Pengumuman.index', compact('semuaPengumuman', 'pengumumanTerbaru'));
    }

    public function tugas()
    {
        $currentUserId = Auth::id();
        $dosen = DB::table('dosen')->where('user_id', $currentUserId)->first();

        if (!$dosen) {
            return redirect()->back()->with('error', 'Data Dosen tidak ditemukan.');
        }

        Carbon::setLocale('id');
        $hariIni = Carbon::now()->isoFormat('dddd');

        $jadwal = DB::table('jadwal')
            ->where('dosen', $dosen->nama_dosen)
            ->where('hari', $hariIni)
            ->get();

        return view('Dosen.tugas', compact('jadwal'));
    }

    public function periksaTugas($id_tugas = null)
{
    if (!$id_tugas) {
        $tugasTerbaru = DB::table('tugas')
            ->orderBy('id_tugas', 'desc')
            ->first();

        $id_tugas = $tugasTerbaru ? $tugasTerbaru->id_tugas : null;
    }

    $tugas = $id_tugas ? DB::table('tugas')->where('id_tugas', $id_tugas)->first() : null;
    
    if ($tugas) {
        $daftarPengumpulan = DB::table('pengumpulan_tugas')
            ->join('mahasiswa', 'pengumpulan_tugas.id_mahasiswa', '=', 'mahasiswa.id_mahasiswa')
            ->where('pengumpulan_tugas.id_tugas', $id_tugas)
            ->select(
                'pengumpulan_tugas.*', 
                'mahasiswa.nim', 
                'mahasiswa.nama_mahasiswa', 
                'mahasiswa.kelas'
            )
            ->orderBy('mahasiswa.nim', 'asc')
            ->get();
    } else {
        $daftarPengumpulan = collect();
    }

    return view('Dosen.periksa_tugas', compact('tugas', 'daftarPengumpulan'));
}

    public function simpanNilaiTugas(Request $request, $id_pengumpulan)
    {
        $request->validate([
            'nilai' => 'required|integer|min:0|max:100',
        ]);

        DB::table('pengumpulan_tugas')
            ->where('id_pengumpulan', $id_pengumpulan)
            ->update([
                'nilai' => $request->nilai,
                'status' => 'Selesai',
                'updated_at' => now()
            ]);

        return redirect()->back()->with('success', 'Nilai mahasiswa berhasil disimpan.');
    }
}
