@extends('Dosen.layout.template')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Tambah Tugas Kuliah</h4>
            <p class="text-muted small">Buat dan publikasikan tugas baru untuk mahasiswa Anda berdasarkan jadwal hari ini.</p>
        </div>
        <a href="{{ route('Dosen.Jadwal.index') }}" class="btn btn-secondary btn-sm rounded-2 shadow-sm">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form action="{{ route('Dosen.tugas.post') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-12">
                        <label id="label_jadwal" for="id_jadwal" class="form-label fw-bold text-secondary">Jadwal / Mata Kuliah Hari Ini <span class="text-danger">*</span></label>
                        <select class="form-select @error('id_jadwal') is-invalid @enderror" id="id_jadwal" name="id_jadwal" required onchange="isiDetailJadwal()">
                            <option value="" selected disabled>-- Pilih Mata Kuliah Hari Ini --</option>
                            @isset($jadwal)
                                @foreach($jadwal as $j)
                                    <option value="{{ $j->id_jadwal }}" 
                                            data-kelas="{{ $j->kelas }}" 
                                            data-hari="{{ $j->hari }}">
                                        {{ $j->matakuliah ?? $j->nama_matkul ?? 'Mata Kuliah' }} ({{ $j->jam ?? $j->jam_mulai ?? '' }})
                                    </option>
                                @endforeach
                            @endisset
                        </select>
                        @error('id_jadwal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="kelas_info" class="form-label fw-bold text-secondary">Kelas</label>
                        <input type="text" class="form-control bg-light" id="kelas_info" placeholder="Pilih mata kuliah terlebih dahulu" readonly>
                    </div>

                    <div class="col-md-6">
                        <label for="hari_info" class="form-label fw-bold text-secondary">Hari Kuliah</label>
                        <input type="text" class="form-control bg-light" id="hari_info" placeholder="Pilih mata kuliah terlebih dahulu" readonly>
                    </div>

                    <div class="col-md-12">
                        <label for="judul_tugas" class="form-label fw-bold text-secondary">Judul Tugas <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('judul_tugas') is-invalid @enderror" id="judul_tugas" name="judul_tugas" value="{{ old('judul_tugas') }}" placeholder="Contoh: Tugas 1 - CRUD Laravel" required>
                        @error('judul_tugas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label for="deskripsi" class="form-label fw-bold text-secondary">Deskripsi / Petunjuk Tugas <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="5" placeholder="Tuliskan instruksi pengerjaan tugas secara rinci di sini..." required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="deadline" class="form-label fw-bold text-secondary">Batas Waktu (Deadline) <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control @error('deadline') is-invalid @enderror" id="deadline" name="deadline" value="{{ old('deadline') }}" required>
                        @error('deadline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="file_lampiran" class="form-label fw-bold text-secondary">File Lampiran <span class="text-muted small">(Opsional)</span></label>
                        <input type="file" class="form-control @error('file_lampiran') is-invalid @enderror" id="file_lampiran" name="file_lampiran">
                        <div class="form-text text-muted" style="font-size: 0.75rem;">Format diperbolehkan: PDF, DOCX, ZIP (Maksimal ukuran berkas 10MB)</div>
                        @error('file_lampiran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 text-end mt-4">
                        <button type="reset" class="btn btn-light px-4 me-2 rounded-2" onclick="bersihkanDetailJadwal()">Reset</button>
                        <button type="submit" class="btn btn-primary px-4 rounded-2 shadow-sm" style="background-color: #00569c; border-color: #00569c;">
                            <i class="bi bi-save me-2"></i> Simpan Tugas
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>

    function isiDetailJadwal() {
        const selectElement = document.getElementById('id_jadwal');
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        
        const kelas = selectedOption.getAttribute('data-kelas');
        const hari = selectedOption.getAttribute('data-hari');
        
        document.getElementById('kelas_info').value = kelas ? kelas : '';
        document.getElementById('hari_info').value = hari ? hari : '';
    }

    function bersihkanDetailJadwal() {
        document.getElementById('kelas_info').value = '';
        document.getElementById('hari_info').value = '';
    }

    window.addEventListener('DOMContentLoaded', (event) => {
        if(document.getElementById('id_jadwal').value !== "") {
            isiDetailJadwal();
        }
    });
</script>
@endsection