@extends('Dosen.layout.template')

@section('content')
<div class="container-fluid">
    
    @if(!$tugas)
        <div class="text-center py-5 bg-white rounded-3 shadow-sm my-4">
            <div class="mb-3">
                <i class="bi bi-clipboard-x text-secondary" style="font-size: 4rem;"></i>
            </div>
            <h5 class="fw-bold text-dark">Belum Ada Tugas Kuliah</h5>
            <p class="text-muted small mb-3">Anda belum membuat atau memberikan tugas apa pun saat ini.</p>
            <a href="{{ route('Dosen.tugas') }}" class="btn btn-primary btn-sm rounded-2">
                <i class="bi bi-plus-circle me-1"></i> Buat Tugas Baru
            </a>
        </div>
    @else
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-1">Periksa Tugas Kuliah</h4>
                <p class="text-muted small">
                    Mata Kuliah: <span class="fw-bold text-primary">{{ $tugas->judul_tugas }}</span> | 
                    Kelas: <span class="badge bg-secondary">{{ $tugas->kelas }}</span>
                </p>
            </div>
            <a href="{{ route('Dosen.Jadwal.index') }}" class="btn btn-secondary btn-sm rounded-2 shadow-sm">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Jadwal
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold text-secondary">
                    <i class="bi bi-people me-2"></i>Daftar Pengumpulan Mahasiswa
                </h6>
                <span class="badge bg-light text-dark border">Total: {{ $daftarPengumpulan->count() }} Mahasiswa</span>
            </div>
            
            <div class="table-responsive p-3">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th width="5%">No</th>
                            <th>NIM</th>
                            <th>Nama Lengkap</th>
                            <th>Tanggal Kirim</th>
                            <th>File Tugas</th>
                            <th>Status Penilaian</th>
                            <th>Nilai</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarPengumpulan as $index => $p)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark">{{ $p->nim }}</td>
                                <td>{{ $p->nama_mahasiswa }}</td>
                                <td>
                                    @if($p->tanggal_kirim)
                                        <span class="text-dark small">
                                            <i class="bi bi-calendar-event me-1 text-muted"></i>
                                            {{ \Carbon\Carbon::parse($p->tanggal_kirim)->isoFormat('D MMMM YYYY') }}
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i> Pukul {{ \Carbon\Carbon::parse($p->tanggal_kirim)->format('H:i') }} WIB
                                        </small>
                                    @else
                                        <span class="text-danger small"><i class="bi bi-dash-circle me-1"></i> Waktu tidak tercatat</span>
                                    @endif
                                </td>
                                <td>
                                    @if($p->file_tugas)
                                        <a href="{{ asset('uploads/tugas_mahasiswa/' . $p->file_tugas) }}" class="btn btn-sm btn-outline-primary rounded-2 py-1 px-2" target="_blank">
                                            <i class="bi bi-download me-1"></i> Unduh Berkas
                                        </a>
                                    @else
                                        <span class="text-muted small italic">Tidak ada file lampiran</span>
                                    @endif
                                </td>
                                <td>
                                    @if($p->status == 'Selesai' || !empty($p->nilai))
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1.5 rounded-2">
                                            <i class="bi bi-check-all me-1"></i> Selesai
                                        </span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2 py-1.5 rounded-2">
                                            <i class="bi bi-hourglass-split me-1"></i> Belum Dinilai
                                        </span>
                                    @endif
                                </td>
                                <td class="fw-bold fs-5 text-primary">
                                    {{ $p->nilai ?? '-' }}
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-primary btn-sm rounded-2 shadow-sm me-1" data-bs-toggle="modal" data-bs-target="#modalNilai{{ $p->id_pengumpulan }}">
                                        <i class="bi bi-pencil-square me-1"></i> {{ !empty($p->nilai) ? 'Ubah Nilai' : 'Beri Nilai' }}
                                    </button>
                                    <button class="btn btn-light btn-sm rounded-2 border shadow-sm" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $p->id_pengumpulan }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <div class="mb-3">
                                        <i class="bi bi-folder-x text-warning" style="font-size: 3.5rem;"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark">Belum Ada Pengumpulan</h6>
                                    <p class="text-muted small mb-0">Mahasiswa pada kelas {{ $tugas->kelas }} belum ada yang mengirimkan jawaban tugas ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

@if($tugas)
    @foreach($daftarPengumpulan as $p)
        <div class="modal fade" id="modalNilai{{ $p->id_pengumpulan }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <h6 class="modal-title fw-bold"><i class="bi bi-pen me-2 text-primary"></i>Input Nilai - {{ $p->nama_mahasiswa }}</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('Dosen.simpan_nilai_tugas', $p->id_pengumpulan) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary">Masukkan Nilai Akhir (0 - 100)</label>
                                <input type="number" class="form-control form-control-lg text-center fw-bold" name="nilai" value="{{ $p->nilai }}" min="0" max="100" required placeholder="Contoh: 85">
                                <small class="text-muted d-block mt-2">Menyimpan nilai akan otomatis mengubah status pengumpulan menjadi <span class="badge bg-success">Selesai</span>.</small>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-0">
                            <button type="button" class="btn btn-light btn-sm rounded-2" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success btn-sm rounded-2 px-3">Simpan Nilai</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalDetail{{ $p->id_pengumpulan }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <h6 class="modal-title fw-bold text-dark"><i class="bi bi-person-badge me-2 text-primary"></i>Detail Pengirim Berkas</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <table class="table table-striped mb-0 small">
                            <tr>
                                <th width="40%" class="ps-3 py-3 text-secondary">NIM Pengirim</th>
                                <td class="fw-bold py-3 text-dark">{{ $p->nim }}</td>
                            </tr>
                            <tr>
                                <th class="ps-3 py-3 text-secondary">Nama Mahasiswa</th>
                                <td class="py-3 text-dark">{{ $p->nama_mahasiswa }}</td>
                            </tr>
                            <tr>
                                <th class="ps-3 py-3 text-secondary">Kelas / Kelompok</th>
                                <td class="py-3"><span class="badge bg-secondary">{{ $p->kelas }}</span></td>
                            </tr>
                            <tr>
                                <th class="ps-3 py-3 text-secondary">Waktu Unggah Berkas</th>
                                <td class="py-3 text-dark">
                                    {{ $p->tanggal_kirim ? \Carbon\Carbon::parse($p->tanggal_kirim)->isoFormat('dddd, D MMMM YYYY - HH:i') . ' WIB' : '-' }}
                                </td>
                            </tr>
                            <tr>
                                <th class="ps-3 py-3 text-secondary">Nama Berkas Fisik</th>
                                <td class="py-3 text-break text-muted"><code>{{ $p->file_tugas ?? 'Tidak ada file' }}</code></td>
                            </tr>
                            <tr>
                                <th class="ps-3 py-3 text-secondary">Status Penilaian</th>
                                <td class="py-3">
                                    <span class="badge {{ (!empty($p->nilai)) ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ (!empty($p->nilai)) ? 'Selesai' : 'Belum Dinilai' }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-secondary btn-sm rounded-2 px-4" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(function(modal) {
                document.body.appendChild(modal);
            });
        });
    </script>
@endif
@endsection