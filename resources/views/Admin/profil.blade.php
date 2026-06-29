@extends('Admin.layout.template')

@section('content')
<div class="container py-3">
    <div class="row g-4 justify-content-center">
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-4 bg-white">
                <div class="position-relative d-inline-block mx-auto mb-3">
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('images/avatar/' . Auth::user()->avatar) }}" alt="Foto Profil" class="rounded-circle object-fit-cover border border-3 border-info" width="140" height="140">
                    @else
                        <div class="bg-info-subtle text-info rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 140px; height: 140px;">
                            <i class="bi bi-person-fill" style="font-size: 5rem;"></i>
                        </div>
                    @endif
                </div>
                <h5 class="fw-bold text-dark mb-1">{{ Auth::user()->name }}</h5>
                <p class="text-muted small mb-3 text-uppercase font-monospace" style="letter-spacing: 1px;">Role : Administrator</p>
                <div class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill w-100 font-monospace">
                    ID SYSTEM : {{ Auth::user()->id }}
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                    <h5 class="fw-bold text-dark m-0">
                        <i class="bi bi-shield-lock-fill me-2 text-danger"></i>Konfigurasi Akun Admin
                    </h5>
                    <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1 small">Super Admin</span>
                </div>

                <form action="#" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Nama Lengkap Admin</label>
                            <input type="text" class="form-control bg-light" value="{{ Auth::user()->name }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Email Administrator</label>
                            <input type="email" class="form-control bg-light" value="{{ Auth::user()->email }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Password Lama</label>
                            <input type="password" name="password_lama" class="form-control" placeholder="Masukkan password saat ini">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Password Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Isi jika ingin ganti password">
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                        <button type="reset" class="btn btn-light px-4 rounded-3 text-secondary small fw-semibold">Batal</button>
                        <button type="submit" class="btn btn-danger text-white px-4 rounded-3 small fw-semibold">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection