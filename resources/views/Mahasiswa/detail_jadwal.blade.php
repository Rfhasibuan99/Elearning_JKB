@extends('Mahasiswa.layout.template')

@section('content')
<style>
    .text-main-color {
        color: #00B4D8;
    }

    .btn-absensi {
        background-color: #28A745;
        color: white;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .btn-absensi:hover {
        background-color: #218838;
        color: white;
    }

    .btn-izin {
        background-color: #FFC107;
        color: #212529;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .btn-izin:hover {
        background-color: #e0a800;
        color: #212529;
    }

    .upload-area {
        border: 2px dashed #ced4da;
        background-color: #f8f9fa;
        border-radius: 8px;
        min-height: 200px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .upload-area:hover {
        background-color: #e9ecef;
    }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<div class="container py-4" style="max-width: 1000px;">
    <div class="bg-white rounded-3 shadow-sm p-4 p-md-5 border">

        <div class="d-flex justify-content-between align-items-start mb-4 border-bottom pb-3">
            <div>
                <h5 class="fw-bold text-dark mb-1">{{ $jadwal->nama_matkul }} ({{ $jadwal->kelas }})</h5>
            </div>
            <div>
                <button class="btn btn-sm btn-light border fw-semibold text-muted bg-white px-3" type="button" disabled>
                    <i class="bi bi-calendar3 me-2"></i> {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
                </button>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="d-flex flex-column gap-3 text-muted fw-semibold mt-2">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-clock-history me-3 fs-5 text-main-color"></i>
                        <span>{{ $jadwal->waktu_formatted }}</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-person-workspace me-3 fs-5 text-main-color"></i>
                        <span>{{ $jadwal->nama_dosen }}</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-geo-alt me-3 fs-5 text-main-color"></i>
                        <span>{{ $jadwal->ruangan }}</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-journal-text me-3 fs-5 text-main-color"></i>
                        <span>Pertemuan {{ $jadwal->pertemuan_ke }}</span>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-5">
                    <a href="{{ route('Mahasiswa.absensi') }}" class="btn btn-absensi px-4 py-2 shadow-sm">
                        <i class="bi bi-camera me-2"></i>Absensi
                    </a>
                    <a href="{{ route('Mahasiswa.form_izin', ['id' => $jadwal->id_jadwal ?? $jadwal->id]) }}" class="btn btn-izin px-4 py-2 shadow-sm">
                        <i class="bi bi-envelope me-2"></i>Izin Matakuliah
                    </a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-2 fw-bold text-secondary small">Catatan :</div>
                <div class="upload-area text-center p-4">
                    <i class="bi bi-file-earmark-arrow-up text-muted mb-2" style="font-size: 2.5rem;"></i>
                    <div class="text-muted small fw-semibold">Klik atau seret file catatan di sini untuk mengunggah</div>
                </div>

                <div class="text-end mt-4">
                    <small class="text-muted fw-bold text-uppercase" style="font-size: 0.75rem;">
                        Status: <span class="text-secondary">{{ $jadwal->status ?? 'Belum Dimulai' }}</span>
                    </small>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection