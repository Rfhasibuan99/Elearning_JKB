@extends('Dosen.layout.template')

@section('content')
<style>
    .search-bar { border-radius: 10px 0 0 10px; border-right: none; }
    .btn-filter { border-radius: 0 10px 10px 0; background-color: #00569c; color: white; border: none; font-weight: bold; }
    .btn-filter:hover { background-color: #004a87; color: white; }
    
    .announcement-card {
        border: none;
        border-radius: 15px;
        background: #fff;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .announcement-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.05) !important;
    }
    .badge-custom {
        border-radius: 20px;
        padding: 6px 16px;
        font-size: 0.8rem;
        font-weight: bold;
        margin-bottom: 12px;
        display: inline-block;
    }
    .text-date { color: #888; font-size: 0.8rem; }
    .icon-large {
        position: absolute;
        right: 25px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 4.5rem;
        opacity: 0.15;
        pointer-events: none;
    }
    
    /* Variasi Warna Berdasarkan Kategori Pengumuman */
    .bg-alert-red { background-color: #dc3545; color: white; }
    .bg-info-blue { background-color: #0d6efd; color: white; }
    .bg-warning-yellow { background-color: #ffc107; color: #000; }
    
    .icon-alert-red { color: #dc3545; }
    .icon-info-blue { color: #0d6efd; }
    .icon-warning-yellow { color: #ffc107; }

    /* Sisi Kanan: Pengumuman Terkini */
    .recent-card {
        border: none;
        border-radius: 15px;
        background: #fff;
    }
    .recent-item {
        border-bottom: 1px solid #f1f1f1;
        padding-bottom: 12px;
        margin-bottom: 12px;
        transition: opacity 0.2s;
    }
    .recent-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    .style-badge { font-size: 0.65rem; padding: 4px 8px; border-radius: 10px; }
</style>

<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold text-dark mb-1">PUSAT PENGUMUMAN JURUSAN</h4>
            <p class="text-muted small mb-0">Informasi akademik, jadwal, dan berita penting seputar perkuliahan untuk Dosen.</p>
        </div>
        
        <div class="d-flex shadow-sm" style="width: 100%; max-width: 350px;">
            <input type="text" id="searchRecent" class="form-control search-bar" placeholder="Cari di Semua Pengumuman...">
            <button class="btn btn-filter px-3 dropdown-toggle" data-bs-toggle="dropdown" type="button">Filter</button>
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                <li><a class="dropdown-item small filter-status" href="#" data-status="all">Semua Kategori</a></li>
                <li><a class="dropdown-item small filter-status" href="#" data-status="penting">Penting (Alert)</a></li>
                <li><a class="dropdown-item small filter-status" href="#" data-status="peringatan">Peringatan</a></li>
                <li><a class="dropdown-item small filter-status" href="#" data-status="informasi">Informasi</a></li>
            </ul>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <h6 class="fw-bold mb-3 text-secondary text-uppercase" style="letter-spacing: 0.5px;">
                <i class="bi bi-clock-history me-2"></i>Baru Diterbitkan (3 Hari Terakhir)
            </h6>
            
            @php
                $adaPengumumanValid = false;
            @endphp

            @isset($pengumumanTerbaru)
                @foreach ($pengumumanTerbaru as $item)
                    @php
                        $tanggalItem = isset($item->tanggal) ? \Carbon\Carbon::parse($item->tanggal) : \Carbon\Carbon::parse($item->created_at);
                        $batasHari = \Carbon\Carbon::now()->subDays(3)->startOfDay();
                    @endphp

                    @if ($tanggalItem->greaterThanOrEqualTo($batasHari))
                        @php
                            $adaPengumumanValid = true;
                            $status = strtolower($item->status ?? ($item->kategori ?? 'informasi'));
                            $judulTeks = $item->judul_pengumuman ?? ($item->judul ?? 'Pengumuman');
                            
                            if ($status === 'penting' || $status === 'alert') {
                                $badgeClass = 'bg-alert-red';
                                $iconClass = 'bi-exclamation-triangle-fill icon-alert-red';
                                $label = 'Alert : Penting';
                            } elseif ($status === 'peringatan' || $status === 'warning') {
                                $badgeClass = 'bg-warning-yellow';
                                $iconClass = 'bi-megaphone-fill icon-warning-yellow';
                                $label = 'Peringatan';
                            } else {
                                $badgeClass = 'bg-info-blue';
                                $iconClass = 'bi-info-circle-fill icon-info-blue';
                                $label = 'Info';
                            }
                        @endphp

                        <div class="card announcement-card p-4 shadow-sm">
                            <div class="row align-items-center position-relative" style="z-index: 2;">
                                <div class="col-10 col-md-11">
                                    <span class="badge-custom {{ $badgeClass }}">{{ $label }}</span>
                                    <h5 class="fw-bold text-dark lh-base mb-2">{{ $judulTeks }}</h5>
                                    <p class="text-muted small mb-3">{{ $item->isi_pengumuman ?? ($item->isi ?? '') }}</p>
                                    <p class="text-date m-0">
                                        <i class="bi bi-calendar3 me-2"></i> 
                                        {{ $tanggalItem->translatedFormat('d F Y') }}
                                    </p>
                                </div>
                            </div>
                            <i class="bi {{ $iconClass }} icon-large"></i>
                        </div>
                    @endif
                @endforeach
            @endisset

            @if (!$adaPengumumanValid)
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center text-muted bg-white">
                    <i class="bi bi-mailbox-flag fs-1 d-block mb-3 opacity-40 text-secondary"></i>
                    <p class="m-0 small fw-medium">Tidak ada pengumuman baru yang diterbitkan dalam 3 hari terakhir.</p>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card recent-card p-4 shadow-sm">
                <h6 class="fw-bold text-dark mb-3">
                    <i class="bi bi-list-ul me-2 text-primary"></i>Semua Pengumuman
                </h6>
                <hr class="mt-0 mb-3 opacity-10">
                
                <div id="recentItemsContainer" class="d-flex flex-column gap-1">
                    @isset($semuaPengumuman)
                        @forelse ($semuaPengumuman as $recent)
                            @php 
                                $recentStatus = strtolower($recent->status ?? ($recent->kategori ?? 'informasi'));
                                $recentJudul = $recent->judul_pengumuman ?? ($recent->judul ?? 'Pengumuman');
                            @endphp
                            <div class="recent-item py-2" data-judul="{{ strtolower($recentJudul) }}" data-status="{{ $recentStatus }}">
                                <div class="d-flex justify-content-between align-items-start mb-1 gap-2">
                                    <p class="small mb-0 fw-bold text-dark lh-sm">{{ $recentJudul }}</p>
                                    @if($recentStatus === 'penting' || $recentStatus === 'alert')
                                        <span class="badge bg-danger style-badge">Penting</span>
                                    @elseif($recentStatus === 'peringatan' || $recentStatus === 'warning')
                                        <span class="badge bg-warning text-dark style-badge">Peringatan</span>
                                    @else
                                        <span class="badge bg-primary style-badge">Info</span>
                                    @endif
                                </div>
                                <p class="text-muted small mb-1 text-truncate" style="max-width: 100%;">{{ $recent->isi_pengumuman ?? ($recent->isi ?? '') }}</p>
                                <p class="text-date m-0 small text-end">
                                    <i class="bi bi-calendar3 me-1"></i> 
                                    {{ isset($recent->tanggal) ? \Carbon\Carbon::parse($recent->tanggal)->translatedFormat('d M Y') : \Carbon\Carbon::parse($recent->created_at)->translatedFormat('d M Y') }}
                                </p>
                            </div>
                        @empty
                            <p class="text-muted small text-center my-3">Belum ada data pengumuman di dalam tabel.</p>
                        @endforelse
                    @else
                        <p class="text-muted small text-center my-3">Data gagal dimuat dari Controller.</p>
                    @endisset
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchRecent');
        const filterButtons = document.querySelectorAll('.filter-status');
        const recentItems = document.querySelectorAll('.recent-item');

        let activeStatus = 'all';
        let searchText = '';

        function filterData() {
            recentItems.forEach(item => {
                const judul = item.getAttribute('data-judul') || '';
                const status = item.getAttribute('data-status') || '';

                const matchSearch = judul.includes(searchText);
                
                let matchStatus = false;
                if (activeStatus === 'all') {
                    matchStatus = true;
                } else if (activeStatus === 'penting') {
                    matchStatus = (status === 'penting' || status === 'alert');
                } else if (activeStatus === 'peringatan') {
                    matchStatus = (status === 'peringatan' || status === 'warning');
                } else if (activeStatus === 'informasi') {
                    matchStatus = (status === 'info' || status === 'informasi');
                }

                if (matchSearch && matchStatus) {
                    item.style.setProperty('display', 'block', 'important');
                } else {
                    item.style.setProperty('display', 'none', 'important');
                }
            });
        }

        searchInput.addEventListener('input', function () {
            searchText = this.value.toLowerCase().trim();
            filterData();
        });

        filterButtons.forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                activeStatus = this.getAttribute('data-status');
                filterData();
            });
        });
    });
</script>
@endsection