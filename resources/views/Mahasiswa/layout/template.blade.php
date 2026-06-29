<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Learning JKB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="shortcut icon" href="{{ asset('images/jkb.png') }}" type="image/x-icon">
    <style>
        body {
            background-color: #e9ecef;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar-custom {
            background-color: #00bcd4;
            padding: 15px 60px;
            height: 90px;
        }

        .navbar-brand-text {
            color: white;
            font-weight: 700;
            line-height: 1.1;
            font-size: 1.15rem;
            letter-spacing: 0.5px;
        }

        .navbar-brand-text small {
            font-size: 0.8rem;
            font-weight: 600;
            display: block;
            opacity: 0.95;
        }

        .nav-link-custom {
            color: white !important;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 6px 12px !important;
            transition: opacity 0.2s;
        }

        .nav-link-custom:hover {
            opacity: 0.8;
        }

        .main-wrapper {
            flex: 1;
            padding: 40px 60px;
        }

        .footer-custom {
            background-color: #00bcd4;
            color: white;
            padding: 40px 60px;
            margin-top: auto;
            font-size: 0.85rem;
        }

        .footer-custom a {
            color: white;
            text-decoration: none;
            display: block;
            margin-bottom: 6px;
            opacity: 0.9;
        }

        .footer-custom a:hover {
            text-decoration: underline;
            opacity: 1;
        }

        .footer-title {
            font-weight: bold;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-custom shadow-sm">
        <div class="container-fluid p-0 h-100 align-items-center">
            <a class="navbar-brand d-flex align-items-center m-0" href="{{ route('Mahasiswa.layout.home') }}">
                <img src="{{ asset('images/jkb.png') }}" alt="Logo JKB" width="55" class="me-3">
                <div class="navbar-brand-text">
                    E - Learning
                    <small>Jurusan Komputer dan Bisnis</small>
                </div>
            </a>

            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>

            <div class="collapse navbar-collapse h-100" id="navbarNav">
                <div class="navbar-nav ms-auto align-items-center gap-3 mt-3 mt-lg-0">
                    <a class="nav-link nav-link-custom" href="{{ route('Mahasiswa.layout.home') }}">Beranda</a>
                    <a class="nav-link nav-link-custom" href="{{ route('Mahasiswa.dosen') }}">Daftar Dosen</a>

                    <a href="{{ route('Mahasiswa.tugas') }}" class="text-white mx-1 position-relative nav-link-custom d-inline-flex align-items-center" title="Tugas Kuliah">
                        <i class="bi bi-book-half fs-5"></i>
                        @if(isset($jumlahTugasNotif) && $jumlahTugasNotif > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem; padding: 0.35em 0.5em;">
                                {{ $jumlahTugasNotif }}
                                <span class="visually-hidden">tugas belum selesai</span>
                            </span>
                        @endif
                    </a>

                    @auth
                    <div class="nav-item dropdown">
                        <a class="nav-link nav-link-custom dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            @if(auth()->user()->mahasiswa && auth()->user()->mahasiswa->gambar)
                                <img src="{{ asset('uploads/mahasiswa/' . auth()->user()->mahasiswa->gambar) }}" alt="Foto" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">
                            @else
                                <img src="{{ asset('uploads/mahasiswa/default.png') }}" alt="Foto" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">
                            @endif
                            <span>{{ auth()->user()->mahasiswa->nama_mahasiswa ?? auth()->user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('Mahasiswa.profil') }}">
                                    <i class="bi bi-person me-2"></i> Profil Saya
                                </a>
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
                </div>
            </div>
        </div>
    </nav>

    <div class="main-wrapper">
        <div class="container-fluid p-0">
            @yield('content')
        </div>
    </div>

    <footer class="footer-custom">
        <div class="container-fluid p-0">
            <div class="row g-4">
                <div class="col-md-5 d-flex align-items-start">
                    <img src="{{ asset('images/jkb.png') }}" alt="Logo JKB Footer" width="65" class="me-4">
                    <div>
                        <p class="mb-2 fw-bold" style="font-size: 1.1rem; letter-spacing: 0.5px;">E - Learning PNC</p>
                        <p class="m-0 text-white-50" style="font-size: 0.8rem; line-height: 1.6;">
                            Jl. Dr. Soetomo No. 1 Sidakaya, Cilacap<br>
                            Jurusan Komputer dan Bisnis<br>
                            Politeknik Negeri Cilacap
                        </p>
                    </div>
                </div>

                <div class="col-md-4 ms-auto col-6 col-sm-6">
                    <div class="footer-title">Tentang Kami</div>
                    <a href="https://pnc.ac.id" target="_blank">Politeknik Negeri Cilacap</a>
                    <a href="https://jkb.pnc.ac.id/">Jurusan Komputer dan Bisnis</a>
                </div>

                <div class="col-md-3 col-6 col-sm-6">
                    <div class="footer-title">Link</div>
                    <a href="https://ejournal.pnc.ac.id/">E-Journal</a>
                    <a href="http://127.0.0.1:8000/">E-Learning</a>
                    <a href="https://digilib.pnc.ac.id/">Digital Library</a>
                    <a href="https://github.com/Rfhasibuan99">Repository</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>