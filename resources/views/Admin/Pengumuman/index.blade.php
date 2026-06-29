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
        opacity: 0.2;
    }
    
    /* Warna Status */
    .bg-alert { background-color: #ff0000; color: white; }
    .bg-info-blue { background-color: #0044ff; color: white; }
    .bg-warning-yellow { background-color: #ffcc00; color: black; } /* Kuning Desain */
    
    .icon-alert { color: #cc0000; }
    .icon-info-blue { color: #0044ff; }
    .icon-warning-yellow { color: #ffcc00; }

    .recent-card {
        border: none;
        border-radius: 15px;
        background: #fff;
    }
    .recent-item {
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
        margin-bottom: 10px;
        transition: all 0.2s ease;
    }
    .recent-item:last-child { border-bottom: none; }
</style>

<div class="container-fluid">
    {{-- Notifikasi Sukses Jika Ada --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0 text-uppercase" style="letter-spacing: 1px;">Pusat Pengumuman Jurusan</h2>
        
        <div class="d-flex flex-column align-items-end gap-2" style="width: 350px;">
            <div class="d-flex w-100">
                <input type="text" id="searchRecent" class="form-control search-bar shadow-sm" placeholder="Cari di Pengumuman Terkini...">
                <button class="btn btn-filter px-4 shadow-sm dropdown-toggle" data-bs-toggle="dropdown">Filter</button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item filter-status" href="#" data-status="all">Semua</a></li>
                    <li><a class="dropdown-item filter-status" href="#" data-status="penting">Penting (Alert)</a></li>
                    <li><a class="dropdown-item filter-status" href="#" data-status="peringatan">Peringatan</a></li>
                    <li><a class="dropdown-item filter-status" href="#" data-status="informasi">Informasi</a></li>
                </ul>
            </div>
            <a href="{{ route('Admin.Pengumuman.create') }}" class="btn btn-primary w-100 rounded-3 shadow-sm fw-bold">
                <i class="bi bi-plus-lg me-2"></i>Tambah Pengumuman
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <h5 class="fw-bold mb-3 text-secondary"><i class="bi bi-clock-history me-2"></i>Baru Diterbitkan (3 Hari Terakhir)</h5>
            
            @php
                $adaPengumumanValid = false;
            @endphp

            @foreach ($pengumumanTerbaru as $item)
                @php
                    $tanggalItem = isset($item->tanggal) ? \Carbon\Carbon::parse($item->tanggal) : \Carbon\Carbon::parse($item->created_at);
                    $batasHari = \Carbon\Carbon::now()->subDays(3)->startOfDay();
                @endphp

                @if ($tanggalItem->greaterThanOrEqualTo($batasHari))
                    @php
                        $adaPengumumanValid = true;
                        $status = strtolower($item->status ?? 'informasi');
                        
                        if ($status === 'penting' || $status === 'alert') {
                            $badgeClass = 'bg-alert';
                            $iconClass = 'bi bi-exclamation-triangle-fill icon-large icon-alert';
                            $label = 'Alert : ' . ($item->judul ?? 'Pemberitahuan Penting');
                        } elseif ($status === 'peringatan') {
                            $badgeClass = 'bg-warning-yellow';
                            $iconClass = 'bi bi-megaphone-fill icon-large icon-warning-yellow';
                            $label = 'Peringatan : ' . ($item->judul ?? 'Jadwal Terbaru');
                        } else {
                            $badgeClass = 'bg-info-blue';
                            $iconClass = 'bi bi-info-circle-fill icon-large icon-info-blue';
                            $label = 'Info : ' . ($item->judul ?? 'Informasi Akademik');
                        }
                    @endphp

                    <div class="card announcement-card p-4 shadow-sm">
                        <div class="row align-items-center">
                            <div class="col-md-10">
                                <span class="badge-custom {{ $badgeClass }}">{{ $label }}</span>
                                <h5 class="fw-bold d-block">{{ $item->isi }}</h5>
                                
                                <div class="d-flex align-items-center justify-content-between mt-3 flex-wrap gap-2">
                                    <p class="text-date m-0">
                                        <i class="bi bi-calendar3 me-2"></i> 
                                        {{ $tanggalItem->translatedFormat('d F Y') }}
                                    </p>
                                    
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ route('Admin.Pengumuman.edit', ['id' => $item->id]) }}" class="btn btn-sm btn-outline-warning rounded-2 px-3 py-1 fw-bold">
                                            <i class="bi bi-pencil-square me-1"></i>Edit
                                        </a>
                                        
                                        <form action="{{ route('Admin.Pengumuman.destroy', ['id' => $item->id]) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengumuman ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-2 px-3 py-1 fw-bold">
                                                <i class="bi bi-trash3 me-1"></i>Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 text-end">
                                <i class="{{ $iconClass }}"></i>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach

            @if (!$adaPengumumanValid)
                <div class="card p-5 text-center shadow-sm border-0 rounded-4 bg-light">
                    <p class="text-muted m-0">Tidak ada pengumuman baru dalam 3 hari terakhir.</p>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card recent-card p-4 shadow-sm">
                <h6 class="fw-bold mb-4"><i class="bi bi-list-ul me-2 text-primary"></i>Pengumuman Terkini :</h6>
                
                <div id="recentItemsContainer">
                    @forelse ($semuaPengumuman as $recent)
                    @php 
                        $recentStatus = strtolower($recent->status ?? 'informasi');
                    @endphp
                    <div class="recent-item py-2" data-judul="{{ strtolower($recent->judul) }}" data-status="{{ $recentStatus }}">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <p class="small mb-0 fw-bold text-dark">{{ $recent->judul }}</p>
                            @if($recentStatus === 'penting' || $recentStatus === 'alert')
                                <span class="badge bg-danger style-badge" style="font-size: 0.65rem;">Penting</span>
                            @elseif($recentStatus === 'peringatan')
                                <span class="badge bg-warning text-dark style-badge" style="font-size: 0.65rem;">Peringatan</span>
                            @else
                                <span class="badge bg-primary style-badge" style="font-size: 0.65rem;">Info</span>
                            @endif
                        </div>
                        <p class="text-muted small mb-1 text-truncate" style="max-width: 280px;">{{ $recent->isi }}</p>
                        <p class="text-date m-0 small text-end">
                            <i class="bi bi-calendar3 me-1"></i> 
                            {{ isset($recent->tanggal) ? \Carbon\Carbon::parse($recent->tanggal)->translatedFormat('d M Y') : \Carbon\Carbon::parse($recent->created_at)->translatedFormat('d M Y') }}
                        </p>
                    </div>
                    @empty
                    <p class="text-muted small text-center m-0">Belum ada data pengumuman.</p>
                    @endforelse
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
                const judul = item.getAttribute('data-judul');
                const status = item.getAttribute('data-status');

                const matchSearch = judul.includes(searchText);
                
                let matchStatus = false;
                if (activeStatus === 'all') {
                    matchStatus = true;
                } else if (activeStatus === 'penting') {
                    matchStatus = (status === 'penting' || status === 'alert');
                } else if (activeStatus === 'peringatan') {
                    matchStatus = (status === 'peringatan');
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