@extends('Dosen.layout.template')

@section('content')
<style>
    /* Penyesuaian Style Mengikuti Gambar Contoh Admin */
    .stat-card-custom {
        border: none;
        border-radius: 8px; /* Sudut lebih flat sesuai gambar */
        color: white;
        padding: 30px 20px;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }
    
    .card-blue { background-color: #63a4de; }    /* Mahasiswa Terdaftar */
    .card-white { 
        background-color: #ffffff; 
        color: #333333; 
        border: 1px solid #e2e8f0;
    }                                            /* Dosen Aktif */
    .card-green { background-color: #2ecc71; }   /* Jumlah Program Studi */

    .stat-title-custom {
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 15px;
        opacity: 0.9;
    }
    .card-white .stat-title-custom {
        color: #718096;
    }

    .stat-value-custom {
        font-size: 3.5rem; /* Ukuran font angka diperbesar sesuai gambar */
        font-weight: 800;
        line-height: 1;
    }
    .card-white .stat-value-custom {
        color: #00569c; /* Angka biru pada kartu putih */
    }

    /* Main Card Layout */
    .main-box-card {
        background: #fff;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    /* Index Kehadiran Style (Sesuai Gambar) */
    .presence-card {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #fff;
    }
    .progress-custom {
        height: 22px;
        border-radius: 20px;
        background-color: #edf2f7;
        overflow: hidden;
    }
    .progress-bar-gradient {
        background: linear-gradient(90deg, #3498db, #00d2ff);
        font-weight: bold;
        font-size: 0.8rem;
    }

    /* Sidebar Mini Calendar */
    .sidebar-card {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #fff;
    }
    #calendarBody td {
        padding: 10px 0;
        font-size: 0.9rem;
        cursor: pointer;
        font-weight: 600;
    }
    .today-active {
        background-color: #2d3748 !important; /* Lingkaran/kotak gelap penanda hari ini */
        color: white !important;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: inline-block;
        line-height: 32px;
    }
</style>

<div class="container-fluid px-3">
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stat-card-custom card-blue">
                <div class="stat-title-custom">Mahasiswa Terdaftar</div>
                <div class="stat-value-custom">{{ $jumlahMahasiswa ?? 349 }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card-custom card-white">
                <div class="stat-title-custom">Dosen Aktif</div>
                <div class="stat-value-custom">{{ $jumlahDosen ?? 32 }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card-custom card-green">
                <div class="stat-title-custom">Jumlah Program Studi</div>
                <div class="stat-value-custom">{{ $jumlahProdi ?? 5 }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card main-box-card p-4 mb-4">
                <div class="mb-3">
                    <h5 class="fw-bold text-dark m-0" style="font-size: 1.1rem;">Kalender Akademik 2025/2026</h5>
                </div>
                <div class="text-center p-1 bg-white">
                    <img src="{{ asset('images/Kalender1.png') }}" class="w-100 img-fluid" alt="Kalender Akademik">
                </div>
            </div>

            <div class="card main-box-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark m-0" style="font-size: 1.1rem;">
                        <i class="bi bi-megaphone me-2 text-warning"></i>Pengumuman Terbaru
                    </h5>
                    <a href="{{ route('Dosen.Pengumuman.index') }}" class="btn btn-sm btn-light border rounded-pill px-3">Lihat Semua</a>
                </div>
                <div class="d-flex flex-column gap-2">
                    @isset($semuaPengumuman)
                        @forelse ($semuaPengumuman->take(2) as $recent)
                            <div class="p-3 border-bottom">
                                <h6 class="fw-bold mb-1">{{ $recent->judul ?? 'Informasi Akademik' }}</h6>
                                <p class="text-muted small mb-0">{{ Str::limit($recent->isi ?? $recent->isi_pengumuman, 120) }}</p>
                            </div>
                        @empty
                            <p class="text-muted small text-center my-2">Belum ada pengumuman terbaru.</p>
                        @endforelse
                    @else
                        <div class="p-3 border-bottom bg-light rounded-3">
                            <h6 class="fw-bold mb-1 text-primary">Simulasi Pengumuman E-Learning</h6>
                            <p class="text-muted small mb-0">Jadwal pengisian nilai tugas dan kuiz praktikum mahasiswa diperpanjang hingga akhir pekan ini.</p>
                        </div>
                    @endisset
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card presence-card p-4 mb-4">
                <div class="stat-title-custom text-dark mb-2" style="color: #2d3748 !important;">Index Kehadiran Hari Ini</div>
                <div class="progress progress-custom shadow-sm">
                    <div class="progress-bar progress-bar-gradient" role="progressbar" style="width: 98%;" aria-valuenow="98" aria-valuemin="0" aria-valuemax="100">98%</div>
                </div>
            </div>

            <div class="card sidebar-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button class="btn btn-sm btn-light border" onclick="changeMonth(-1)">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <div class="d-flex gap-1">
                        <select id="monthSelect" class="form-select form-select-sm border-0 fw-bold bg-transparent text-dark p-0" style="width: auto;"></select>
                        <select id="yearSelect" class="form-select form-select-sm border-0 fw-bold bg-transparent text-dark p-0" style="width: auto;"></select>
                    </div>
                    <button class="btn btn-sm btn-light border" onclick="changeMonth(1)">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
                <table class="table table-sm table-borderless text-center m-0">
                    <thead>
                        <tr class="text-muted small text-uppercase" style="font-size: 0.75rem;">
                            <th class="text-danger">Su</th><th>Mo</th><th>Tu</th><th>We</th><th>Th</th><th>Fr</th><th>Sa</th>
                        </tr>
                    </thead>
                    <tbody id="calendarBody"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@vite('resources/js/kalender.js')
@endsection