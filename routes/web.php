<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PengumumanController;

Route::get('/', [HomeController::class, 'index'])->name('layout.home');

Route::get('login', [AuthController::class, 'index'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Reset Password
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfilController::class, 'index'])->name('profil');

    Route::prefix('admin')->group(function () {
        Route::get('/index', [AdminController::class, 'index'])->name('Admin.layout.home');
        Route::get('/profil/{id}', [AdminController::class, 'profil'])->name('Admin.profil');

        Route::get('/dosen', [AdminController::class, 'data_dosen'])->name('Admin.dosen');
        Route::get('/dosen/detail/{id}', [AdminController::class, 'detail_dosen'])->name('Admin.detail_dosen');
        Route::get('/dosen/tambah', [DosenController::class, 'tambah'])->name('Dosen.tambah');
        Route::post('/dosen/simpan', [DosenController::class, 'simpan'])->name('Dosen.simpan');
        Route::get('/dosen/edit/{id}', [DosenController::class, 'edit'])->name('Admin.edit_dosen');
        Route::put('/dosen/update/{id}', [DosenController::class, 'update'])->name('Dosen.update');
        Route::delete('/dosen/hapus/{id}', [DosenController::class, 'hapus'])->name('Dosen.hapus');
        Route::get('/dosen/cari', [DosenController::class, 'cari'])->name('Dosen.cari');

        Route::get('/jadwal', [AdminController::class, 'jadwal'])->name('Admin.Jadwal.index');
        Route::get('/jadwal/tambah', [AdminController::class, 'tambahJadwal'])->name('Admin.Jadwal.tambah');
        Route::post('/jadwal/simpan', [AdminController::class, 'simpanJadwal'])->name('Admin.Jadwal.simpan');
        Route::get('/jadwal/edit/{id}', [AdminController::class, 'editJadwal'])->name('Admin.Jadwal.edit');
        Route::post('/jadwal/update/{id}', [AdminController::class, 'updateJadwal'])->name('Admin.Jadwal.update');
        Route::get('/jadwal/hapus/{id}', [AdminController::class, 'hapusJadwal'])->name('Admin.Jadwal.hapus');

        Route::get('/mahasiswa', [AdminController::class, 'data_mahasiswa'])->name('Admin.mahasiswa');
        Route::get('admin/mahasiswa/detail', [MahasiswaController::class, 'detail_data'])->name('Admin.data_mahasiswa');
        Route::get('/mahasiswa/tambah', [MahasiswaController::class, 'tambah'])->name('Mahasiswa.tambah');
        Route::post('/mahasiswa/store', [MahasiswaController::class, 'store'])->name('Mahasiswa.store');
        Route::get('/mahasiswa/edit/{id}', [MahasiswaController::class, 'edit'])->name('Mahasiswa.edit');
        Route::put('/mahasiswa/update/{id}', [MahasiswaController::class, 'update'])->name('Mahasiswa.update');
        Route::delete('/mahasiswa/hapus/{id}', [MahasiswaController::class, 'hapus'])->name('Mahasiswa.hapus');

        Route::get('/pengumuman', [AdminController::class, 'pengumuman'])->name('Admin.Pengumuman.index');
        Route::get('/pengumuman/tambah', [PengumumanController::class, 'tambah'])->name('Admin.Pengumuman.create');
        Route::post('/pengumuman/simpan', [PengumumanController::class, 'store'])->name('Admin.Pengumuman.store');
        Route::get('/pengumuman/edit/{id}', [PengumumanController::class, 'edit'])->name('Admin.Pengumuman.edit');
        Route::put('/pengumuman/update/{id}', [PengumumanController::class, 'update'])->name('Admin.Pengumuman.update');
        Route::delete('/pengumuman/hapus/{id}', [PengumumanController::class, 'destroy'])->name('Admin.Pengumuman.destroy');
        Route::get('/admin/cetak-jurnal/filter', [AdminController::class, 'cetakJurnalFilter'])->name('Admin.cetakJurnalFilter');
        Route::get('/admin/cetak-jurnal/menu', [AdminController::class, 'jurnalKelasMenu'])->name('Admin.jurnalKelasMenu');
        Route::get('/admin/cetak-jurnal/lihat', [AdminController::class, 'cetakJurnal'])->name('Admin.cetakJurnal');

        // Buat Akun oleh Admin
        Route::post('/mahasiswa/buat-akun/{id}', [AdminController::class, 'buatAkunMahasiswa'])->name('Admin.mahasiswa.buatAkun');
        Route::post('/dosen/buat-akun/{id}', [AdminController::class, 'buatAkunDosen'])->name('Admin.dosen.buatAkun');
    });
    Route::prefix('dosen')->group(function () {
        Route::get('/', [DosenController::class, 'index'])->name('Dosen.index');
        Route::get('Dosen', [DosenController::class, 'home'])->name('Dosen.layout.home');
        Route::get('jadwal', [DosenController::class, 'jadwal'])->name('Dosen.Jadwal.index');
        Route::get('profil/{id}', [DosenController::class, 'profil'])->name('Dosen.profil');
        Route::get('Dosen.detail/{id}', [DosenController::class, 'detail'])->name('Dosen.detail');
        Route::get('cari', [DosenController::class, 'cari'])->name('Dosen.cari');
        Route::get('pengumuman', [DosenController::class, 'pengumumanIndex'])->name('Dosen.Pengumuman.index');

        Route::get('tugas', [DosenController::class, 'tugas'])->name('Dosen.tugas');
        Route::post('tugas', [DosenController::class, 'simpanTugastanpaId'])->name('Dosen.tugas.post');

        Route::get('absensi/{id}', [DosenController::class, 'absensiIndex'])->name('Dosen.absensi');
        Route::post('/dosen/absensi/manual', [DosenController::class, 'simpanAbsenManual'])->name('Dosen.absensi.manual');
        Route::post('kuliah/mulai/{id}', [DosenController::class, 'mulaiKuliah'])->name('Dosen.kuliah.mulai');
        Route::post('kuliah/akhiri/{id}', [DosenController::class, 'akhiriKuliah'])->name('Dosen.kuliah.akhiri');
        Route::post('tugas/simpan/{id}', [DosenController::class, 'simpanTugas'])->name('Dosen.tugas.simpan');
        Route::get('/tugas/periksa/{id_tugas?}', [DosenController::class, 'periksaTugas'])->name('Dosen.periksa_tugas');
        Route::post('/tugas/nilai/{id_pengumpulan}', [DosenController::class, 'simpanNilaiTugas'])->name('Dosen.simpan_nilai_tugas');
    });

    Route::prefix('mahasiswa')->group(function () {
        Route::get('/index', [MahasiswaController::class, 'index'])->name('Mahasiswa.layout.home');

        Route::get('/dosen', [MahasiswaController::class, 'dosen'])->name('Mahasiswa.dosen');
        Route::get('/dosen/detail/{id}', [MahasiswaController::class, 'detail_dosen'])->name('Mahasiswa.detail_dosen');

        Route::get('/pengumuman', [MahasiswaController::class, 'pengumuman'])->name('Mahasiswa.Pengumuman.index');

        Route::get('/jadwal', [MahasiswaController::class, 'jadwal'])->name('Mahasiswa.jadwal');
        Route::get('/jadwal/detail/{id}', [MahasiswaController::class, 'detail_jadwal'])->name('Mahasiswa.detail_jadwal');
        Route::get('/jadwal/izin/{id}', [MahasiswaController::class, 'form_izin'])->name('Mahasiswa.form_izin');
        Route::post('/jadwal/izin/{id}', [MahasiswaController::class, 'ajukanIzin'])->name('Mahasiswa.izin.simpan');

        Route::get('/absensi', [MahasiswaController::class, 'absensi'])->name('Mahasiswa.absensi');
        Route::post('/absensi/scan', [MahasiswaController::class, 'scanAbsensi'])->name('Mahasiswa.absensi.scan');

        Route::get('/profil', [MahasiswaController::class, 'profil'])->name('Mahasiswa.profil');
        Route::get('/profil/edit', [MahasiswaController::class, 'editProfil'])->name('Mahasiswa.profil.edit');
        Route::put('/profil/update', [MahasiswaController::class, 'updateProfil'])->name('Mahasiswa.profil.update');

        Route::get('/tugas', [MahasiswaController::class, 'tugas'])->name('Mahasiswa.tugas');
        Route::get('/tugas/{id}', [MahasiswaController::class, 'detailTugas'])->name('Mahasiswa.tugas.detail');
        Route::post('/tugas/{id}/submit', [MahasiswaController::class, 'submitTugas'])->name('Mahasiswa.tugas.submit');

    });
});
