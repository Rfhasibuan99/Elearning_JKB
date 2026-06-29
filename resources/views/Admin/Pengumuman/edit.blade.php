@extends('Admin.layout.template')

@section('content')
<div class="container-fluid" style="max-width: 600px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0 text-uppercase">Edit Pengumuman</h3>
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

    <form action="{{ route('Admin.Pengumuman.update', ['id' => $pengumuman->id]) }}" method="POST" class="bg-white p-4 shadow-sm rounded-4">
        @csrf
        @method('PUT')

        <label class="fw-bold mb-1 small text-secondary">Judul Pengumuman</label>
        <input type="text" name="judul" class="form-control mb-3 rounded-3" value="{{ old('judul', $pengumuman->judul) }}" required>

        <label class="fw-bold mb-1 small text-secondary">Status / Kategori</label>
        <select name="status" class="form-select mb-3 rounded-3" required>
            <option value="informasi" {{ old('status', strtolower($pengumuman->status)) == 'informasi' || old('status', strtolower($pengumuman->status)) == 'info' ? 'selected' : '' }}>Informasi</option>
            <option value="peringatan" {{ old('status', strtolower($pengumuman->status)) == 'peringatan' || old('status', strtolower($pengumuman->status)) == 'warning' ? 'selected' : '' }}>Peringatan</option>
            <option value="penting" {{ old('status', strtolower($pengumuman->status)) == 'penting' || old('status', strtolower($pengumuman->status)) == 'alert' ? 'selected' : '' }}>Penting (Alert)</option>
        </select>

        <label class="fw-bold mb-1 small text-secondary">Tanggal</label>
        <input type="date" name="tanggal" class="form-control mb-3 rounded-3" value="{{ old('tanggal', \Carbon\Carbon::parse($pengumuman->tanggal)->format('Y-m-d')) }}" required>

        <label class="fw-bold mb-1 small text-secondary">Isi Pengumuman</label>
        <textarea name="isi" class="form-control mb-4 rounded-3" rows="4" required>{{ old('isi', $pengumuman->isi) }}</textarea>

        <button type="submit" class="btn btn-warning w-100 text-dark rounded-3 fw-bold py-2">
            <i class="bi bi-check-lg me-1"></i> Perbarui Pengumuman
        </button>
    </form>
</div>
@endsection