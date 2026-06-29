<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Str;
use App\Models\JadwalModel;
use App\Models\DosenModel;
use App\Models\MatakuliahModel;
use App\Models\MahasiswaModel;
use App\Models\ProdiModel;
use App\Models\Pengumuman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\Dompdf\Facade\Pdf;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;


class AdminController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth'),
            new Middleware('verified'),
        ];
    }

    public function index()
    {
        $jumlahMahasiswa = MahasiswaModel::count();
        $jumlahDosen = DosenModel::count();
        $jumlahProdi = ProdiModel::count();
        $pengumuman = Pengumuman::where('tanggal', '>=', now()->subDays(3))
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('Admin.layout.home', compact('jumlahMahasiswa', 'jumlahDosen', 'jumlahProdi', 'pengumuman'));
    }

    public function jadwal()
    {
        $semuaJadwal = JadwalModel::with(['matakuliah_relasi', 'dosen_relasi'])->get();

        $jadwalMapped = $semuaJadwal->map(function ($item) {
            $item->id = $item->id_jadwal ?? $item->id;
            $item->nama_matkul = $item->matakuliah_relasi->nama_matakuliah ?? $item->matakuliah ?? 'Mata Kuliah';
            $item->kelas = $item->kelas ?? 'N/A';
            $item->pertemuan_ke = $item->pertemuan ?? '0';
            return $item;
        });

        $jadwalKuliahPerKelas = $jadwalMapped->groupBy('kelas');

        return view('Admin.Jadwal.index', compact('jadwalKuliahPerKelas'));
    }

    public function tambahJadwal()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $list_dosen = DosenModel::all();
        $list_matkul = MatakuliahModel::all();

        return view('Admin.Jadwal.tambah', compact('list_dosen', 'list_matkul'));
    }

    public function simpanJadwal(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'hari'          => 'required',
            'jam'           => 'required',
            'id_matakuliah' => 'required',
            'id_dosen'      => 'required',
            'ruangan'       => 'required',
            'kelas'         => 'required',
            'pertemuan'     => 'required|numeric',
            'prodi'         => 'required',
            'sks'           => 'required|numeric',
        ]);

        JadwalModel::create([
            'hari' => $request->hari,
            'jam' => $request->jam,
            'id_matakuliah' => $request->id_matakuliah,
            'id_dosen' => $request->id_dosen,
            'ruangan' => $request->ruangan,
            'kelas' => $request->kelas,
            'pertemuan' => $request->pertemuan,
            'prodi' => $request->prodi,
            'sks' => $request->sks,
        ]);

        return redirect()->route('Admin.Jadwal.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function editJadwal($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $jadwal = JadwalModel::findOrFail($id);
        $jadwal->id = $jadwal->id_jadwal ?? $jadwal->id;
        $list_dosen = DosenModel::all();
        $list_matkul = MatakuliahModel::all();

        return view('Admin.Jadwal.edit', compact('jadwal', 'list_dosen', 'list_matkul'));
    }

    public function updateJadwal(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $jadwal = JadwalModel::findOrFail($id);

        $request->validate([
            'hari'          => 'required',
            'jam'           => 'required',
            'id_matakuliah' => 'required',
            'id_dosen'      => 'required',
            'ruangan'       => 'required',
            'kelas'         => 'required',
            'pertemuan'     => 'required|numeric',
        ]);

        $jadwal->update([
            'hari' => $request->hari,
            'jam' => $request->jam,
            'id_matakuliah' => $request->id_matakuliah,
            'id_dosen' => $request->id_dosen,
            'ruangan' => $request->ruangan,
            'kelas' => $request->kelas,
            'pertemuan' => $request->pertemuan,
        ]);

        return redirect()->route('Admin.Jadwal.index')->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function hapusJadwal($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $jadwal = JadwalModel::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('Admin.Jadwal.index')->with('success', 'Jadwal berhasil dihapus!');
    }

    public function tambahMahasiswa(Request $request)
    {
        $mahasiswa = MahasiswaModel::create([
            'nama_mahasiswa' => $request->input('nama_mahasiswa'),
            'nim' => $request->input('nim'),
            'email' => $request->input('email'),
            'prodi' => $request->input('prodi'),
            'angkatan' => $request->input('angkatan'),
            'kelas' => $request->input('kelas'),
        ]);

        $passwordRandom = Str::random(10);

        User::create([
            'name' => $request->input('nama_mahasiswa'),
            'email' => $request->input('email'),
            'password' => $passwordRandom,
            'role' => 'mahasiswa',
            'status' => 'verify',
            'mahasiswa_id' => $mahasiswa->id_mahasiswa,
        ]);

        return redirect()->route('Admin.mahasiswa')->with('success', 'Mahasiswa berhasil ditambahkan');
    }

    public function tambahDosen(Request $request)
    {
        $request->validate([
            'nama_dosen' => 'required|string|max:255',
            'nidn' => 'required|string|max:255|unique:dosen,nidn',
            'email' => 'required|email|unique:users,email',
            'prodi' => 'required|string|max:255',
        ]);

        $passwordRandom = Str::random(10);
        $user = User::create([
            'name' => $request->input('nama_dosen'),
            'email' => $request->input('email'),
            'password' => $passwordRandom,
            'role' => 'dosen',
            'status' => 'verify',
        ]);

        DosenModel::create([
            'nama_dosen' => $request->input('nama_dosen'),
            'email' => $request->input('email'),
            'prodi' => $request->input('prodi'),
            'user_id' => $user->id,
        ]);

        return redirect()->route('Admin.dosen')->with('success', 'Dosen berhasil ditambahkan');
    }

    public function profil($id)
    {
        $admin = User::findOrFail($id);
        return view('Admin.profil', compact('admin'));
    }

    public function data_mahasiswa()
    {
        $mahasiswa = MahasiswaModel::all();
        return view('Admin.mahasiswa', compact('mahasiswa'));
    }

    public function data_dosen()
    {
        $dosen = DosenModel::all();
        return view('Admin.dosen', compact('dosen'));
    }

    public function detail_mahasiswa($id)
    {
        $mahasiswa = MahasiswaModel::findOrFail($id);
        return view('Admin.data_mahasiswa', compact('mahasiswa'));
    }

    public function detail_dosen($id)
    {
        $dosen = DosenModel::findOrFail($id);
        return view('Admin.detail_dosen', compact('dosen'));
    }

    public function pengumuman()
    {
        $semuaPengumuman = Pengumuman::orderBy('tanggal', 'desc')->get();
        $pengumumanTerbaru = $semuaPengumuman;

        return view('Admin.Pengumuman.index', compact('pengumumanTerbaru', 'semuaPengumuman'));
    }


public function cetakJurnalFilter()
{
    
    $daftar_prodi = DB::table('prodi')
        ->select('id', 'nama_prodi')
        ->orderBy('nama_prodi', 'asc')
        ->get();

    
        
    $daftar_kelas = DB::table('jadwal')
        ->select('kelas')
        ->distinct()
        ->whereNotNull('kelas')
        ->orderBy('kelas', 'asc')
        ->get();

    return view('Admin.cetakJurnal_filter', compact('daftar_prodi', 'daftar_kelas'));
}


public function jurnalKelasMenu(Request $request)
{
    $kelas = $request->get('kelas');
    $prodi = $request->get('prodi'); 
    $tahun_akademik = $request->get('tahun_akademik', '2025/2026');

    if (!$kelas || !$prodi) {
        return redirect()->route('Admin.cetakJurnalFilter')->with('error', 'Silakan pilih Prodi dan Kelas terlebih dahulu.');
    }

    $daftar_matakuliah = DB::table('jadwal')
        ->where('kelas', $kelas)
        ->where('prodi', $prodi)
        ->select('matakuliah', 'dosen', 'sks') 
        ->distinct()
        ->get();

    return view('Admin.jurnal_kelas_menu', compact('kelas', 'prodi', 'daftar_matakuliah', 'tahun_akademik'));
}

public function cetakJurnal(Request $request)
{
    $kelas = $request->get('kelas');
    $matakuliah = $request->get('matakuliah');
    $tahun_akademik = $request->get('tahun_akademik', '2025/2026');

    $jadwal = DB::table('jadwal')
        ->where('kelas', $kelas)
        ->where('matakuliah', $matakuliah)
        ->first();

    if (!$jadwal) {
        return redirect()->route('Admin.jurnalKelasMenu', ['kelas' => $kelas])
            ->with('error', 'Data jadwal tidak ditemukan.');
    }

    $daftarMahasiswa = DB::table('mahasiswa')
        ->where('kelas', $kelas)
        ->orderBy('nim', 'asc')
        ->get();

    $listNim = $daftarMahasiswa->pluck('nim')->toArray();
    $kehadiran = []; 
    
    if (!empty($listNim)) {
        $kehadiranRaw = DB::table('kehadiran')
            ->whereIn('nim', $listNim)
            ->get();

        foreach ($kehadiranRaw as $k) {
            $kehadiran[$k->nim][$k->id_sesi] = $k->status;
        }
    }

    $ketuaJurusan = [
        'nama' => 'Dwi Novia Prasetyanti, S.Kom., M.Cs.',
        'nip'  => '197911192021212009'
    ];

    return view('Admin.cetakJurnal', compact('jadwal', 'daftarMahasiswa', 'kehadiran', 'kelas', 'tahun_akademik', 'ketuaJurusan'));
}

    // =============================================
    // BUAT AKUN — REGISTRASI OLEH ADMIN
    // =============================================

    /**
     * Buat akun User untuk Mahasiswa yang sudah terdaftar
     */
    public function buatAkunMahasiswa(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $mahasiswa = MahasiswaModel::findOrFail($id);

        // Cek apakah sudah punya user
        $existingUser = \App\Models\User::where('mahasiswa_id', $mahasiswa->id_mahasiswa)->first();
        if ($existingUser) {
            return back()->with('error', 'Mahasiswa ' . $mahasiswa->nama_mahasiswa . ' sudah memiliki akun.');
        }

        // Validasi email
        $request->validate([
            'email' => 'required|email|unique:users,email',
        ], [
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
        ]);

        // Password default = NIM mahasiswa
        $password = $mahasiswa->nim;

        \App\Models\User::create([
            'name'         => $mahasiswa->nama_mahasiswa,
            'email'        => $request->email,
            'password'     => \Illuminate\Support\Facades\Hash::make($password),
            'role'         => 'mahasiswa',
            'status'       => 'active',
            'mahasiswa_id' => $mahasiswa->id_mahasiswa,
        ]);

        return back()->with('success', 'Akun berhasil dibuat untuk ' . $mahasiswa->nama_mahasiswa . '. Password default: NIM (' . $password . ').');
    }

    /**
     * Buat akun User untuk Dosen yang sudah terdaftar
     */
    public function buatAkunDosen(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $dosen = DosenModel::findOrFail($id);

        // Cek apakah sudah punya user
        $existingUser = \App\Models\User::where('dosen_id', $dosen->id_dosen)->first();
        if ($existingUser) {
            return back()->with('error', 'Dosen ' . $dosen->nama_dosen . ' sudah memiliki akun.');
        }

        // Validasi email
        $request->validate([
            'email' => 'required|email|unique:users,email',
        ], [
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
        ]);

        // Password default = NIDN dosen
        $password = $dosen->nidn;

        \App\Models\User::create([
            'name'     => $dosen->nama_dosen,
            'email'    => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($password),
            'role'     => 'dosen',
            'status'   => 'active',
            'dosen_id' => $dosen->id_dosen,
        ]);

        return back()->with('success', 'Akun berhasil dibuat untuk ' . $dosen->nama_dosen . '. Password default: NIDN (' . $password . ').');
    }
}