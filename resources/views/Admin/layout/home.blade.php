@extends('Admin.layout.template')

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
</style>

<div class="container-fluid">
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
                    <h6>Jumlah Program Studi</h6>
                    <div class="stat-number">{{ $jumlahProdi ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold m-0">Kalender Akademik 2025/2026</h5>
            </div>
            <div class="bg-white p-3 rounded shadow-sm border">
                <img src="{{ asset('images/Kalender1.png') }}" class="calendar-img w-100" alt="Kalender">
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h6 class="fw-bold mb-3">Index Kehadiran Hari Ini</h6>
                <div class="progress" style="height: 30px; border-radius: 15px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-info" 
                         role="progressbar" style="width: 98%;" 
                         aria-valuenow="98" aria-valuemin="0" aria-valuemax="100">
                         <span class="fw-bold">98%</span>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button class="btn btn-sm btn-light border" onclick="changeMonth(-1)"><i class="bi bi-chevron-left"></i></button>
                    <div class="d-flex gap-1">
                        <select id="monthSelect" class="form-select form-select-sm border-0 fw-bold" style="width: auto;"></select>
                        <select id="yearSelect" class="form-select form-select-sm border-0 fw-bold" style="width: auto;"></select>
                    </div>
                    <button class="btn btn-sm btn-light border" onclick="changeMonth(1)"><i class="bi bi-chevron-right"></i></button>
                </div>
                <table class="table table-sm table-borderless text-center">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>Su</th><th>Mo</th><th>Tu</th><th>We</th><th>Th</th><th>Fr</th><th>Sa</th>
                        </tr>
                    </thead>
                    <tbody id="calendarBody" class="fw-bold"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@vite('resources/js/kalender.js')
@endsection