@extends('Dosen.layout.template')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark m-0">Jadwal Kuliah Hari Ini</h4>
            <p class="text-muted small m-0">Hari: <b>{{ $hariIni }}</b> | Dosen: {{ $dosen->nama_dosen }}</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 p-4">
        @if($jadwalMengajar->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-calendar-x text-muted fs-1"></i>
                <p class="text-muted mt-2">Tidak ada jadwal mengajar untuk Anda pada hari {{ $hariIni }}.</p>
            </div>
        @else
            <div class="d-flex flex-column gap-3">
                @foreach($jadwalMengajar as $item)
                    @php 
                        $idJadwal = $item->id_jadwal ?? null;
                        $isBerjalan = in_array($idJadwal, $sesiAktif ?? []); 
                    @endphp
                    
                    @if($idJadwal)
                        <div class="card border-0 rounded-3 p-3 bg-light shadow-sm" style="border-left: 5px solid {{ $isBerjalan ? '#28a745' : '#00569c' }} !important;">
                            <div class="row align-items-center">
                                <div class="col-md-7">
                                    <span class="badge bg-secondary mb-2">{{ $item->kelas }}</span>
                                    <h5 class="fw-bold text-dark mb-2">{{ $item->matakuliah ?? 'Mata Kuliah' }}</h5>
                                    <div class="d-flex gap-3 text-muted small">
                                        <span><i class="bi bi-clock me-1 text-primary"></i> {{ $item->jam }} WIB</span>
                                        <span><i class="bi bi-geo-alt me-1 text-primary"></i> Ruang {{ $item->ruangan }}</span>
                                    </div>
                                </div>
                                <div class="col-md-5 text-md-end mt-3 mt-md-0">
                                    @if($isBerjalan)
                                        <span class="badge bg-success px-3 py-2 me-2 rounded-2 mb-2 mb-sm-0">Sedang Berlangsung</span>
                                    @endif
                                    
                                    <a href="{{ route('Dosen.absensi', $idJadwal) }}" class="btn btn-sm btn-primary px-3 py-2 fw-semibold shadow-sm me-1">
                                        <i class="bi bi-door-open me-1"></i> Masuk Kelas
                                    </a>

                                    @if($item->id_tugas)
                                        <a href="{{ route('Dosen.periksa_tugas', $item->id_tugas) }}" class="btn btn-sm btn-warning text-dark px-3 py-2 fw-semibold shadow-sm">
                                            <i class="bi bi-journal-check me-1"></i> Periksa Tugas
                                        </a>
                                    @else
                                        <button class="btn btn-sm btn-outline-secondary px-3 py-2 fw-semibold" disabled title="Belum ada tugas dibuat">
                                            <i class="bi bi-journal-x me-1"></i> No Tugas
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection