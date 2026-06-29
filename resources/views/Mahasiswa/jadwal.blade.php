@extends('Mahasiswa.layout.template')

@section('content')
<style>
    .bg-main-container {
        background-color: #F4F6F9;
        min-height: 80vh;
        border-radius: 12px;
    }
    .status-text-badge {
        font-size: 0.8rem;
        color: #6C757D;
    }
    .card-jadwal-figma {
        background-color: #E9ECEF !important;
        border: none !important;
        border-radius: 10px !important;
    }
    .btn-lihat-kelas {
        background-color: #4CAF50 !important;
        color: white !important;
        border: none !important;
        font-weight: 600;
        padding: 6px 20px;
        border-radius: 6px;
        font-size: 0.85rem;
        transition: background-color 0.2s;
    }
    .btn-lihat-kelas:hover {
        background-color: #43A047 !important;
        color: white !important;
    }
    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px 16px;
    }
    .info-item {
        font-size: 0.8rem;
        color: #495057;
        display: flex;
        align-items: center;
    }
    .info-item i {
        width: 20px;
        color: #6C757D;
    }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<div class="container py-4">
    <div class="bg-white p-4 shadow-sm rounded-4 bg-main-container">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-0">Jadwal Kuliah</h5>
            </div>
            
            <div class="d-flex align-items-center gap-2 bg-light p-1 rounded border">
                <input type="date" id="inputTanggal" class="form-control form-control-sm border-0 bg-transparent fw-semibold" style="width: 160px; cursor: pointer;" onchange="saringJadwalBerdasarkanTanggal(this.value)">
            </div>
        </div>

        <div class="row g-3" id="daftarJadwalContainer">
            @forelse($jadwalKuliah as $jadwal)
            <div class="col-12 elemen-jadwal-kartu" data-hari="{{ strtolower($jadwal->hari) }}">
                <div class="card card-jadwal-figma shadow-sm">
                    <div class="card-body p-3">
                        <div class="row align-items-center">
                            
                            <div class="col-md-9">
                                <h6 class="fw-bold text-dark mb-3">{{ $jadwal->nama_matkul }} ({{ $jadwal->kelas }})</h6>
                                
                                <div class="info-grid">
                                    <div class="info-item">
                                        <i class="bi bi-clock"></i> 
                                        @if(isset($jadwal->jam_mulai) && isset($jadwal->jam_selesai))
                                            {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }} WIB
                                        @else
                                            {{ $jadwal->jam }} WIB
                                        @endif
                                    </div>
                                    <div class="info-item">
                                        <i class="bi bi-layers"></i> Pertemuan {{ $jadwal->pertemuan_ke }}
                                    </div>
                                    <div class="info-item">
                                        <i class="bi bi-person"></i> {{ strtoupper($jadwal->nama_dosen) }}
                                    </div>
                                    <div class="info-item">
                                        <i class="bi bi-bookmark"></i> {{ $jadwal->sks }} SKS
                                    </div>
                                    <div class="info-item">
                                        <i class="bi bi-building"></i> {{ $jadwal->ruangan }}
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 text-md-end text-start mt-3 mt-md-0 d-flex flex-column align-items-md-end justify-content-between h-100">
                                <a href="{{ route('Mahasiswa.detail_jadwal', $jadwal->id) }}" class="btn btn-lihat-kelas d-inline-flex align-items-center gap-1 shadow-sm mb-4">
                                    Lihat Kelas <i class="bi bi-arrow-right-circle"></i>
                                </a>
                                
                                @php
                                    $statusText = isset($jadwal->status) ? $jadwal->status : 'Belum Mulai';

                                    $statusClass = 'text-muted';
                                    if (strtolower($statusText) == 'sedang berlangsung') {
                                        $statusClass = 'text-success fw-bold';
                                    } elseif (strtolower($statusText) == 'telah berakhir') {
                                        $statusClass = 'text-danger fw-bold';
                                    } elseif (strtolower($statusText) == 'belum mulai') {
                                        $statusClass = 'text-warning fw-bold';
                                    }
                                @endphp
                                <div class="status-text-badge small mt-auto">
                                    Status : <span class="{{ $statusClass }}">{{ $statusText }}</span> <i class="bi bi-calendar3"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12" id="pesanKosongBawaan">
                <div class="text-center py-5 bg-white rounded border border-dashed">
                    <i class="bi bi-calendar-x h2 text-muted"></i>
                    <p class="text-muted fw-semibold m-0 mt-2">Tidak ada data jadwal kuliah untuk Kelas {{ $kelasMahasiswa }}.</p>
                </div>
            </div>
            @endforelse

            <div class="col-12 d-none" id="pesanKosongFilter">
                <div class="text-center py-5 bg-white rounded border border-dashed">
                    <i class="bi bi-calendar-x h2 text-muted"></i>
                    <p class="text-muted fw-semibold m-0 mt-2" id="teksKosongFilter">Tidak ada jadwal perkuliahan pada tanggal ini.</p>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    const daftarNamaHari = ['minggu', 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];

    function saringJadwalBerdasarkanTanggal(nilaiTanggal) {
        if (!nilaiTanggal) return;

        const objekTanggal = new Date(nilaiTanggal);
        const indeksHari = objekTanggal.getDay();
        const namaHariTarget = daftarNamaHari[indeksHari];

        const semuaKartuJadwal = document.querySelectorAll('.elemen-jadwal-kartu');
        const pesanKosongFilter = document.getElementById('pesanKosongFilter');
        const teksKosongFilter = document.getElementById('teksKosongFilter');
        let adaDataDitampilkan = false;

        semuaKartuJadwal.forEach(kartu => {
            const hariJadwal = kartu.getAttribute('data-hari');
            if (hariJadwal === namaHariTarget) {
                kartu.classList.remove('d-none');
                adaDataDitampilkan = true;
            } else {
                kartu.classList.add('d-none');
            }
        });

        if (semuaKartuJadwal.length > 0) {
            if (adaDataDitampilkan) {
                pesanKosongFilter.classList.add('d-none');
            } else {
                teksKosongFilter.innerText = `Tidak ada jadwal perkuliahan untuk hari ${namaHariTarget.toUpperCase()} pada tanggal tersebut.`;
                pesanKosongFilter.classList.remove('d-none');
            }
        }
    }

    function setHariIni() {
        const hariIni = new Date();
        const yyyy = hariIni.getFullYear();
        let mm = hariIni.getMonth() + 1;
        let dd = hariIni.getDate();

        if (dd < 10) dd = '0' + dd;
        if (mm < 10) mm = '0' + mm;

        const formatTanggalHariIni = yyyy + '-' + mm + '-' + dd;
        document.getElementById('inputTanggal').value = formatTanggalHariIni;
        saringJadwalBerdasarkanTanggal(formatTanggalHariIni);
    }

    document.addEventListener("DOMContentLoaded", function() {
        setHariIni();
    });
</script>
@endsection