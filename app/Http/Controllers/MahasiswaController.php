<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MahasiswaModel;
use App\Models\DosenModel;
use App\Models\izin_mahasiswa;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\ProdiModel;
use App\Models\Pengumuman;
use Illuminate\Support\Str;

class MahasiswaController extends Controller
{
    public function index()
    {
        $jumlahMahasiswa = MahasiswaModel::count();
        $jumlahDosen = DosenModel::count();
        $jumlahProdi = ProdiModel::count();
        $pengumuman = Pengumuman::where('tanggal', '>=', now()->subDays(3))
            ->orderBy('tanggal', 'desc')
            ->get();

        $user = Auth::user();
        $mahasiswa = $user ? MahasiswaModel::where('user_id', $user->id)->first() : null;

        $tugasAktif = [];
        if ($mahasiswa) {
            $tugasAktif = DB::table('tugas')
                ->join('jadwal', 'tugas.id_jadwal', '=', 'jadwal.id_jadwal')
                ->leftJoin('pengumpulan_tugas', function ($join) use ($mahasiswa) {
                    $join->on('tugas.id_tugas', '=', 'pengumpulan_tugas.id_tugas')
                        ->where('pengumpulan_tugas.id_mahasiswa', '=', $mahasiswa->id_mahasiswa);
                })
                ->where('jadwal.kelas', $mahasiswa->kelas)
                ->select('tugas.*', 'jadwal.matakuliah', 'pengumpulan_tugas.status', 'pengumpulan_tugas.nilai', 'pengumpulan_tugas.tanggal_kirim')
                ->orderBy('tugas.deadline', 'asc')
                ->take(3)
                ->get();
        }

        return view('Mahasiswa.layout.home', compact('jumlahMahasiswa', 'jumlahDosen', 'jumlahProdi', 'pengumuman', 'tugasAktif'));
    }

    public function data_mahasiswa()
    {
        return view('Admin.mahasiswa');
    }

    public function detail_data(Request $request)
    {
        $prodi = $request->query('prodi');
        $angkatan = $request->query('angkatan');

        $dataPerKelas = MahasiswaModel::where('prodi', $prodi)
            ->where('angkatan', $angkatan)
            ->get()
            ->groupBy('kelas');

        return view('Admin.data_mahasiswa', compact('dataPerKelas', 'prodi', 'angkatan'));
    }

    public function tambah()
    {
        return view('Mahasiswa.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswa,nim',
            'nama_mahasiswa' => 'required',
            'prodi' => 'required',
            'kelas' => 'required',
            'angkatan' => 'required',
            'email' => 'required|email|unique:mahasiswa,email',
        ]);

        MahasiswaModel::create($request->all());

        return redirect()->back()->with('success', 'Mahasiswa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $mhs = MahasiswaModel::where('id_mahasiswa', $id)->firstOrFail();
        return view('Mahasiswa.edit', [
            'mahasiswa' => $mhs
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswa,nim,' . $id . ',id_mahasiswa',
            'nama_mahasiswa' => 'required',
            'prodi' => 'required',
            'kelas' => 'required',
            'angkatan' => 'required',
            'email' => 'required|email|unique:mahasiswa,email,' . $id . ',id_mahasiswa',
        ]);

        $mhs = MahasiswaModel::where('id_mahasiswa', $id)->firstOrFail();
        $mhs->update($request->all());

        return redirect()->route('Mahasiswa.data', [
            'prodi' => $mhs->prodi,
            'angkatan' => $mhs->angkatan
        ])->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $mhs = MahasiswaModel::where('id_mahasiswa', $id)->firstOrFail();
        $mhs->delete();

        return redirect()->back()->with('success', 'Mahasiswa berhasil dihapus!');
    }

    public function dosen()
    {
        $dosen = DosenModel::all();
        return view('Mahasiswa.dosen', compact('dosen'));
    }

    public function detail_dosen($id)
    {
        $dosen = DosenModel::where('id_dosen', $id)->firstOrFail();
        return view('Mahasiswa.detail_dosen', compact('dosen'));
    }

    public function pengumuman()
    {
        $pengumumanTerbaru = Pengumuman::where('status', '!=', 'hidden')
            ->where(function($query) {
                $query->where('tanggal', '>=', now()->subDays(3))
                      ->orWhere('created_at', '>=', now()->subDays(3));
            })
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $semuaPengumuman = Pengumuman::where('status', '!=', 'hidden')
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('Mahasiswa.Pengumuman.index', compact('pengumumanTerbaru', 'semuaPengumuman'));
    }

