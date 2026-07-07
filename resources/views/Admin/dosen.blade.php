@extends('Admin.layout.template')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark m-0" style="font-family: 'Times New Roman', Times, serif; font-style: italic;">Dosen Jurusan Komputer dan Bisnis</h3>
        <a href="{{ route('Dosen.tambah') }}" class="btn btn-primary btn-sm px-3 rounded-pill shadow-sm">Tambah</a>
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
            @php
                $akunDosen = \App\Models\User::where('id', $dsn->user_id)->first();
            @endphp
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-3 text-center overflow-hidden">
                    <a href="{{ route('Admin.detail_dosen', $dsn->id_dosen ?? $dsn->id) }}" class="p-4 d-flex justify-content-center align-items-center text-decoration-none" style="background-color: #fcc419; min-height: 200px; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                        @if($dsn->gambar)
                            <img src="{{ asset('images/dosen/' . $dsn->gambar) }}" alt="{{ $dsn->nama_dosen }}" class="img-fluid rounded object-fit-cover shadow-sm" style="max-height: 160px; width: auto;">
                        @else
                            <i class="bi bi-person-fill text-white" style="font-size: 6rem;"></i>
                        @endif
                    </a>
                    <div class="card-body bg-light pt-3 pb-2">
                        <span class="badge bg-secondary-subtle text-secondary px-2 py-1 mb-1 rounded" style="font-size: 0.75rem;">Dosen</span>
                        <h6 class="card-title fw-bold text-dark mb-1 text-truncate">
                            <a href="{{ route('Admin.detail_dosen', $dsn->id_dosen ?? $dsn->id) }}" class="text-dark text-decoration-none hover-primary">{{ $dsn->nama_dosen }}</a>
                        </h6>
                        <p class="card-text text-muted font-monospace small mb-0">Nidn/Nip : {{ $dsn->nidn }}</p>

                        <div class="mt-3 d-flex justify-content-center">
                            @if($akunDosen)
                                <span class="badge rounded-pill" style="background:#d1fae5;color:#065f46;font-size:0.72rem;">
                                    <i class="bi bi-person-check-fill me-1"></i>Sudah Ada
                                </span>
                            @else
                                <button type="button" class="btn btn-sm btn-outline-success rounded-3" title="Buat Akun"
                                    data-bs-toggle="modal" data-bs-target="#modalAkunDosen"
                                    data-id="{{ $dsn->id_dosen }}" data-nama="{{ $dsn->nama_dosen }}" data-nidn="{{ $dsn->nidn }}">
                                    <i class="bi bi-person-plus-fill"></i>
                                </button>
                            @endif
                        </div>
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

<div class="modal fade" id="modalAkunDosen" tabindex="-1" aria-labelledby="modalAkunDosenLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0" style="background-color: #003366;">
                <h5 class="modal-title text-white fw-bold" id="modalAkunDosenLabel">
                    <i class="bi bi-person-plus-fill me-2"></i>Buat Akun Dosen
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formAkunDosen" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 rounded-3 mb-3" style="background:#eff6ff;color:#1e40af;">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Akun akan dibuat dengan <strong>password default = NIDN</strong> dosen. Dosen dapat menggantinya setelah login.
                    </div>

                    <div class="mb-3">
                        <label class="small fw-bold mb-1">Nama Dosen</label>
                        <input type="text" id="modal-nama-dosen" class="form-control bg-light" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="small fw-bold mb-1">NIDN (Password Default)</label>
                        <input type="text" id="modal-nidn-dosen" class="form-control bg-light" readonly>
                    </div>

                    <div class="mb-1">
                        <label class="small fw-bold mb-1" for="modal-email-dosen">
                            Email Akun <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" name="email" id="modal-email-dosen" class="form-control" placeholder="contoh: nama@email.com" required>
                        </div>
                        <small class="text-muted">Email ini akan digunakan untuk login.</small>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn rounded-3 text-white fw-bold" style="background-color:#003366;">
                        <i class="bi bi-check2-circle me-1"></i>Buat Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var modalElement = document.getElementById('modalAkunDosen');
        var bodyElement = document.body;

        modalElement.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var nama = button.getAttribute('data-nama');
            var nidn = button.getAttribute('data-nidn');

            document.getElementById('modal-nama-dosen').value = nama;
            document.getElementById('modal-nidn-dosen').value = nidn;
            document.getElementById('modal-email-dosen').value = '';

            var form = document.getElementById('formAkunDosen');
            form.action = '/admin/dosen/buat-akun/' + id;

            bodyElement.appendChild(modalElement);
        });
    });
</script>
@endsection