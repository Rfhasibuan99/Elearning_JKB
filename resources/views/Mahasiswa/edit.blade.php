@extends('Admin.layout.template')

@section('content')
<div class="container py-4">
    <div class="col-md-8 mx-auto">
        <div class="card bg-dark text-white shadow border-0">
            <div class="card-header bg-warning py-3">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-pencil-square me-2"></i>Edit Data Mahasiswa</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('Mahasiswa.update', $mahasiswa->id_mahasiswa) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">NAMA LENGKAP</label>
                        <input type="text" name="nama_mahasiswa" class="form-control bg-secondary text-white border-0" value="{{ $mahasiswa->nama_mahasiswa }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold text-muted">NIM (Readonly)</label>
                            <input type="text" name="nim" class="form-control bg-black text-secondary border-0" value="{{ $mahasiswa->nim }}" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">KELAS</label>
                            <input type="text" name="kelas" class="form-control bg-secondary text-white border-0" value="{{ $mahasiswa->kelas }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">PRODI</label>
                            <input type="text" name="prodi" class="form-control bg-secondary text-white border-0" value="{{ $mahasiswa->prodi }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">ANGKATAN</label>
                            <input type="number" name="angkatan" class="form-control bg-secondary text-white border-0" value="{{ $mahasiswa->angkatan }}" required>
                        </div>
                    </div>
                    <hr class="border-secondary my-4">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('Admin.data_mahasiswa') }}" class="btn btn-outline-secondary px-4">Batal</a>
                        <button type="submit" class="btn btn-warning px-5 fw-bold shadow">Perbarui Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection