@extends('Mahasiswa.layout.template')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h4 class="mb-0">PROFIL MAHASISWA</h4>
                </div>
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-4 text-center mb-4 mb-md-0">
                            {{-- Menampilkan Gambar Mahasiswa --}}
                            @if($mahasiswa && $mahasiswa->gambar)
                                <img src="{{ asset('uploads/mahasiswa/' . $mahasiswa->gambar) }}" alt="Foto Profil" class="img-fluid rounded-circle shadow" style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <img src="{{ asset('uploads/mahasiswa/default.png') }}" alt="Default Profil" class="img-fluid rounded-circle shadow" style="width: 150px; height: 150px; object-fit: cover;">
                            @endif
                        </div>
                        <div class="col-md-8">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="35%">NIM</th>
                                    <td>: {{ $mahasiswa->nim ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <td>: {{ $mahasiswa->nama_mahasiswa ?? $user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Program Studi</th>
                                    <td>: {{ $mahasiswa->prodi ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Angkatan</th>
                                    <td>: {{ $mahasiswa->angkatan ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Kelas</th>
                                    <td>: <span class="badge bg-secondary">{{ $mahasiswa->kelas ?? '-' }}</span></td>
                                </tr>
                                <tr>
                                    <th>Email Mahasiswa</th>
                                    <td>: {{ $mahasiswa->email ?? $user->email }}</td>
                                </tr>
                                <tr>
                                    <th>Status Akun</th>
                                    <td>: <span class="badge bg-success">{{ ucfirst($user->status) }}</span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light d-flex justify-content-between py-3 px-4">
                    <a href="{{ route('Mahasiswa.layout.home') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    {{-- Button Edit Data Mahasiswa --}}
                    <a href="{{ route('Mahasiswa.profil.edit') }}" class="btn btn-warning text-dark font-weight-bold">
                        <i class="fas fa-edit"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection