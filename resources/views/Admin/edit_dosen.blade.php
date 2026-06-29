@extends('Admin.layout.template')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark m-0" style="font-family: 'Times New Roman', Times, serif; font-style: italic;">Edit Profil Dosen</h3>
        <a href="{{ route('Admin.dosen') }}" class="btn btn-secondary btn-sm px-3 rounded-pill shadow-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="row g-0">
            {{-- SISI KIRI: DISPLAY FOTO UTAMA --}}
            <div class="col-md-4 text-center d-flex flex-column justify-content-center align-items-center p-4" style="background-color: #fcc419; min-height: 350px;">
                <div class="position-relative mb-3">
                    @if($dosen->gambar)
                        <img id="preview-foto" src="{{ asset('images/dosen/' . $dosen->gambar) }}" alt="{{ $dosen->nama_dosen }}" class="img-fluid rounded shadow border border-white border-3 object-fit-cover" style="height: 200px; width: 200px; id-ratio: 1/1;">
                    @else
                        <div id="avatar-icon" class="bg-dark bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 180px; height: 180px;">
                            <i class="bi bi-person-fill text-white" style="font-size: 6rem;"></i>
                        </div>
                        <img id="preview-foto" src="#" alt="Preview" class="img-fluid rounded shadow border border-white border-3 object-fit-cover d-none" style="height: 200px; width: 200px; id-ratio: 1/1 dark-mode;">
                    @endif
                </div>
                <h5 class="fw-bold text-dark mt-2 mb-1">{{ $dosen->nama_dosen }}</h5>
                <span class="badge bg-dark px-3 py-2 rounded-pill small">NIDN: {{ $dosen->nidn }}</span>
            </div>

            {{-- SISI KANAN: FORM INPUT DATA --}}
            <div class="col-md-8 bg-light">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold text-secondary mb-4 border-bottom pb-2">Form Edit Data Dosen</h5>
                    
                    <form action="{{ route('Dosen.update', $dosen->id_dosen ?? $dosen->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            {{-- Nama Dosen --}}
                            <div class="col-md-6 mb-3">
                                <label for="nama_dosen" class="form-label fw-semibold text-secondary small">Nama Lengkap beserta Gelar</label>
                                <input type="text" name="nama_dosen" id="nama_dosen" class="form-control @error('nama_dosen') is-invalid @enderror" value="{{ old('nama_dosen', $dosen->nama_dosen) }}" required>
                                @error('nama_dosen')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- NIDN / NIP --}}
                            <div class="col-md-6 mb-3">
                                <label for="nidn" class="form-label fw-semibold text-secondary small">NIDN / NIP No. Registrasi</label>
                                <input type="text" name="nidn" id="nidn" class="form-control @error('nidn') is-invalid @enderror" value="{{ old('nidn', $dosen->nidn) }}" required>
                                @error('nidn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            {{-- Mata Kuliah (Name diubah jadi 'matakuliah' agar lolos validasi controller) --}}
                            <div class="col-md-12 mb-3">
                                <label for="matakuliah" class="form-label fw-semibold text-secondary small">Mata Kuliah Utama Diampu</label>
                                <input type="text" name="matakuliah" id="matakuliah" class="form-control @error('matakuliah') is-invalid @enderror" value="{{ old('matakuliah', $dosen->matkuliah ?? $dosen->matakuliah) }}" required placeholder="Contoh: Pemrograman Web, Basis Data">
                                @error('matakuliah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            {{-- Program Studi --}}
                            <div class="col-md-6 mb-3">
                                <label for="dosen_prodi" class="form-label fw-semibold text-secondary small">Program Studi (Prodi)</label>
                                <input type="text" name="dosen_prodi" id="dosen_prodi" class="form-control @error('dosen_prodi') is-invalid @enderror" value="{{ old('dosen_prodi', $dosen->dosen_prodi) }}" placeholder="Contoh: Teknik Informatika">
                                @error('dosen_prodi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Jabatan Struktural --}}
                            <div class="col-md-6 mb-3">
                                <label for="dosen_jabatan" class="form-label fw-semibold text-secondary small">Jabatan Fungsional / Struktural</label>
                                <input type="text" name="dosen_jabatan" id="dosen_jabatan" class="form-control @error('dosen_jabatan') is-invalid @enderror" value="{{ old('dosen_jabatan', $dosen->dosen_jabatan) }}" placeholder="Contoh: Lektor / Ketua Prodi">
                                @error('dosen_jabatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Input Upload Gambar Baru --}}
                        <div class="mb-4">
                            <label for="gambar" class="form-label fw-semibold text-secondary small">Ganti Foto Profil <span class="text-muted fw-normal">(Optional. Format: JPG/PNG, Max: 2MB)</span></label>
                            <input type="file" name="gambar" id="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*" onchange="previewImage(this)">
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="text-muted opacity-25">

                        <button type="submit" class="btn btn-warning px-4 text-dark fw-bold shadow-sm" style="background-color: #ffec3d; border: none;">
                            <i class="bi bi-cloud-arrow-up-fill me-2"></i>Simpan Perubahan Data
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- JAVASCRIPT LIVE PREVIEW FOTO KETIKA DIpilih --}}
<script>
    function previewImage(input) {
        const preview = document.getElementById('preview-foto');
        const avatarIcon = document.getElementById('avatar-icon');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                if(preview) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                }
                if(avatarIcon) {
                    avatarIcon.classList.add('d-none');
                }
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection