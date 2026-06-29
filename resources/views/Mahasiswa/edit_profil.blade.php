@extends('Mahasiswa.layout.template')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark text-center py-4">
                    <h4 class="mb-0 font-weight-bold">EDIT PROFIL MAHASISWA</h4>
                </div>

                <form action="{{ route('Mahasiswa.profil.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="card-body p-4">
                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <div class="row">
                            <div class="col-md-4 text-center mb-4">
                                <label class="font-weight-bold d-block mb-3">Foto Profil</label>
                                @if(isset($user->gambar) && $user->gambar)
                                <img src="{{ asset('uploads/mahasiswa/' . $user->gambar) }}" alt="Foto Profil" class="img-fluid rounded-circle shadow mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                                @else
                                <img src="{{ asset('uploads/mahasiswa/default.png') }}" alt="Default Profil" class="img-fluid rounded-circle shadow mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                                @endif
                                <input type="file" name="gambar" class="form-control form-control-sm">
                                <small class="text-muted d-block mt-1">Format: JPG, JPEG, PNG (Maks 2MB)</small>
                            </div>

                            <div class="col-md-8">
                                <div class="form-group mb-3">
                                    <label for="nama_mahasiswa" class="form-label font-weight-bold">Nama Lengkap</label>
                                    <input type="text" name="nama_mahasiswa" id="nama_mahasiswa" class="form-control" value="{{ old('nama_mahasiswa', $user->name ?? $user->nama_mahasiswa) }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="nim" class="form-label font-weight-bold">NIM</label>
                                    <input type="text" name="nim" id="nim" class="form-control" value="{{ old('nim', $user->nim ?? ($user->mahasiswa->nim ?? '')) }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="prodi" class="form-label font-weight-bold">Program Studi</label>
                                    <input type="text" name="prodi" id="prodi" class="form-control" value="{{ old('prodi', $user->prodi ?? ($user->mahasiswa->prodi ?? '')) }}" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="kelas" class="form-label font-weight-bold">Kelas</label>
                                        <input type="text" name="kelas" id="kelas" class="form-control" value="{{ old('kelas', $user->kelas ?? ($user->mahasiswa->kelas ?? '')) }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="angkatan" class="form-label font-weight-bold">Angkatan</label>
                                        <input type="number" name="angkatan" id="angkatan" class="form-control" value="{{ old('angkatan', $user->angkatan ?? ($user->mahasiswa->angkatan ?? '')) }}" required>
                                    </div>
                                </div>

                                <hr>
                                <div class="form-group mb-3">
                                    <label for="password" class="form-label font-weight-bold text-danger">Ganti Password (Opsional)</label>
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
                                    <small class="text-muted">Minimal 6 karakter</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light d-flex justify-content-between py-3 px-4">
                        <a href="{{ route('Mahasiswa.profil') }}" class="btn btn-outline-secondary">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection