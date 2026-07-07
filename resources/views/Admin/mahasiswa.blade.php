@extends('Admin.layout.template')

@section('content')
<style>
    #prodiContainer { overflow: visible !important; }
    .prodi-card { position: relative; transition: z-index 0.3s; }
    .prodi-card:hover { z-index: 10; }
    .shadow-hover { transition: all 0.3s ease-in-out; background: #fff; }
    .shadow-hover:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }
    .dropdown-menu { min-width: 180px; animation: fadeIn 0.2s ease-out; z-index: 1000; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .search-wrapper { max-width: 400px; }
    .prodi-link { cursor: pointer; }
</style>

<div class="container-fluid py-2">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Cari Data Mahasiswa</h4>
            <p class="text-muted small mb-0">Pilih program studi dan angkatan untuk melihat daftar mahasiswa.</p>
        </div>
        <a href="{{ route('Mahasiswa.tambah') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>Tambah Mahasiswa
        </a>
    </div>

    <div class="row mb-4">
        <div class="col-md-5">
            <div class="input-group bg-white rounded-pill shadow-sm px-3 py-1 border search-wrapper">
                <span class="input-group-text bg-transparent border-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control border-0 shadow-none" placeholder="Cari Prodi atau Angkatan...">
            </div>
        </div>
    </div>

    <div class="row g-4" id="prodiContainer">
        @php
            $prodiData = [
                ['name' => 'Teknik Informatika', 'code' => 'Teknik Informatika', 'img' => 'Ti.png', 'level' => 'Diploma Tiga', 'desc' => 'Software development & programming.', 'years' => [2024, 2025]],
                ['name' => 'Teknik Rekayasa Perangkat Lunak', 'code' => 'Teknik Rekayasa Perangkat Lunak', 'img' => 'trpl.png', 'level' => 'Diploma Empat', 'desc' => 'Advanced software engineering & architecture.', 'years' => [2024, 2025]],
                ['name' => 'Rekayasa Keamanan Siber', 'code' => 'Rekayasa Keamanan Siber', 'img' => 'rks.png', 'level' => 'Diploma Empat', 'desc' => 'Cyber security & data encryption.', 'years' => [2024, 2025]],
                ['name' => 'Teknik Rekayasa Multimedia', 'code' => 'Teknik Rekayasa Multimedia', 'img' => 'trm.png', 'level' => 'Diploma Empat', 'desc' => 'Creative design & multimedia tech.', 'years' => [2024, 2025]],
                ['name' => 'Akuntansi Lembaga Keuangan Syariah', 'code' => 'Akuntansi Lembaga Keuangan Syariah', 'img' => 'alks.png', 'level' => 'Diploma Empat', 'desc' => 'Sharia financial governance.', 'years' => [2024, 2025]]
            ];
        @endphp

        @foreach($prodiData as $p)
        <div class="col-12 col-md-6 col-lg-4 prodi-card">
            <div class="card shadow-sm border-0 rounded-4 p-4 h-100 shadow-hover prodi-link" style="cursor:pointer;" onmouseover="this.style.opacity='0.95'" onmouseout="this.style.opacity='1'">
                <div class="row g-3">
                    <div class="col-3 text-center">
                        <img src="{{ asset('images/prodi/'.$p['img']) }}" alt="{{ $p['code'] }}" class="img-fluid" style="width: 70px;">
                    </div>
                    <div class="col-9 d-flex flex-column">
                        <h5 class="fw-bold m-0 mb-1 prodi-title" style="font-size: 1rem;">{{ $p['name'] }}</h5>
                        <div class="mb-2">
                            <span class="badge bg-light text-dark rounded-pill border small">
                                <i class="bi bi-mortarboard me-1"></i> {{ $p['level'] }}
                            </span>
                        </div>
                        <p class="text-muted small mb-3">{{ $p['desc'] }}</p>

                        <div class="mt-auto">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-primary rounded-pill px-4 dropdown-toggle shadow-sm w-100" type="button" data-bs-toggle="dropdown">
                                    Mahasiswa {{ $p['code'] }}
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 mt-2">
                                    @foreach($p['years'] as $thn)
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('Admin.data_mahasiswa', ['prodi' => $p['code'], 'angkatan' => $thn]) }}">
                                            <i class="bi bi-calendar3 me-2 text-primary"></i> Angkatan {{ $thn }}
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        let cards = document.querySelectorAll('.prodi-card');
        cards.forEach(card => {
            let text = card.textContent.toLowerCase();
            card.style.display = text.includes(value) ? "" : "none";
        });
    });
</script>
@endsection