    public function jadwal()
    {
        $user = Auth::user();
        $mahasiswa = $user ? MahasiswaModel::where('user_id', $user->id)->first() : null;

        if (!$mahasiswa) {
            return redirect()->back()->with('error', 'Data akademik mahasiswa tidak ditemukan.');
        }

        $semuaJadwal = DB::table('jadwal')
            ->where('kelas', $mahasiswa->kelas)
            ->get();

        $jadwalKuliah = $semuaJadwal->map(function ($item) {
            $hariBersih = isset($item->hari) ? strtolower(trim($item->hari)) : 'senin';

            return (object)[
                'id' => $item->id_jadwal ?? null,
                'nama_matkul' => $item->matakuliah ?? $item->nama_matkul ?? null,
                'kelas' => $item->kelas ?? null,
                'jam' => $item->jam ?? null,
                'nama_dosen' => $item->dosen ?? $item->nama_dosen ?? null,
                'sks' => $item->sks ?? null,
                'ruangan' => $item->ruangan ?? null,
                'hari' => $hariBersih,
                'pertemuan_ke' => $item->pertemuan_ke ?? $item->pertemuan ?? 1,
                'jam_mulai' => null,
                'jam_selesai' => null,
            ];
        });

        $kelasMahasiswa = $mahasiswa->kelas;

        return view('Mahasiswa.jadwal', compact('jadwalKuliah', 'kelasMahasiswa'));
    }

    public function detail_jadwal($id)
    {
        $jadwal = DB::table('jadwal')->where('id_jadwal', $id)->first();

        if (!$jadwal) {
            return redirect()->back()->with('error', 'Detail jadwal kuliah tidak ditemukan.');
        }

        $jadwal->id = $jadwal->id_jadwal;
        $jadwal->nama_matkul = $jadwal->matakuliah ?? $jadwal->nama_matkul ?? null;
        $jadwal->nama_dosen = $jadwal->dosen ?? $jadwal->nama_dosen ?? null;
        $jadwal->pertemuan_ke = $jadwal->pertemuan_ke ?? $jadwal->pertemuan ?? 1;
        $jadwal->waktu_formatted = ($jadwal->hari ?? '') . ', ' . ($jadwal->jam ?? '') . ' WIB';

        return view('Mahasiswa.detail_jadwal', compact('jadwal'));
    }

    public function form_izin($id)
    {
        $jadwal = DB::table('jadwal')->where('id_jadwal', $id)->first();

        if (!$jadwal) {
            return redirect()->back()->with('error', 'Jadwal kuliah tidak ditemukan.');
        }

        $jadwal->id = $jadwal->id_jadwal;
        $jadwal->nama_matkul = $jadwal->matakuliah ?? $jadwal->nama_matkul ?? null;

        return view('Mahasiswa.form_izin', compact('jadwal'));
    }

    public function ajukanIzin(Request $request, $id)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'npm'       => 'required|string|max:50',
            'kelas'     => 'required|string|max:50',
            'prodi'     => 'required|string|max:255',
            'file_izin' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $jadwal = DB::table('jadwal')->where('id_jadwal', $id)->first();

        if (!$jadwal) {
            return redirect()->back()->with('error', 'Jadwal kuliah tidak valid.');
        }

        $namaFile = null;
        if ($request->hasFile('file_izin')) {
            $file = $request->file('file_izin');
            $namaFile = 'izin_' . $request->npm . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/izin'), $namaFile);
        }

        izin_mahasiswa::create([
            'id_jadwal' => $id,
            'nama'      => $request->nama,
            'npm'       => $request->npm,
            'kelas'     => $request->kelas,
            'prodi'     => $request->prodi,
            'file_izin' => $namaFile,
        ]);

