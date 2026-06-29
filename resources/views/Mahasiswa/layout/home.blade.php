@extends('Mahasiswa.layout.template')

@section('content')
<style>
    .card-blue {
        background-color: #5DADE2 !important;
        color: white !important;
    }

    .card-white {
        background-color: #ffffff !important;
        color: #333 !important;
        border: 1px solid #e0e0e0 !important;
    }

    .card-green {
        background-color: #27AE60 !important;
        color: white !important;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        margin-top: 10px;
    }

    .card h6 {
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        opacity: 0.9;
    }

    .calendar-img {
        border-radius: 10px;
        transition: transform 0.3s;
    }

    .calendar-img:hover {
        transform: scale(1.01);
    }

    .oracle-link {
        display: block;
        text-decoration: none;
        color: inherit;
    }

    .oracle-card {
        border: 1px solid #e0e0e0 !important;
        border-radius: 12px !important;
        overflow: hidden;
        background-color: #ffffff !important;
        transition: all 0.3s ease-in-out;
        cursor: pointer;
    }

    .oracle-link:hover .oracle-card {
        transform: translateY(-5px);
        box-shadow: 0 12px 20px rgba(0, 0, 0, 0.08) !important;
    }

    .oracle-card-img-wrapper {
        height: 160px;
        overflow: hidden;
        position: relative;
    }

    .oracle-card-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .oracle-card-body {
        padding: 24px;
    }

    .oracle-card-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: #333333;
        margin-bottom: 8px;
    }

    .announcement-item {
        transition: background-color 0.2s;
    }

    .announcement-item:hover {
        background-color: #f8f9fa;
    }
</style>

