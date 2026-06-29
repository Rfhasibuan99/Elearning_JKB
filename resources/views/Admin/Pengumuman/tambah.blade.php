@extends('Admin.layout.template')

@section('content')
<div class="container-fluid" style="max-width: 600px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0 text-uppercase">Tambah Pengumuman</h3>
        <a href="{{ route('Admin.Pengumuman.index') }}" class="btn btn-secondary btn-sm rounded-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger py-2 rounded-3">
        <ul class="m-0 small">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('Admin.Pengumuman.store') }}" method="POST" class="bg-white p-4 shadow-sm rounded-4">
        @csrf

        <label class="fw-bold mb-1 small text-secondary">Judul Pengumuman</label>
        <input type="text" name="judul" class="form-control mb-3 rounded-3" value="{{ old('judul') }}" placeholder="Contoh: Pengumuman KRS" required>

        <label class="fw-bold mb-1 small text-secondary">Status / Kategori</label>
        <select name="status" class="form-select mb-3 rounded-3" required>
            <option value="" disabled {{ old('status') == '' ? 'selected' : '' }}>-- Pilih Kategori --</option>
            <option value="informasi" {{ old('status') == 'informasi' ? 'selected' : '' }}>Informasi</option>
            <option value="peringatan" {{ old('status') == 'peringatan' ? 'selected' : '' }}>Peringatan</option>
            <option value="penting" {{ old('status') == 'penting' ? 'selected' : '' }}>Penting (Alert)</option>
        </select>

        <label class="fw-bold mb-1 small text-secondary">Tanggal</label>
        <input type="date" name="tanggal" class="form-control mb-3 rounded-3" value="{{ old('tanggal', date('Y-m-d')) }}" required>

        <label class="fw-bold mb-1 small text-secondary">Isi Pengumuman</label>
        <textarea name="isi" class="form-control mb-4 rounded-3" rows="4" placeholder="Tulis detail pengumuman di sini..." required>{{ old('isi') }}</textarea>

        <button type="submit" class="btn btn-primary w-100 rounded-3 fw-bold py-2">
            <i class="bi bi-save me-1"></i> Simpan Pengumuman
        </button>
    </form>
</div>
@endsection