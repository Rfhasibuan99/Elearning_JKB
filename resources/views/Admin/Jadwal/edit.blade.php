@extends('Admin.layout.template')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<div class="container py-4" style="max-width: 800px;">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Jadwal Kuliah</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('Jadwal.update', $jadwal->id) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Hari</label>
                        <select name="hari" class="form-select" required>
                            @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $h)
                                <option value="{{ $h }}" {{ $jadwal->hari == $h ? 'selected' : '' }}>{{ $h }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Jam Kuliah</label>
                        <input type="text" name="jam" class="form-control" value="{{ $jadwal->jam }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Mata Kuliah</label>
                    <select name="id_matakuliah" class="form-select" required>
                        @foreach($list_matkul as $mk)
                            <option value="{{ $mk->id_matakuliah }}" {{ $jadwal->id_matakuliah == $mk->id_matakuliah ? 'selected' : '' }}>
                                {{ $mk->nama_matakuliah }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Dosen Pengajar</label>
                    <select name="id_dosen" class="form-select" required>
                        @foreach($list_dosen as $dsn)
                            <option value="{{ $dsn->id_dosen }}" {{ $jadwal->id_dosen == $dsn->id_dosen ? 'selected' : '' }}>
                                {{ $dsn->nama_dosen }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label small fw-bold">Ruangan</label>
                        <input type="text" name="ruangan" class="form-control" value="{{ $jadwal->ruangan }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label small fw-bold">Kelas</label>
                        <input type="text" name="kelas" class="form-control" value="{{ $jadwal->kelas }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label small fw-bold">Pertemuan Ke</label>
                        <input type="number" name="pertemuan" class="form-control" value="{{ $jadwal->pertemuan }}" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 border-top pt-3">
                    <a href="{{ route('Jadwal.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-warning px-4 shadow-sm fw-bold">Perbarui Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection