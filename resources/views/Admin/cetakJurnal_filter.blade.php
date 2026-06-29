@extends('Admin.layout.template')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow border-0 mt-4">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-printer me-2"></i> Cetak Jurnal Perkuliahan</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('Admin.jurnalKelasMenu') }}" method="GET">
                        
                        {{-- Dropdown 1: Pilih Program Studi --}}
                        <div class="mb-3">
                            <label for="prodi" class="form-label fw-bold">Pilih Program Studi</label>
                            <select name="prodi" id="prodi" class="form-select" required>
                                <option value="">-- Pilih Program Studi --</option>
                                @foreach($daftar_prodi as $p)
                                    <option value="{{ $p->nama_prodi }}">{{ $p->nama_prodi }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Dropdown 2: Pilih Kelas --}}
                        <div class="mb-3">
                            <label for="kelas" class="form-label fw-bold">Pilih Kelas</label>
                            <select name="kelas" id="kelas" class="form-select" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($daftar_kelas as $dk)
                                    <option value="{{ $dk->kelas }}">{{ $dk->kelas }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Dropdown 3: Tahun Academic --}}
                        <div class="mb-4">
                            <label for="tahun_akademik" class="form-label fw-bold">Tahun Akademik</label>
                            <select name="tahun_akademik" id="tahun_akademik" class="form-select">
                                <option value="2025/2026">2025/2026</option>
                                <option value="2026/2027">2026/2027</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold">
                                <i class="bi bi-arrow-right-circle me-2"></i> Lihat Daftar Mata Kuliah
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection