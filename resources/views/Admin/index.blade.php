@extends('Admin.layout.template')

@section('content')
<style>
    .search-bar { border-radius: 10px 0 0 10px; border-right: none; }
    .btn-filter { border-radius: 0 10px 10px 0; background-color: #ffc107; border: none; font-weight: bold; }
    
    .announcement-card {
        border: none;
        border-radius: 15px;
        background: #fff;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }
    .badge-custom {
        border-radius: 20px;
        padding: 8px 20px;
        font-weight: bold;
        margin-bottom: 15px;
        display: inline-block;
    }
    .text-date { color: #666; font-size: 0.85rem; }
    .icon-large {
        position: absolute;
        right: 30px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 4rem;
        opacity: 0.9;
    }
    
    /* Warna Badge & Icon Spesifik */
    .bg-alert { background-color: #ff0000; color: white; }
    .bg-info-blue { background-color: #0044ff; color: white; }
    .bg-info-yellow { background-color: #ffcc00; color: black; }
    
    .icon-alert { color: #cc0000; }
    .icon-info-blue { color: #0044ff; }
    .icon-info-yellow { color: #ffcc00; }

    /* Sidebar Pengumuman Terkini */
    .recent-card {
        border: none;
        border-radius: 0 15px 15px 0;
        background: #fff;
    }
    .recent-item {
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
        margin-bottom: 10px;
    }
    .recent-item:last-child { border-bottom: none; }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0 text-uppercase" style="letter-spacing: 1px;">Pusat Pengumuman Jurusan</h2>
        
        <div class="d-flex" style="width: 350px;">
            <input type="text" class="form-control search-bar shadow-sm" placeholder="Cari">
            <button class="btn btn-filter px-4 shadow-sm dropdown-toggle" data-bs-toggle="dropdown">Filter</button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Terbaru</a></li>
                <li><a class="dropdown-item" href="#">Penting (Alert)</a></li>
            </ul>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            
            <div class="card announcement-card p-4 shadow-sm">
                <div class="row align-items-center">
                    <div class="col-md-10">
                        <span class="badge-custom bg-alert">Alert : Pembayaran UKT</span>
                        <h5 class="fw-bold d-block">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua...</h5>
                        <p class="text-date m-0 mt-2"><i class="bi bi-calendar3 me-2"></i> 03 Maret 2026</p>
                    </div>
                    <div class="col-md-2 text-end">
                        <i class="bi bi-exclamation-triangle-fill icon-large icon-alert"></i>
                    </div>
                </div>
            </div>

            <div class="card announcement-card p-4 shadow-sm">
                <div class="row align-items-center">
                    <div class="col-md-10">
                        <span class="badge-custom bg-info-blue">Info : Jadwal Terbaru</span>
                        <p class="fw-bold">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                        <p class="text-date m-0"><i class="bi bi-calendar3 me-2"></i> 01 Maret 2026</p>
                    </div>
                    <div class="col-md-2 text-end">
                        <i class="bi bi-info-circle-fill icon-large icon-info-blue"></i>
                    </div>
                </div>
            </div>

            <div class="card announcement-card p-4 shadow-sm">
                <div class="row align-items-center">
                    <div class="col-md-10">
                        <span class="badge-custom bg-info-yellow">Info : Jadwal Terbaru</span>
                        <p class="fw-bold">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                        <p class="text-date m-0"><i class="bi bi-calendar3 me-2"></i> 31 Februari 2026</p>
                    </div>
                    <div class="col-md-2 text-end">
                        <i class="bi bi-megaphone-fill icon-large icon-info-yellow"></i>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-lg-4">
            <div class="card recent-card p-4 shadow-sm h-100">
                <h6 class="fw-bold mb-4">Pengumuman Terkini :</h6>
                
                @for ($i = 0; $i < 4; $i++)
                <div class="recent-item">
                    <p class="small mb-1">Beasiswa <strong>KIP</strong> untuk Mahasiswa Tingkat 2 Jurusan Komputer dan Bisnis</p>
                    <p class="text-date m-0 small text-end"><i class="bi bi-calendar3 me-1"></i> 01 Maret 2026</p>
                </div>
                @endfor
                
            </div>
        </div>
    </div>
</div>
@endsection