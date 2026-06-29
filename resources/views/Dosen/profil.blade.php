@extends('Dosen.layout.template')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                
                <div class="card-header bg-primary text-white text-center py-4">
                    <h4 class="mb-0">PROFIL DOSEN</h4>
                </div>
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        
                        <div class="col-md-4 text-center mb-4 mb-md-0">
                            @if($dosen && $dosen->gambar && file_exists(public_path('images/dosen/' . $dosen->gambar)))
                                <img src="{{ asset('images/dosen/' . $dosen->gambar) }}" alt="Foto Profil" class="img-fluid rounded-circle shadow border border-2 border-light" style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <img src="{{ asset('images/dosen/default-avatar.png') }}" alt="Default Profil" class="img-fluid rounded-circle shadow border border-2 border-light" style="width: 150px; height: 150px; object-fit: cover;">
                            @endif
                        </div>
                        
                        <div class="col-md-8">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="35%">NIDN / NIP</th>
                                    <td>: {{ $dosen->nidn ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <td>: <strong>{{ $dosen->nama_dosen ?? Auth::user()->name }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Mata Kuliah Utama</th>
                                    <td>: {{ $dosen->matkuliah ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Program Studi</th>
                                    <td>: {{ $dosen->dosen_prodi ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Jabatan Struktur</th>
                                    <td>: <span class="badge bg-secondary">{{ $dosen->dosen_jabatan ?? 'Dosen Pengajar' }}</span></td>
                                </tr>
                                <tr>
                                    <th>Email Dosen</th>
                                    <td>: {{ $dosen->user_relasi->email ?? Auth::user()->email }}</td>
                                </tr>
                                <tr>
                                    <th>Status Akun</th>
                                    <td>: <span class="badge bg-success">{{ ucfirst(Auth::user()->role ?? 'Dosen') }}</span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                
                
                <div class="card-footer bg-light d-flex justify-content-between py-3 px-4">
                    <a href="{{ route('Dosen.layout.home') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('Dosen.edit', $dosen->id_dosen ?? $dosen->id) }}" class="btn btn-warning text-dark fw-bold">
                            <i class="bi bi-pencil-square me-1"></i> Edit Profil
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection