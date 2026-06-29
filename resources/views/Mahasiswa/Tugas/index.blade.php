@extends('Mahasiswa.layout.template')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-book-half me-2"></i>Daftar Tugas Kuliah</h5>
                </div>
                <div class="card-body p-4">
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th>Mata Kuliah</th>
                                    <th>Judul Tugas</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>Nilai</th>
                                    <th class="text-center" style="width: 15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daftarTugas as $key => $tugas)
                                @php
                                    $deadline = \Carbon\Carbon::parse($tugas->deadline);
                                    $sudahKirim = !empty($tugas->status_pengumpulan);
                                    $sudahDinilai = !empty($tugas->nilai_tugas);
                                    $isTerlambat = now()->gt($deadline);
                                @endphp
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td><span class="fw-semibold text-secondary">{{ $tugas->matakuliah }}</span></td>
                                    <td><span class="fw-bold text-dark">{{ $tugas->judul_tugas }}</span></td>
                                    <td>{{ $deadline->translatedFormat('d F Y, H:i') }} WIB</td>
                                    <td>
                                        @if($sudahDinilai)
                                            <span class="badge bg-success">Selesai (Dinilai)</span>
                                        @elseif($sudahKirim)
                                            <span class="badge bg-info text-dark">Diperiksa Dosen</span>
                                        @elseif($isTerlambat)
                                            <span class="badge bg-danger">Terlambat</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Belum Selesai</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="fw-bold {{ $sudahDinilai ? 'text-success' : 'text-muted' }}">
                                            {{ $tugas->nilai_tugas ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('Mahasiswa.tugas.detail', $tugas->id_tugas) }}" class="btn btn-sm {{ $sudahKirim ? 'btn-success' : 'btn-outline-primary' }} px-3 rounded-pill shadow-sm">
                                            {{ $sudahKirim ? 'Lihat Kiriman' : 'Detail & Kirim' }}
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">Tidak ada tugas kuliah yang terdaftar untuk jadwal kelas Anda.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection