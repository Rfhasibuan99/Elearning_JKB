@extends('Admin.layout.template')

@section('content')
<div class="container py-4">
    <div class="col-md-8 mx-auto">
        <div class="card bg-dark text-white shadow border-0">
            <div class="card-header bg-primary py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-person-plus-fill me-2"></i>Tambah Mahasiswa Baru</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('Mahasiswa.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">NAMA LENGKAP</label>
                        <input type="text" name="nama_mahasiswa" class="form-control bg-secondary text-white border-0" placeholder="Masukkan nama..." required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">NIM</label>
                            <input type="text" name="nim" class="form-control bg-secondary text-white border-0" placeholder="Contoh: 24010..." required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">KELAS</label>
                            <input type="text" name="kelas" class="form-control bg-secondary text-white border-0" placeholder="Contoh: TI-2D" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">PRODI</label>
                            <input type="text" name="prodi" class="form-control bg-secondary text-white border-0" value="Teknik Informatika" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">ANGKATAN</label>
                            <input type="number" name="angkatan" class="form-control bg-secondary text-white border-0" value="2024" required>
                        </div>
                    </div>
                    <hr class="border-secondary my-4">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('Mahasiswa.index') }}" class="btn btn-outline-secondary px-4">Kembali</a>
                        <button type="submit" class="btn btn-primary px-5 fw-bold shadow">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection