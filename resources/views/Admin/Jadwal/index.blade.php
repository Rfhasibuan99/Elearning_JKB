@extends('Admin.layout.template')

@section('content')
<style>
    .status-badge { font-size: 0.75rem; padding: 4px 12px; border-radius: 20px; font-weight: bold; }
    .status-running { background-color: #28a745; color: white; }
    .status-waiting { background-color: #ffc107; color: #212529; }
    .status-ended { background-color: #dc3545; color: white; }
    .card-jadwal { border-left: 5px solid #00B4D8; transition: all 0.2s; }
    .card-jadwal:hover { transform: translateX(5px); }
    .btn-edit { background-color: #ffc107; color: #212529; border: none; font-size: 0.8rem; }
    .btn-hapus { background-color: #dc3545; color: white; border: none; font-size: 0.8rem; }
    .kelas-header { background-color: #e3f2fd; color: #0d47a1; border-radius: 8px; }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-0">Jadwal Kuliah</h4>
            <p class="text-muted small">Manajemen waktu perkuliahan mahasiswa berdasarkan kelas</p>
        </div>
        <a href="{{ route('Admin.Jadwal.tambah') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>Tambah Jadwal
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        @forelse($jadwalKuliahPerKelas as $namaKelas => $daftarJadwal)
        <div class="col-12 mt-4">
            <div class="kelas-header p-3 mb-3 shadow-sm d-flex align-items-center">
                <i class="bi bi-tags-fill me-2 h5 mb-0"></i>
                <h5 class="fw-bold m-0">Kelas {{ $namaKelas }}</h5>
            </div>
            
            <div class="row g-3">
                @foreach($daftarJadwal as $jadwal)
                <div class="col-12">
                    <div class="card card-jadwal shadow-sm border-0">
                        <div class="card-body p-3">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center border-end">
                                    <div class="fw-bold text-dark">
                                        @if(isset($jadwal->jam_mulai) && isset($jadwal->jam_selesai))
                                            {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}
                                        @else
                                            {{ $jadwal->jam }}
                                        @endif
                                    </div>
                                    <div class="text-muted small text-uppercase">{{ $jadwal->hari }}</div>
                                </div>
                                <div class="col-md-5 ps-4">
                                    <h6 class="fw-bold mb-1">{{ $jadwal->nama_matkul }}</h6>
                                    <div class="d-flex gap-3 text-muted small">
                                        <span><i class="bi bi-door-open me-1"></i>{{ $jadwal->ruangan }}</span>
                                        <span><i class="bi bi-people me-1"></i>Kelas {{ $jadwal->kelas }}</span>
                                        <span><i class="bi bi-journal-text me-1"></i>Prt {{ $jadwal->pertemuan_ke }}</span>
                                    </div>
                                </div>
                                <div class="col-md-2 text-center">
                                    @php
                                        $now = \Carbon\Carbon::now()->format('H:i');
                                        $statusClass = 'status-waiting';
                                        $statusText = 'Belum Mulai';

                                        if(isset($jadwal->jam_mulai) && isset($jadwal->jam_selesai)) {
                                            $jamMulai = str_replace('.', ':', $jadwal->jam_mulai);
                                            $jamSelesai = str_replace('.', ':', $jadwal->jam_selesai);
                                            
                                            if($now >= $jamMulai && $now <= $jamSelesai) {
                                                $statusClass = 'status-running'; 
                                                $statusText = 'Sedang Berlangsung';
                                            } elseif($now > $jamSelesai) {
                                                $statusClass = 'status-ended'; 
                                                $statusText = 'Telah Berakhir';
                                            }
                                        } else {
                                            $waktu = explode(' - ', $jadwal->jam);
                                            if(count($waktu) == 2) {
                                                if($now >= $waktu[0] && $now <= $waktu[1]) {
                                                    $statusClass = 'status-running'; $statusText = 'Sedang Berlangsung';
                                                } elseif($now > $waktu[1]) {
                                                    $statusClass = 'status-ended'; $statusText = 'Telah Berakhir';
                                                }
                                            }
                                        }
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                                </div>
                                <div class="col-md-3 text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('Admin.Jadwal.edit', $jadwal->id) }}" class="btn btn-sm btn-edit px-3 fw-bold shadow-sm">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <a href="{{ route('Admin.Jadwal.hapus', $jadwal->id) }}" class="btn btn-sm btn-hapus px-3 fw-bold shadow-sm" onclick="return confirm('Hapus jadwal ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5 bg-light rounded border border-dashed">
                <i class="bi bi-calendar-x h2 text-muted"></i>
                <p class="text-muted fw-semibold m-0 mt-2">Belum ada data jadwal kuliah yang tersedia.</p>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection