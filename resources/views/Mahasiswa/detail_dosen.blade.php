@extends('Mahasiswa.layout.template')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark m-0" style="font-family: 'Times New Roman', Times, serif; font-style: italic;">Detail Profil Dosen</h3>
        <a href="{{ route('Mahasiswa.dosen') }}" class="btn btn-secondary btn-sm px-3 rounded-pill shadow-sm">Kembali</a>
    </div>

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="row g-0">
            <div class="col-md-4 text-center d-flex flex-column justify-content-center align-items-center p-4" style="background-color: #fcc419; min-height: 300px;">
                @if($dosen->gambar)
                <img src="{{ asset('images/dosen/' . $dosen->gambar) }}" alt="{{ $dosen->nama_dosen }}" class="img-fluid rounded shadow-sm object-fit-cover" style="max-height: 220px; width: auto;">
                @else
                <i class="bi bi-person-fill text-white" style="font-size: 8rem;"></i>
                @endif
                <h5 class="fw-bold text-dark mt-3 mb-1">{{ $dosen->nama_dosen }}</h5>
                <span class="badge bg-dark px-3 py-2 rounded-pill small">NIDN: {{ $dosen->nidn }}</span>
            </div>

            <div class="col-md-8 bg-light">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold text-secondary mb-4 border-bottom pb-2">Informasi Akademik</h5>

                    <div class="row g-3">
                        <div class="col-sm-4 fw-semibold text-muted">Nama Lengkap</div>
                        <div class="col-sm-8 text-dark fw-bold">: {{ $dosen->nama_dosen }}</div>

                        <div class="col-sm-4 fw-semibold text-muted">NIDN / NIP</div>
                        <div class="col-sm-8 text-dark font-monospace">: {{ $dosen->nidn }}</div>

                        <div class="col-sm-4 fw-semibold text-muted">Mata Kuliah Diampu</div>
                        <div class="col-sm-8 text-dark">: {{ $dosen->matkuliah }}</div>

                        <div class="col-sm-4 fw-semibold text-muted">Program Studi</div>
                        <div class="col-sm-8 text-dark">: {{ $dosen->dosen_prodi ?? '-' }}</div>

                        <div class="col-sm-4 fw-semibold text-muted">Jabatan Akademik</div>
                        <div class="col-sm-8 text-dark">: {{ $dosen->dosen_jabatan ?? '-' }}</div>
                    </div>
                    @if (Auth::user()->role === 'admin')
                    <div class="mt-5 d-flex gap-2">
                        <a href="{{ route('Dosen.edit', $dosen->id_dosen ?? $dosen->id) }}" class="btn btn-warning px-4 text-dark fw-semibold" style="background-color: #ffec3d; border: none;">
                            <i class="bi bi-pencil-square me-2"></i>Edit Data
                        </a>

                        <form action="{{ route('Dosen.hapus', $dosen->id_dosen ?? $dosen->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data dosen ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger px-4">
                                <i class="bi bi-trash me-2"></i>Hapus
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection