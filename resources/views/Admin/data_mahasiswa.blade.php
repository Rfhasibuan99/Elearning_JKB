@extends('Admin.layout.template')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Daftar Mahasiswa {{ $prodi }}</h4>
            <p class="text-muted small mb-0">Angkatan {{ $angkatan }} - Jurusan Komputer dan Bisnis</p>
        </div>
        <a href="{{ route('Admin.mahasiswa') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @forelse($dataPerKelas as $kelas => $mahasiswas)
    <div class="card shadow-sm border-0 rounded-4 mb-5 overflow-hidden">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="mb-0 fw-bold text-primary">
                <i class="bi bi-door-open-fill me-2"></i>KELAS: {{ $kelas }}
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary small">
                        <tr>
                            <th class="text-center py-3" style="width: 60px;">NO</th>
                            <th style="width: 150px;">NIM</th>
                            <th>NAMA MAHASISWA</th>
                            <th class="text-center" style="width: 120px;">STATUS AKUN</th>
                            <th class="text-center" style="width: 160px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mahasiswas as $index => $mhs)
                        @php
                            $akunMhs = \App\Models\User::where('mahasiswa_id', $mhs->id_mahasiswa)->first();
                        @endphp
                        <tr>
                            <td class="text-center text-muted small">{{ $index + 1 }}</td>
                            <td class="fw-medium text-dark">{{ $mhs->nim }}</td>
                            <td class="fw-bold text-dark">{{ $mhs->nama_mahasiswa }}</td>
                            <td class="text-center">
                                @if($akunMhs)
                                    <span class="badge rounded-pill" style="background:#d1fae5;color:#065f46;font-size:0.72rem;">
                                        <i class="bi bi-person-check-fill me-1"></i>Sudah Ada
                                    </span>
                                @else
                                    <span class="badge rounded-pill" style="background:#fee2e2;color:#991b1b;font-size:0.72rem;">
                                        <i class="bi bi-person-x me-1"></i>Belum Ada
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group gap-2">
                                    <a href="{{ route('Mahasiswa.edit', $mhs->id_mahasiswa) }}" class="btn btn-sm btn-outline-warning rounded-3" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    @if(!$akunMhs)
                                    <button type="button"
                                        class="btn btn-sm btn-outline-success rounded-3"
                                        title="Buat Akun"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalAkunMhs"
                                        data-id="{{ $mhs->id_mahasiswa }}"
                                        data-nama="{{ $mhs->nama_mahasiswa }}"
                                        data-nim="{{ $mhs->nim }}">
                                        <i class="bi bi-person-plus-fill"></i>
                                    </button>
                                    @endif

                                    <form action="{{ route('Mahasiswa.hapus', $mhs->id_mahasiswa) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-5">
        <i class="bi bi-person-exclamation display-1 text-muted"></i>

        <p class="mt-3 text-secondary">Tidak ada data mahasiswa untuk angkatan ini.</p>
    </div>
    @endforelse
</div>

<style>
    body {
        background-color: #f8f9fa !important;
    }
    .table thead th {
        border-top: none;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .card {
        transition: transform 0.2s;
    }
    .btn-group .btn {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

{{-- Modal Buat Akun Mahasiswa --}}
<div class="modal fade" id="modalAkunMhs" tabindex="-1" aria-labelledby="modalAkunMhsLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0" style="background-color: #003366;">
                <h5 class="modal-title text-white fw-bold" id="modalAkunMhsLabel">
                    <i class="bi bi-person-plus-fill me-2"></i>Buat Akun Mahasiswa
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formAkunMhs" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 rounded-3 mb-3" style="background:#eff6ff;color:#1e40af;">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Akun akan dibuat dengan <strong>password default = NIM</strong> mahasiswa. Mahasiswa dapat menggantinya setelah login.
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold mb-1">Nama Mahasiswa</label>
                        <input type="text" id="modal-nama-mhs" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold mb-1">NIM (Password Default)</label>
                        <input type="text" id="modal-nim-mhs" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-1">
                        <label class="small fw-bold mb-1" for="modal-email-mhs">
                            Email Akun <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" name="email" id="modal-email-mhs"
                                class="form-control" placeholder="contoh: nama@email.com" required>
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
    var modalAkunMhs = document.getElementById('modalAkunMhs');
    modalAkunMhs.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        var id     = button.getAttribute('data-id');
        var nama   = button.getAttribute('data-nama');
        var nim    = button.getAttribute('data-nim');

        document.getElementById('modal-nama-mhs').value = nama;
        document.getElementById('modal-nim-mhs').value  = nim;
        document.getElementById('modal-email-mhs').value = '';

        var form = document.getElementById('formAkunMhs');
        form.action = '/admin/mahasiswa/buat-akun/' + id;
    });
</script>
@endsection