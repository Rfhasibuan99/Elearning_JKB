<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E - Learning JKB</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/jkb.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/jkb.png') }}">

    <style>
        :root {
            --sidebar-width: 260px;
            --header-height: 70px;
            --bg-sidebar: #00569c;
            --bg-header: #004a87;
        }

        body { 
            background-color: #f8f9fa; 
            margin: 0; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        .top-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: var(--header-height);
            background-color: var(--bg-header);
            color: white;
            /* PERBAIKAN: Menurunkan z-index agar berada di bawah modal Bootstrap (1050) */
            z-index: 1020 !important;
            display: flex;
            align-items: center;
            padding: 0 25px;
        }

        .sidebar {
            position: fixed;
            top: var(--header-height);
            left: 0;
            width: var(--sidebar-width);
            height: calc(100vh - var(--header-height));
            background-color: var(--bg-sidebar) !important;
            /* PERBAIKAN: Menurunkan z-index agar berada di bawah top-header namun di atas konten */
            z-index: 1010 !important;
            overflow-y: auto;
            opacity: 1 !important;
            visibility: visible !important;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }

        .main-content {
            margin-top: var(--header-height);
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: calc(100vh - var(--header-height));
            position: relative;
            z-index: 1;
            background-color: #f8f9fa;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 14px 20px;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        .nav-link:hover, .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: white !important;
        }

        .nav-link.active {
            border-left: 4px solid #ffc107;
            background-color: rgba(255, 255, 255, 0.1) !important;
        }

        .bi-chevron-down { margin-left: auto; transition: 0.3s; }
        .nav-link[aria-expanded="true"] .bi-chevron-down { transform: rotate(180deg); }
        .submenu { background-color: rgba(0, 0, 0, 0.1); }
        .submenu .nav-link { padding-left: 55px; font-size: 0.9rem; }

        @media (max-width: 992px) {
            .sidebar { width: 0; display: none; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

    <header class="top-header justify-content-between shadow">
        <div class="d-flex align-items-center">
            <img src="{{ asset('images/jkb.png') }}" alt="Logo" width="40" class="me-3">
            <h5 class="m-0 fw-bold d-none d-md-block" style="font-size: 1rem;">E - Learning JKB</h5>
        </div>
        
        @auth
        <div class="dropdown">
            <a href="#" class="text-white text-decoration-none dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                @if(auth()->user()->role === 'mahasiswa' && auth()->user()->mahasiswa && auth()->user()->mahasiswa->gambar)
                    <img src="{{ asset('uploads/mahasiswa/' . auth()->user()->mahasiswa->gambar) }}" alt="Foto" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">
                @elseif(auth()->user()->role === 'dosen' && auth()->user()->dosen && auth()->user()->dosen->gambar)
                    <img src="{{ asset('uploads/berkas_dosen/' . auth()->user()->dosen->gambar) }}" alt="Foto" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">
                @else
                    <img src="{{ asset('uploads/mahasiswa/default.png') }}" alt="Foto" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">
                @endif
                
                <span>
                    @if(auth()->user()->role === 'mahasiswa' && auth()->user()->mahasiswa)
                        {{ auth()->user()->mahasiswa->nama_mahasiswa }}
                    @elseif(auth()->user()->role === 'dosen' && auth()->user()->dosen)
                        {{ auth()->user()->dosen->nama_dosen }}
                    @else
                        {{ auth()->user()->name }}
                    @endif
                </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                <li>
                    @if(auth()->user()->role === 'mahasiswa')
                        <a class="dropdown-item py-2" href="{{ route('Mahasiswa.profil') }}"><i class="bi bi-person me-2"></i> Profil Saya</a>
                    @elseif(auth()->user()->role === 'dosen')
                        <a class="dropdown-item py-2" href="{{ route('profil') }}"><i class="bi bi-person me-2"></i> Profil Saya</a>
                    @else
                        <a class="dropdown-item py-2" href="{{ route('profil') }}"><i class="bi bi-person me-2"></i> Profil Saya</a>
                    @endif
                </li>
                <li><hr class="dropdown-divider m-0"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
        @endauth
    </header>

    <nav class="sidebar">
        <div class="pt-4">
            <div class="px-4 mb-3">
                <small class="text-uppercase opacity-50 fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Menu Utama</small>
            </div>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('layout.home') ? 'active' : '' }}" href="{{ route('layout.home') }}">
                        <i class="bi bi-speedometer2 me-3"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('*cetakJurnal*') || request()->is('*absensi*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#collapseAbsensi">
                        <i class="bi bi-check2-square me-3"></i> 
                        <span>Absensi</span>
                        <i class="bi bi-chevron-down"></i>
                    </a>
                    <div class="collapse {{ request()->is('*cetakJurnal*') || request()->is('*absensi*') ? 'show' : '' }} submenu" id="collapseAbsensi">
                        <ul class="nav flex-column">
                            <li>
                                <a class="nav-link {{ request()->routeIs('Admin.cetakJurnal') ? 'active' : '' }}" href="{{ route('Admin.cetakJurnal') }}">
                                    Rekap Harian
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('*jadwal*') || request()->is('*Jadwal*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#collapseJadwal">
                        <i class="bi bi-clock-history me-3"></i> 
                        <span>Jadwal Kuliah</span>
                        <i class="bi bi-chevron-down"></i>
                    </a>
                    <div class="collapse {{ request()->is('*jadwal*') || request()->is('*Jadwal*') ? 'show' : '' }} submenu" id="collapseJadwal">
                        <ul class="nav flex-column">
                            <li><a class="nav-link {{ request()->routeIs('Admin.Jadwal.index') ? 'active' : '' }}" href="{{ route('Admin.Jadwal.index') }}">Lihat Jadwal</a></li>
                            @if(Auth::check() && Auth::user()->role === 'admin')
                            <li><a class="nav-link {{ request()->routeIs('Admin.Jadwal.tambah') ? 'active' : '' }}" href="{{ route('Admin.Jadwal.tambah') }}">Tambah Jadwal</a></li>
                            @endif
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('Admin.dosen') ? 'active' : '' }}" href="{{ route('Admin.dosen') }}">
                        <i class="bi bi-person-badge me-3"></i> Daftar Dosen
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('Admin.mahasiswa') ? 'active' : '' }}" href="{{ route('Admin.mahasiswa') }}">
                        <i class="bi bi-people me-3"></i> Daftar Mahasiswa
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('Admin.Pengumuman.index') ? 'active' : '' }}" href="{{ route('Admin.Pengumuman.index') }}">
                        <i class="bi bi-megaphone me-3"></i> Pengumuman
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <main class="main-content">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>