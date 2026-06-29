@extends('Dosen.layout.template')

@section('content')
<div class="container-fluid px-4 py-3">
    <div class="mb-3">
        <a href="{{ route('Dosen.Jadwal.index') }}" class="btn btn-sm btn-light text-secondary fw-semibold shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Jadwal
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background-color: #ffffff;">
        <div class="row align-items-center">
            <div class="col-md-6">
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

            <div class="col-md-6 d-flex flex-column flex-sm-row gap-2 justify-content-md-end align-items-center mt-3 mt-md-0">
                
                @if($sesi && $sesi->status === 'aktif')
                    <button type="button" class="btn btn-info text-white fw-bold px-4 py-2 w-100 rounded-3 shadow-sm style-btn" style="max-width: 220px;" data-bs-toggle="modal" data-bs-target="#qrCodeModal">
                        <i class="bi bi-qr-code-scan me-2"></i> Tampilkan QR Code
                    </button>
                @endif

                <div class="d-flex flex-column gap-2 w-100" style="max-width: 220px;">
                    @if(!$sesi || $sesi->status !== 'aktif')
                        <form action="{{ route('Dosen.kuliah.mulai', $jadwal->id_jadwal) }}" method="POST" class="w-100">
                            @csrf
                            <button type="submit" class="btn btn-danger text-white fw-bold px-4 py-2 w-100 rounded-3 shadow-sm style-btn">
                                <i class="bi bi-play-circle me-2"></i>Buka Perkuliahan
                            </button>
                        </form>
                        <button type="button" class="btn btn-secondary text-white fw-semibold px-4 py-2 w-100 rounded-3 shadow-sm style-btn" disabled>
                            <i class="bi bi-stop-circle me-2"></i>Tutup Perkuliahan
                        </button>
                    @else
                        <button type="button" class="btn btn-secondary text-white fw-semibold px-4 py-2 w-100 rounded-3 shadow-sm style-btn" disabled>
                            <i class="bi bi-play-circle me-2"></i>Perkuliahan Aktif
                        </button>
                        <form action="{{ route('Dosen.kuliah.akhiri', $jadwal->id_jadwal) }}" method="POST" class="w-100">
                            @csrf
                            <button type="submit" class="btn btn-dark text-white fw-bold px-4 py-2 w-100 rounded-3 shadow-sm style-btn">
                                <i class="bi bi-stop-circle me-2"></i>Tutup Perkuliahan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4" style="background-color: #ffffff;">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold m-0 text-dark">Daftar Mahasiswa Kelas</h5>
                <p class="text-muted small m-0">Total: {{ $mahasiswa->count() }} Mahasiswa terdaftar</p>
            </div>
            
            @if(!$mahasiswa->isEmpty())
                <button type="button" id="btnHadirSemua" class="btn btn-success btn-sm fw-bold px-3 py-2 rounded-3 shadow-sm style-btn" onclick="hadirkanSemuaMhs()">
                    <i class="bi bi-check-all fs-6 me-1"></i> Hadirkan Semua Mahasiswa
                </button>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle border-0">
                <thead class="table-light text-secondary small fw-bold">
                    <tr>
                        <th class="border-0 text-center" style="width: 60px;">No</th>
                        <th class="border-0" style="width: 120px;">NIM</th>
                        <th class="border-0">Nama Lengkap</th>
                        <th class="border-0 text-center" style="width: 240px;">Status Presensi / Aksi Manual</th>
                    </tr>
                </thead>
                <tbody class="small text-dark">
                    @if($mahasiswa->isEmpty())
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada mahasiswa di kelas ini.</td>
                        </tr>
                    @else
                        @foreach($mahasiswa as $index => $mhs)
                            @php
                                $statusPresensi = null;
                                if($sesi) {
                                    $checkAbsen = DB::table('kehadiran')
                                        ->where('id_sesi', $sesi->id_sesi)
                                        ->where('nim', $mhs->nim)
                                        ->first();
                                    $statusPresensi = $checkAbsen ? $checkAbsen->status : null;
                                }
                            @endphp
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
                                    <form action="{{ route('Dosen.absensi.manual') }}" method="POST" class="d-flex justify-content-center gap-1 form-presensi-manual">
                                        @csrf
                                        <input type="hidden" name="id_jadwal" value="{{ $jadwal->id_jadwal }}">
                                        <input type="hidden" name="nim" value="{{ $mhs->nim }}">
                                        
                                        <button type="submit" name="status" value="hadir" class="btn btn-xs btn-outline-success px-2 py-1 btn-hadir-mhs {{ $statusPresensi == 'hadir' ? 'active bg-success text-white' : '' }}">
                                            Hadir
                                        </button>
                                        
                                        <button type="submit" name="status" value="izin" class="btn btn-xs btn-outline-warning px-2 py-1 {{ $statusPresensi == 'izin' ? 'active bg-warning text-dark' : '' }}">
                                            Izin
                                        </button>
                                        
                                        <button type="submit" name="status" value="alpa" class="btn btn-xs btn-outline-danger px-2 py-1 {{ $statusPresensi == 'alpa' ? 'active bg-danger text-white' : '' }}">
                                            Alpa
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function hadirkanSemuaMhs() {
        if (confirm("Apakah Anda yakin ingin mengubah semua mahasiswa di kelas ini menjadi 'Hadir'?")) {
            const semuaForm = document.querySelectorAll('.form-presensi-manual');
            if (semuaForm.length === 0) return;

            const btnUtama = document.getElementById('btnHadirSemua');
            btnUtama.disabled = true;
            btnUtama.innerHTML = `<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...`;

            let indexSekarang = 0;

            function kirimAbsenOtomatis() {
                if (indexSekarang < semuaForm.length) {
                    const formAktif = semuaForm[indexSekarang];
                    const tombolHadir = formAktif.querySelector('.btn-hadir-mhs');

                    if (!tombolHadir.classList.contains('active')) {
                        const dataForm = new FormData(formAktif);
                        dataForm.append('status', 'hadir');

                        fetch(formAktif.action, {
                            method: 'POST',
                            body: dataForm,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(() => {
                            indexSekarang++;
                            kirimAbsenOtomatis();
                        })
                        .catch(() => {
                            indexSekarang++;
                            kirimAbsenOtomatis();
                        });
                    } else {
                        indexSekarang++;
                        kirimAbsenOtomatis();
                    }
                } else {
                    window.location.reload();
                }
            }

            kirimAbsenOtomatis();
        }
    }
</script>

<style>
    .extra-small { font-size: 0.7rem; }
    .style-btn { transition: all 0.2s ease-in-out; }
    .style-btn:hover:not(:disabled) { transform: translateY(-1px); filter: brightness(95%); }
    table th { background-color: #f8f9fa !important; padding: 12px 8px !important; }
    table td { padding: 14px 8px !important; border-bottom: 1px solid #f1f3f5 !important; }
    .btn-xs { font-size: 0.75rem; padding: 3px 8px; border-radius: 4px; font-weight: 600; min-width: 55px; }
</style>
@endsection

@if($sesi && $sesi->status === 'aktif')
<div class="modal fade" id="qrCodeModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="qrCodeModalLabel" aria-hidden="true" style="z-index: 99999;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-0 bg-light rounded-top-4 py-3">
                <h5 class="modal-title fw-bold text-dark" id="qrCodeModalLabel">
                    <i class="bi bi-qr-code-scan text-info me-2"></i> QR Code Presensi Mahasiswa
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <p class="text-muted small mb-3">Minta mahasiswa untuk memindai QR Code di bawah ini melalui aplikasi mereka untuk mencatat kehadiran secara otomatis.</p>
                
                <div class="d-inline-block bg-white p-3 border rounded-4 shadow-sm mb-3">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data={{ $jadwal->id_jadwal }}_{{ $sesi->id_sesi }}" alt="QR Code Presensi Kelas" style="width: 220px; height: 220px;" class="img-fluid">
                </div>
                
                <h6 class="fw-bold text-secondary mb-0">ID Sesi: <span class="text-primary">#{{ $sesi->id_sesi }}</span></h6>
                <span class="badge bg-success-subtle text-success mt-2 px-3 py-1.5 border border-success-subtle rounded-pill">Status: Perkuliahan Aktif</span>
            </div>
            <div class="modal-footer border-0 bg-light rounded-bottom-4 py-2">
                <button type="button" class="btn btn-secondary btn-sm fw-semibold px-4 py-2 rounded-3 shadow-sm style-btn" data-bs-dismiss="modal">Tutup Popup</button>
            </div>
        </div>
    </div>
</div>
@endif