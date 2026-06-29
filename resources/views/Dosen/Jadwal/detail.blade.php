@extends('Dosen.layout.template')

@section('content')
<div class="container-fluid px-4 py-3">
    <div class="mb-3">
        <a href="{{ route('Dosen.jadwal.index') }}" class="btn btn-sm btn-light text-secondary fw-semibold shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Jadwal
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background-color: #ffffff;">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-info text-white mb-2 px-3 py-1.5 fs-7 rounded-2">
                    Kelas: {{ $jadwal->kelas }}
                </span>
                <h4 class="fw-bold text-dark mb-3">{{ $jadwal->matakuliah ?? $jadwal->nama_matkul }}</h4>
                
                <div class="row row-cols-1 row-cols-sm-3 g-3 text-muted small">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-clock-history text-info fs-5"></i>
                        <div>
                            <span class="d-block text-black-50 extra-small text-uppercase fw-bold">Waktu</span>
                            <span class="fw-semibold text-dark">{{ $jadwal->hari }}, {{ $jadwal->jam }} WIB</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-geo-alt-fill text-info fs-5"></i>
                        <div>
                            <span class="d-block text-black-50 extra-small text-uppercase fw-bold">Ruangan</span>
                            <span class="fw-semibold text-dark">{{ $jadwal->ruangan ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-bookmark-check-fill text-info fs-5"></i>
                        <div>
                            <span class="d-block text-black-50 extra-small text-uppercase fw-bold">Bobot</span>
                            <span class="fw-semibold text-dark">{{ $jadwal->sks ?? '0' }} SKS</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 d-flex flex-column gap-2 justify-content-md-end align-items-md-end mt-3 mt-md-0">
                <button type="button" class="btn btn-danger text-white fw-bold px-4 py-2 w-100 rounded-3 shadow-sm style-btn" style="max-width: 220px;">
                    <i class="bi bi-play-circle me-2"></i>Buka Perkuliahan
                </button>
                <button type="button" class="btn btn-secondary text-white fw-semibold px-4 py-2 w-100 rounded-3 shadow-sm style-btn" style="max-width: 220px;" disabled>
                    <i class="bi bi-stop-circle me-2"></i>Tutup Perkuliahan
                </button>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4" style="background-color: #ffffff;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold m-0 text-dark">Daftar Mahasiswa Kelas</h5>
                <p class="text-muted small m-0">Total: {{ $mahasiswa->count() }} Mahasiswa terdaftar</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle border-0">
                <thead class="table-light text-secondary small fw-bold">
                    <tr>
                        <th class="border-0 text-center" style="width: 60px;">No</th>
                        <th class="border-0" style="width: 120px;">NIM</th>
                        <th class="border-0">Nama Lengkap</th>
                        <th class="border-0 text-center" style="width: 150px;">Status Presensi</th>
                    </tr>
                </thead>
                <tbody class="small text-dark">
                    @if($mahasiswa->isEmpty())
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada mahasiswa di kelas ini.</td>
                        </tr>
                    @else
                        @foreach($mahasiswa as $index => $mhs)
                            <tr>
                                <td class="text-center fw-bold text-secondary">{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $mhs->nim }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-person-circle text-secondary fs-5"></i>
                                        <span>{{ $mhs->nama_mahasiswa }}</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    {{-- Status ini nanti bisa dinamis jika sudah digabung dengan tabel absensi --}}
                                    <span class="badge bg-light text-muted border px-2 py-1.5 rounded">
                                        Belum Absen
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .extra-small {
        font-size: 0.7rem;
    }
    .style-btn {
        transition: all 0.2s ease-in-out;
    }
    .style-btn:hover:not(:disabled) {
        transform: translateY(-1px);
        filter: brightness(95%);
    }
    table th {
        background-color: #f8f9fa !important;
        padding: 12px 8px !important;
    }
    table td {
        padding: 14px 8px !important;
        border-bottom: 1px solid #f1f3f5 !important;
    }
</style>
@endsection
