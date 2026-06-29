@extends('layout.template')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Daftar Mahasiswa {{ $prodi }}</h4>
            <p class="text-muted small mb-0">Angkatan {{ $angkatan }} - Jurusan Komputer dan Bisnis</p>
        </div>
        <a href="{{ route('Mahasiswa.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @forelse($dataPerKelas as $kelas => $mahasiswas)
    <div class="card shadow-sm border-0 rounded-4 mb-5 overflow-hidden">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="mb-0 fw-bold text-primary">
                <i class="bi bi-door-open-fill me-2"></i>KELAS: {{ $kelas }}
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary small">
                        <tr>
                            <th class="text-center py-3" style="width: 60px;">NO</th>
                            <th style="width: 150px;">NIM</th>
                            <th>NAMA MAHASISWA</th>
                            <th class="text-center" style="width: 150px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mahasiswas as $index => $mhs)
                        <tr>
                            <td class="text-center text-muted small">{{ $index + 1 }}</td>
                            <td class="fw-medium text-dark">{{ $mhs->nim }}</td>
                            <td class="fw-bold text-dark">{{ $mhs->nama_mahasiswa }}</td>
                            <td class="text-center">
                                <div class="btn-group gap-2">
                                    <a href="{{ route('Mahasiswa.edit', $mhs->id_mahasiswa) }}" class="btn btn-sm btn-outline-warning rounded-3">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    
                                    <form action="{{ route('Mahasiswa.hapus', $mhs->id_mahasiswa) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-5">
        <i class="bi bi-person-exclamation display-1 text-muted"></i>
        <p class="mt-3 text-secondary">Tidak ada data mahasiswa untuk angkatan ini.</p>
    </div>
    @endforelse
</div>

<style>
    body {
        background-color: #f8f9fa !important;
    }
    .table thead th {
        border-top: none;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .card {
        transition: transform 0.2s;
    }
    .btn-group .btn {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endsection