<div class="container-fluid py-4">
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card card-blue p-4 h-100 text-center shadow-sm border-0">
                <div class="card-body">
                    <h6>Mahasiswa Terdaftar</h6>
                    <div class="stat-number">{{ $jumlahMahasiswa ?? 0 }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-white p-4 h-100 text-center shadow-sm border-0">
                <div class="card-body">
                    <h6>Dosen Aktif</h6>
                    <div class="stat-number text-primary">{{ $jumlahDosen ?? 0 }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-green p-4 h-100 text-center shadow-sm border-0">
                <div class="card-body">
                    <h6>Jumlah Prodi</h6>
                    <div class="stat-number">{{ $jumlahProdi ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold m-0">Kalender Academic 2025/2026</h5>
            </div>
            <div class="bg-white p-3 rounded shadow-sm border text-center">
                <img src="{{ asset('images/Kalender1.png') }}" class="calendar-img w-100 img-fluid" alt="Kalender">
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-3 bg-white mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button class="btn btn-sm btn-light border" onclick="changeMonth(-1)"><i class="bi bi-chevron-left"></i></button>
                    <div class="d-flex gap-1">
                        <select id="monthSelect" class="form-select form-select-sm border-0 fw-bold" style="width: auto;"></select>
                        <select id="yearSelect" class="form-select form-select-sm border-0 fw-bold" style="width: auto;"></select>
                    </div>
                    <button class="btn btn-sm btn-light border" onclick="changeMonth(1)"><i class="bi bi-chevron-right"></i></button>
                </div>
                <table class="table table-sm table-borderless text-center m-0">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>Su</th>
                            <th>Mo</th>
                            <th>Tu</th>
                            <th>We</th>
                            <th>Th</th>
                            <th>Fr</th>
                            <th>Sa</th>
                        </tr>
                    </thead>
                    <tbody id="calendarBody" class="fw-bold"></tbody>
                </table>
            </div>

            <div class="card border-0 shadow-sm p-3 bg-white mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h6 class="fw-bold text-dark m-0"><i class="bi bi-megaphone me-2 text-danger"></i>Pengumuman</h6>
                    <a href="{{ route('Mahasiswa.Pengumuman.index') }}" class="text-decoration-none small">Semua</a>
                </div>

                <div id="containerPengumuman" class="d-flex flex-column gap-2">
                    @forelse ($pengumumanDashboard ?? $pengumuman ?? [] as $item)
                    @php
                        $status = strtolower($item->status ?? 'informasi');
                        if ($status === 'penting' || $status === 'alert') {
                            $borderClass = 'border-start border-danger border-4';
                            $badgeClass = 'bg-danger';
                            $badgeLabel = 'Penting';
                        } else {
                            $borderClass = 'border-start border-success border-4';
                            $badgeClass = 'bg-success';
                            $badgeLabel = 'Info';
                        }
                    @endphp

                    <div class="p-2 rounded border announcement-item shadow-sm bg-white {{ $borderClass }}">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge {{ $badgeClass }}" style="font-size: 0.7rem;">{{ $badgeLabel }}</span>
                            <small class="text-muted" style="font-size: 0.75rem;">
                                {{ isset($item->tanggal) ? \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') : \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y') }}
                            </small>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark" style="font-size: 0.85rem;">{{ $item->judul }}</h6>
                        <p class="text-muted mb-0" style="font-size: 0.75rem; line-height: 1.3;">{{ $item->isi }}</p>
                    </div>
                    @empty
                    <div class="p-3 text-center bg-light rounded border border-dashed">
                        <p class="text-muted small m-0">Tidak ada pengumuman baru dalam 3 hari terakhir.</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <div class="card border-0 shadow-sm p-3 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h6 class="fw-bold text-dark m-0"><i class="bi bi-book me-2 text-warning"></i>Tugas Kuliah Terdekat</h6>
                    <a href="{{ route('Mahasiswa.tugas') }}" class="text-decoration-none small">Semua Tugas</a>
                </div>
                <div class="d-flex flex-column gap-2">
                    @forelse ($tugasAktif ?? [] as $tugas)
                    @php
                        $isSelesai = ($tugas->status === 'Selesai');
                        $deadline = \Carbon\Carbon::parse($tugas->deadline);
                        $isTerlambat = now()->gt($deadline) && !$isSelesai;
                    @endphp
                    <div class="p-2 rounded border announcement-item shadow-sm bg-white border-start {{ $isSelesai ? 'border-success' : ($isTerlambat ? 'border-danger' : 'border-warning') }} border-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge {{ $isSelesai ? 'bg-success' : ($isTerlambat ? 'bg-danger' : 'bg-warning text-dark') }}" style="font-size: 0.7rem;">
                                {{ $isSelesai ? 'Selesai' : ($isTerlambat ? 'Terlambat' : 'Belum Selesai') }}
                            </span>
                            <small class="text-muted" style="font-size: 0.75rem;">
                                DL: {{ $deadline->translatedFormat('d M Y, H:i') }}
                            </small>
                        </div>
                        <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.85rem;">{{ $tugas->judul_tugas }}</h6>
                        <small class="text-primary d-block mb-1" style="font-size: 0.75rem; font-weight: 600;">{{ $tugas->matakuliah }}</small>
                        <div class="d-flex justify-content-between align-items-center mt-2 pt-1 border-top">
                            <small class="text-muted" style="font-size: 0.7rem;">Nilai: <span class="fw-bold text-dark">{{ $tugas->nilai ?? '-' }}</span></small>
                            <a href="{{ route('Mahasiswa.tugas.detail', $tugas->id_tugas) }}" class="btn btn-xs btn-outline-primary py-0 px-2" style="font-size: 0.7rem;">Detail</a>
                        </div>
                    </div>
                    @empty
                    <div class="p-3 text-center bg-light rounded border border-dashed">
                        <p class="text-muted small m-0">Tidak ada tugas kuliah yang aktif.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-md-4">
            <a href="{{ route('Mahasiswa.jadwal') }}" class="oracle-link">
                <div class="card border-0 shadow-sm h-100 oracle-card">
                    <div class="oracle-card-img-wrapper">
                        <img src="{{ asset('images/1.jpg') }}" alt="Jadwal Mata Kuliah" class="oracle-card-img">
                    </div>
                    <div class="card-body oracle-card-body text-center">
                        <h5 class="oracle-card-title">Jadwal Mata Kuliah</h5>
                        <p class="text-muted small mb-0">Lihat daftar mata kuliah dan jadwal kelas hari ini</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-4">
            <a href="{{ route('Mahasiswa.absensi') }}" class="oracle-link">
                <div class="card border-0 shadow-sm h-100 oracle-card">
                    <div class="oracle-card-img-wrapper">
                        <img src="{{ asset('images/2.png') }}" alt="Absensi Kehadiran" class="oracle-card-img">
                    </div>
                    <div class="card-body oracle-card-body text-center">
                        <h5 class="oracle-card-title">Absensi Kehadiran</h5>
                        <p class="text-muted small mb-0">Lakukan absensi dan rekap kehadiran perkuliahan</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-4">
            <a href="{{ route('Mahasiswa.tugas') }}" class="oracle-link">
                <div class="card border-0 shadow-sm h-100 oracle-card">
                    <div class="oracle-card-img-wrapper">
                        <img src="{{ asset('images/3.png') }}" alt="Tugas Kuliah" class="oracle-card-img">
                    </div>
                    <div class="card-body oracle-card-body text-center">
                        <h5 class="oracle-card-title">Tugas Kuliah</h5>
                        <p class="text-muted small mb-0">Periksa dan kumpulkan tugas perkuliahan Anda</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

@vite('resources/js/kalender.js')
@endsection