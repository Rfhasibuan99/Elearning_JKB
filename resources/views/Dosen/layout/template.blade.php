<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E - Learning JKB</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="shortcut icon" href="{{ asset('images/jkb.png') }}" type="image/x-icon">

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
            z-index: 3000 !important;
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
            z-index: 2500 !important;
            overflow-y: auto;
            transition: all 0.3s ease;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
        }

        .main-content {
            margin-top: var(--header-height);
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: calc(100vh - var(--header-height));
            position: relative;
            z-index: 1;
            background-color: #f8f9fa;
            transition: all 0.3s ease;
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

        .nav-link:hover,
        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: white !important;
        }

        .nav-link.active {
            border-left: 4px solid #ffc107;
            background-color: rgba(255, 255, 255, 0.1) !important;
        }

        .bi-chevron-down {
            margin-left: auto;
            transition: 0.3s;
        }

        .nav-link[aria-expanded="true"] .bi-chevron-down {
            transform: rotate(180deg);
        }

        .submenu {
            background-color: rgba(0, 0, 0, 0.1);
        }

        .submenu .nav-link {
            padding-left: 55px;
            font-size: 0.9rem;
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    @php
    $dataDosenLogin = DB::table('dosen')->where('user_id', Auth::id())->first();
    $namaTampil = $dataDosenLogin ? $dataDosenLogin->nama_dosen : Auth::user()->name;
    @endphp

    <header class="top-header justify-content-between shadow">
        <div class="d-flex align-items-center">
            <button class="btn text-white d-lg-none me-2" id="sidebarToggle">
                <i class="bi bi-list fs-4"></i>
            </button>
            <img src="{{ asset('images/jkb.png') }}" alt="Logo" width="40" class="me-3">
            <h5 class="m-0 fw-bold d-none d-md-block" style="font-size: 1rem;">SISTEM ABSENSI JKB</h5>
        </div>

        @auth
        <div class="dropdown">
            <a href="#" class="text-white text-decoration-none dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                <span class="me-2 d-none d-sm-inline">{{ $namaTampil }}</span>

                @if($dataDosenLogin && $dataDosenLogin->gambar && file_exists(public_path('images/dosen/' . $dataDosenLogin->gambar)))
                <img src="{{ asset('images/dosen/' . $dataDosenLogin->gambar) }}" alt="Foto Profil" class="rounded-circle object-fit-cover shadow-sm border border-2 border-white" style="width: 32px; height: 32px;">
                @else
                <i class="bi bi-person-circle fs-4"></i>
                @endif
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li>
                    <a class="dropdown-item" href="{{ route('Dosen.profil', $dataDosenLogin->id_dosen ?? Auth::user()->id) }}">
                        <i class="bi bi-person me-2"></i>Profil Saya
                    </a>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
        @endauth
    </header>

    <nav class="sidebar" id="sidebarMenu">
        <div class="pt-4">
            <div class="text-center px-3 mb-4 d-none d-lg-block">
                @if($dataDosenLogin && $dataDosenLogin->gambar && file_exists(public_path('images/dosen/' . $dataDosenLogin->gambar)))
                <img src="{{ asset('images/dosen/' . $dataDosenLogin->gambar) }}" alt="Foto" class="rounded-circle object-fit-cover shadow mb-2 border border-2 border-warning" style="width: 65px; height: 65px;">
                @else
                <div class="bg-white bg-opacity-10 rounded-circle mx-auto d-flex align-items-center justify-content-center mb-2 text-white shadow" style="width: 65px; height: 65px;">
                    <i class="bi bi-person-fill fs-2"></i>
                </div>
                @endif
                <h6 class="text-white mb-0 small fw-bold text-truncate">{{ $namaTampil }}</h6>
                <small class="text-warning text-uppercase fw-semibold" style="font-size: 0.65rem;">
                    {{ $dataDosenLogin->nidn ?? 'Dosen Pengajar' }}
                </small>
            </div>

            <div class="px-4 mb-3">
                <small class="text-uppercase opacity-50 fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Menu Utama</small>
            </div>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('Dosen.layout.home') ? 'active' : '' }}" href="{{ route('Dosen.layout.home') }}">
                        <i class="bi bi-speedometer2 me-3"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('*jadwal*') || request()->is('*Jadwal*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#collapseJadwal">
                        <i class="bi bi-clock-history me-3"></i>
                        <span>Jadwal Kuliah</span>
                        <i class="bi bi-chevron-down"></i>
                    </a>
                    <div class="collapse {{ request()->is('*jadwal*') || request()->is('*Jadwal*') ? 'show' : '' }} submenu" id="collapseJadwal">
                        <ul class="nav flex-column">
                            <li><a class="nav-link {{ request()->routeIs('Dosen.Jadwal.index') ? 'active' : '' }}" href="{{ route('Dosen.Jadwal.index') }}">Lihat Jadwal</a></li>
                            @if(Auth::check() && Auth::user()->role === 'admin')
                            <li><a class="nav-link" href="{{ route('Admin.Jadwal.tambah') }}">Tambah Jadwal</a></li>
                            @endif
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('Dosen.tugas') ? 'active' : '' }}" href="{{ route('Dosen.tugas') }}">
                        <i class="bi bi-journal-text me-3"></i> Tugas Kuliah
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('Dosen.periksa_tugas') ? 'active' : '' }}" href="{{ route('Dosen.periksa_tugas') }}">
                        <i class="bi bi-file-earmark-check me-3"></i> Periksa Tugas
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('Dosen.Pengumuman.index') ? 'active' : '' }}" href="{{ route('Dosen.Pengumuman.index') }}">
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
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebarMenu').classList.toggle('show');
        });
    </script>
</body>

</html>