        return redirect()->route('Mahasiswa.jadwal')->with('success', 'Permohonan izin Anda berhasil dikirim!');
    }

    public function absensi()
    {
        return view('Mahasiswa.absensi');
    }

    public function profil()
    {
        $user = Auth::user();
        $mahasiswa = $user ? MahasiswaModel::where('user_id', $user->id)->first() : null;

        return view('Mahasiswa.profil', compact('mahasiswa', 'user'));
    }

    public function editProfil()
    {
        $user = Auth::user();
        $mahasiswa = $user ? MahasiswaModel::where('user_id', $user->id)->first() : null;

        if (!$mahasiswa) {
            return redirect()->back()->with('error', 'Data profil tidak ditemukan.');
        }

        return view('Mahasiswa.edit_profil', compact('mahasiswa'));
    }

    public function updateProfil(Request $request)
    {
        $user = \App\Models\User::find(Auth::id());

        if (!$user) {
            return redirect()->back()->with('error', 'Sesi login tidak valid.');
        }

        $request->validate([
            'nama_mahasiswa' => 'required|string|max:255',
            'nim'            => 'required|string|max:50',
            'prodi'          => 'required|string|max:255',
            'kelas'          => 'required|string|max:50',
            'angkatan'       => 'required|integer',
            'gambar'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password'       => 'nullable|min:6',
        ]);

        $mahasiswa = MahasiswaModel::where('user_id', $user->id)->first();
        if ($mahasiswa) {
            $mahasiswa->update([
                'nama_mahasiswa' => $request->nama_mahasiswa,
                'nim'            => $request->nim,
                'prodi'          => $request->prodi,
                'kelas'          => $request->kelas,
                'angkatan'       => $request->angkatan,
            ]);
        }

        if ($request->hasFile('gambar')) {
            if ($user->gambar && $user->gambar != 'default.png' && file_exists(public_path('uploads/mahasiswa/' . $user->gambar))) {
                @unlink(public_path('uploads/mahasiswa/' . $user->gambar));
            }

            $file = $request->file('gambar');
            $nama_gambar = time() . '_' . Str::slug($request->nama_mahasiswa) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/mahasiswa'), $nama_gambar);

            $user->gambar = $nama_gambar;
        }

        $user->name = $request->nama_mahasiswa;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return redirect()->route('Mahasiswa.profil')->with('success', 'Profil berhasil diperbarui!');
    }

    public function scanAbsensi(Request $request)
    {
        $request->validate([
            'qr_code'   => 'required',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $user = Auth::user();
        $mahasiswa = $user ? MahasiswaModel::where('user_id', $user->id)->first() : null;

        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data mahasiswa tidak ditemukan.'
            ], 404);
        }

        $tokenParts = explode('_', $request->qr_code);
        if (count($tokenParts) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Format QR Code Absensi tidak valid!'
            ], 400);
        }

        $id_jadwal = $tokenParts[0];
        $id_sesi = $tokenParts[1];

        $jadwal = DB::table('jadwal')->where('id_jadwal', $id_jadwal)->first();
        if (!$jadwal) {
            return response()->json([
                'success' => false,
                'message' => 'Jadwal kuliah untuk absensi ini tidak ditemukan!'
            ], 404);
        }

        if ($jadwal->kelas !== $mahasiswa->kelas) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal Absen! QR Code ini bukan untuk kelas Anda.'
            ], 403);
        }

        $pncLat = -7.725175;
        $pncLng = 109.019154;
        $radiusMaksimal = 150;

        $userLat = $request->latitude;
        $userLng = $request->longitude;

        $earthRadius = 6371000;

        $latDelta = deg2rad($userLat - $pncLat);
        $lonDelta = deg2rad($userLng - $pncLng);

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
            cos(deg2rad($pncLat)) * cos(deg2rad($userLat)) *
            sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $jarakMhs = $earthRadius * $c;

        if ($jarakMhs > $radiusMaksimal) {
            return response()->json([
                'success' => false,
                'message' => 'Absensi Gagal! Anda berada di luar area Politeknik Negeri Cilacap (Jarak Anda: ' . round($jarakMhs) . ' meter).'
            ], 403);
        }

        $absensiExist = DB::table('kehadiran')
            ->where('id_sesi', $id_sesi)
            ->where('nim', $mahasiswa->nim)
            ->first();

        if ($absensiExist) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absensi pada sesi kuliah ini!'
            ], 400);
        }

        DB::table('kehadiran')->insert([
            'id_sesi' => $id_sesi,
            'nim' => $mahasiswa->nim,
            'status' => 'Hadir',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil direkam di lokasi kampus!',
            'mahasiswa' => [
                'nama_mahasiswa' => $mahasiswa->nama_mahasiswa,
                'nim' => $mahasiswa->nim
            ]
        ]);
    }

    public function tugas()
    {
        $user = Auth::user();
        $mahasiswa = $user ? MahasiswaModel::where('user_id', $user->id)->first() : null;

        if (!$mahasiswa) {
            return redirect()->back()->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $daftarTugas = DB::table('tugas')
            ->join('jadwal', 'tugas.id_jadwal', '=', 'jadwal.id_jadwal')
            ->leftJoin('pengumpulan_tugas', function ($join) use ($mahasiswa) {
                $join->on('tugas.id_tugas', '=', 'pengumpulan_tugas.id_tugas')
                    ->where('pengumpulan_tugas.id_mahasiswa', '=', $mahasiswa->id_mahasiswa);
            })
            ->where('jadwal.kelas', $mahasiswa->kelas)
            ->select(
                'tugas.*',
                'jadwal.matakuliah',
                'pengumpulan_tugas.status as status_pengumpulan',
                'pengumpulan_tugas.nilai as nilai_tugas',
                'pengumpulan_tugas.id_pengumpulan'
            )
            ->orderBy('tugas.deadline', 'asc')
            ->get();

        return view('Mahasiswa.Tugas.index', compact('daftarTugas'));
    }

    public function detailTugas($id)
    {
        $user = Auth::user();
        $mahasiswa = $user ? MahasiswaModel::where('user_id', $user->id)->first() : null;

        if (!$mahasiswa) {
            return redirect()->back()->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $tugas = DB::table('tugas')
            ->join('jadwal', 'tugas.id_jadwal', '=', 'jadwal.id_jadwal')
            ->where('tugas.id_tugas', $id)
            ->select('tugas.*', 'jadwal.matakuliah', 'jadwal.kelas')
            ->first();

        if (!$tugas || $tugas->kelas !== $mahasiswa->kelas) {
            return redirect()->route('Mahasiswa.tugas')->with('error', 'Tugas tidak ditemukan.');
        }

        $pengumpulan = DB::table('pengumpulan_tugas')
            ->where('id_tugas', $id)
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->first();

        return view('Mahasiswa.Tugas.detail', compact('tugas', 'pengumpulan'));
    }

    public function submitTugas(Request $request, $id)
    {
        $request->validate([
            'file_tugas' => 'required|file|mimes:pdf,zip,rar,doc,docx|max:5120',
        ]);

        $user = Auth::user();
        $mahasiswa = $user ? MahasiswaModel::where('user_id', $user->id)->first() : null;

        if (!$mahasiswa) {
            return redirect()->back()->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $tugas = DB::table('tugas')->where('id_tugas', $id)->first();
        if (Carbon::now()->gt(Carbon::parse($tugas->deadline))) {
            return redirect()->back()->with('error', 'Batas waktu pengumpulan telah terlewat.');
        }

        $pengumpulanExist = DB::table('pengumpulan_tugas')
            ->where('id_tugas', $id)
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->first();

        if ($pengumpulanExist && $pengumpulanExist->file_tugas) {
            if (file_exists(public_path('uploads/tugas/' . $pengumpulanExist->file_tugas))) {
                @unlink(public_path('uploads/tugas/' . $pengumpulanExist->file_tugas));
            }
        }

        $file = $request->file('file_tugas');
        $namaFile = 'tugas_' . $id . '_' . $mahasiswa->nim . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/tugas'), $namaFile);

        if ($pengumpulanExist) {
            DB::table('pengumpulan_tugas')
                ->where('id_pengumpulan', $pengumpulanExist->id_pengumpulan)
                ->update([
                    'file_tugas' => $namaFile,
                    'tanggal_kirim' => Carbon::now(),
                    'status' => 'Selesai',
                    'updated_at' => Carbon::now()
                ]);
        } else {
            DB::table('pengumpulan_tugas')->insert([
                'id_tugas' => $id,
                'id_mahasiswa' => $mahasiswa->id_mahasiswa,
                'file_tugas' => $namaFile,
                'tanggal_kirim' => Carbon::now(),
                'status' => 'Selesai',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }

        return redirect()->route('Mahasiswa.tugas.detail', $id)->with('success', 'Tugas berhasil dikumpulkan!');
    }
}