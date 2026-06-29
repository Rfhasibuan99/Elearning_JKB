@extends ('Mahasiswa.layout.template')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark m-0" style="font-family: 'Times New Roman', Times, serif; font-style: italic;">Dosen Jurusan Komputer dan Bisnis</h3>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        @forelse($dosen as $dsn)
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-3 text-center overflow-hidden">
                    <a href="{{ route('Mahasiswa.detail_dosen', $dsn->id_dosen ?? $dsn->id) }}" class="p-4 d-flex justify-content-center align-items-center text-decoration-none" style="background-color: #fcc419; min-height: 200px; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                        @if($dsn->gambar)
                            <img src="{{ asset('images/dosen/' . $dsn->gambar) }}" alt="{{ $dsn->nama_dosen }}" class="img-fluid rounded object-fit-cover shadow-sm" style="max-height: 160px; width: auto;">
                        @else
                            <i class="bi bi-person-fill text-white" style="font-size: 6rem;"></i>
                        @endif
                    </a>
                    <div class="card-body bg-light pt-3 pb-2">
                        <span class="badge bg-secondary-subtle text-secondary px-2 py-1 mb-1 rounded" style="font-size: 0.75rem;">Dosen</span>
                        <h6 class="card-title fw-bold text-dark mb-1 text-truncate">
                            <a href="{{ route('Mahasiswa.detail_dosen', $dsn->id_dosen ?? $dsn->id) }}" class="text-dark text-decoration-none hover-primary">{{ $dsn->nama_dosen }}</a>
                        </h6>
                        <p class="card-text text-muted font-monospace small mb-0">Nidn/Nip : {{ $dsn->nidn }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted">
                <i class="bi bi-folder-x fs-1 d-block mb-2"></i>
                Belum ada data dosen terdaftar.
            </div>
        @endforelse
    </div>
</div>
@endsection