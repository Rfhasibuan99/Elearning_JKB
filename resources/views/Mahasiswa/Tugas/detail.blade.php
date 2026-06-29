@extends('Mahasiswa.layout.template')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2"></i>Rincian Tugas Kuliah</h5>
                </div>
                <div class="card-body p-4">
                    <table class="table table-borderless">
                        <tr>
                            <td class="fw-bold" style="width: 30%">Mata Kuliah</td>
                            <td>: {{ $tugas->matakuliah }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Judul Tugas</td>
                            <td>: {{ $tugas->judul_tugas }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Batas Waktu (Deadline)</td>
                            <td>: <span class="text-danger fw-bold">{{ \Carbon\Carbon::parse($tugas->deadline)->translatedFormat('d F Y, H:i') }} WIB</span></td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Deskripsi Tugas</td>
                            <td>: {!! nl2br(e($tugas->deskripsi ?? 'Tidak ada deskripsi tambahan.')) !!}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-secondary text-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-upload me-2"></i>Form Pengumpulan</h5>
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="p-3 bg-light rounded border mb-4">
                        <div class="row text-center">
                            <div class="col-md-6 border-end">
                                <small class="text-muted d-block">Status Pengumpulan</small>
                                <span class="badge {{ isset($pengumpulan) && $pengumpulan->status === 'Selesai' ? 'bg-success' : 'bg-warning text-dark' }} fs-6 mt-1">
                                    {{ $pengumpulan->status ?? 'Belum Mengumpulkan' }}
                                </span>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">Nilai Diperoleh</small>
                                <span class="fw-bold fs-4 text-dark">{{ $pengumpulan->nilai ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    @if(isset($pengumpulan) && $pengumpulan->file_tugas)
                        <div class="alert alert-info d-flex align-items-center mb-4">
                            <i class="bi bi-file-check fs-4 me-2"></i>
                            <div>
                                Anda sudah mengumpulkan berkas: 
                                <a href="{{ asset('uploads/tugas/' . $pengumpulan->file_tugas) }}" target="_blank" class="fw-bold text-decoration-none text-dark">{{ $pengumpulan->file_tugas }}</a>
                                <br><small class="text-muted">Dikirim pada: {{ \Carbon\Carbon::parse($pengumpulan->tanggal_kirim)->translatedFormat('d F Y, H:i') }} WIB</small>
                            </div>
                        </div>
                    @endif

                    @if(\Carbon\Carbon::now()->lt(\Carbon\Carbon::parse($tugas->deadline)))
                        <form action="{{ route('Mahasiswa.tugas.submit', $tugas->id_tugas) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="file_tugas" class="form-label fw-bold">Pilih Berkas Tugas</label>
                                <input type="file" name="file_tugas" id="file_tugas" class="form-control" required>
                                <small class="text-muted">Format yang diizinkan: PDF, ZIP, RAR, DOC, DOCX (Maks 5MB)</small>
                            </div>
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('Mahasiswa.tugas') }}" class="btn btn-outline-secondary px-4">Kembali</a>
                                <button type="submit" class="btn btn-primary px-4">Kumpulkan Berkas</button>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-danger text-center mb-0">
                            <i class="bi bi-exclamation-octagon me-2"></i>Tombol pengumpulan ditutup karena sudah melewati batas waktu pengerjaan.
                        </div>
                        <div class="text-start mt-3">
                            <a href="{{ route('Mahasiswa.tugas') }}" class="btn btn-outline-secondary px-4">Kembali</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection