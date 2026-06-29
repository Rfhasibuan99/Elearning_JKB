@extends('Mahasiswa.layout.template')

@section('content')
<style>
    .btn-kirim {
        background-color: #28A745;
        color: white;
        font-weight: 600;
        border-radius: 6px;
        transition: all 0.2s;
    }
    .btn-kirim:hover {
        background-color: #218838;
        color: white;
        transform: translateY(-1px);
    }
    .text-header-form {
        color: #00B4D8;
    }
    .form-data:focus {
        border-color: #00B4D8;
        box-shadow: 0 0 0 0.25rem rgba(0, 180, 216, 0.25);
    }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<div class="container py-4" style="max-width: 700px;">
    <div class="bg-white rounded-3 shadow-sm p-4 p-md-5 border">
        
        <div class="border-bottom pb-3 mb-4">
            <h5 class="fw-bold text-dark m-0">Formulir Izin Ketidakhadiran</h5>
            <p class="text-muted small m-0 mt-1">
                Mata Kuliah: <strong class="text-header-form">{{ $jadwal->nama_matkul }} ({{ $jadwal->kelas }})</strong>
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small shadow-sm">
                <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i> Periksa kembali isian Anda:</div>
                <ul class="m-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('Mahasiswa.izin.simpan', ['id' => $jadwal->id_jadwal ?? $jadwal->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label for="nama" class="form-label fw-bold text-secondary small">Nama Lengkap</label>
                <input type="text" class="form-data form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap Anda" required>
            </div>

            <div class="mb-3">
                <label for="npm" class="form-label fw-bold text-secondary small">NPM / NIM</label>
                <input type="text" class="form-data form-control @error('npm') is-invalid @enderror" id="npm" name="npm" value="{{ old('npm') }}" placeholder="Masukkan nomor pokok mahasiswa" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="kelas" class="form-label fw-bold text-secondary small">Kelas</label>
                    <input type="text" class="form-data form-control @error('kelas') is-invalid @enderror" id="kelas" name="kelas" value="{{ $jadwal->kelas ?? old('kelas') }}" placeholder="Contoh: TI-2D" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="prodi" class="form-label fw-bold text-secondary small">Program Studi</label>
                    <input type="text" class="form-data form-control @error('prodi') is-invalid @enderror" id="prodi" name="prodi" value="{{ old('prodi') }}" placeholder="Contoh: D3 Teknik Informatika" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="file_izin" class="form-label fw-bold text-secondary small">File Surat Izin / Bukti Pendukung (PDF, JPG, PNG - Maks 2MB)</label>
                <input type="file" class="form-control @error('file_izin') is-invalid @enderror" id="file_izin" name="file_izin" accept=".pdf,.jpg,.jpeg,.png" required>
                <div class="form-text text-muted style-italic" style="font-size: 0.75rem;">*Unggah bukti valid seperti surat keterangan sakit dari dokter atau surat tugas instansi.</div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="{{ route('Mahasiswa.detail_jadwal', $jadwal->id_jadwal ?? $jadwal->id) }}" class="btn btn-sm btn-light border fw-semibold px-4 py-2">Batal</a>
                <button type="submit" class="btn btn-sm btn-kirim shadow-sm px-4 py-2">
                    <i class="bi bi-send me-2"></i>Kirim Permohonan Izin
                </button>
            </div>
        </form>

    </div>
</div>
@endsection