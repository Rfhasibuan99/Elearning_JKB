<div>
    <title>Lupa Password - E-Learning PNC</title>
<link rel="icon" href="{{ asset('images/jkb.png') }}" type="image/png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
    body {
        background: url('{{ asset("images/pnc.jpg") }}') no-repeat center center fixed;
        background-size: cover;
    }
    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .login-box {
        background: white;
        border-radius: 25px;
        overflow: hidden;
        display: flex;
        max-width: 820px;
        width: 100%;
        box-shadow: 0 10px 40px rgba(0,0,0,0.25);
    }
    .login-sidebar {
        background-color: #003366;
        color: white;
        padding: 40px;
        width: 42%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }
    .login-sidebar img { width: 130px; margin-bottom: 25px; }
    .welcome-text h2 { font-weight: bold; color: #ffcc00; }
    .icon-lock-circle {
        width: 80px; height: 80px; border-radius: 50%;
        background: rgba(255,204,0,0.15);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 20px;
        border: 2px solid rgba(255,204,0,0.4);
    }
    .form-section {
        padding: 50px 55px;
        width: 58%;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .form-control {
        border-radius: 8px;
        padding: 11px 15px;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-control:focus {
        border-color: #003366;
        box-shadow: 0 0 0 3px rgba(0,51,102,0.12);
    }
    .btn-submit {
        background-color: #003366;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 11px;
        font-weight: bold;
        width: 100%;
        transition: background-color 0.2s, transform 0.1s;
        cursor: pointer;
    }
    .btn-submit:hover { background-color: #002244; transform: translateY(-1px); }
    .back-link { color: #003366; font-size: 0.85rem; text-decoration: none; font-weight: 500; }
    .back-link:hover { color: #ffc107; }
</style>

<div class="container login-container">
    <div class="login-box">
        {{-- Sidebar --}}
        <div class="login-sidebar">
            <img src="{{ asset('images/Logo-PNC.png') }}" alt="Logo PNC">
            <div class="welcome-text">
                <div class="icon-lock-circle">
                    <i class="bi bi-shield-lock-fill text-warning fs-2"></i>
                </div>
                <h2>Reset Password</h2>
                <hr style="width: 50px; border: 2px solid #ffcc00; margin: 10px auto;">
                <p class="mt-2 fw-bold" style="font-size: 0.9rem;">E-Learning PNC</p>
                <p class="mt-2 text-white-50 small">Masukkan email terdaftar Anda untuk menerima link reset password.</p>
            </div>
        </div>

        {{-- Form --}}
        <div class="form-section">
            <div class="d-flex flex-column align-items-center mb-4">
                <img src="{{ asset('images/jkb.png') }}" alt="Logo JKB" style="width: 65px;">
                <h5 class="fw-bold mt-3 text-dark">Lupa Password?</h5>
                <p class="text-muted small text-center mb-0">Kami akan mengirimkan link untuk mengatur ulang password Anda.</p>
            </div>

            @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if ($errors->any())
            <div class="alert alert-danger mb-3">
                @foreach ($errors->all() as $error)
                    <div><i class="bi bi-x-circle me-1"></i>{{ $error }}</div>
                @endforeach
            </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="small fw-bold mb-1" for="fp-email">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-envelope text-muted"></i>
                        </span>
                        <input type="email" name="email" id="fp-email"
                            class="form-control border-start-0 @error('email') is-invalid @enderror"
                            placeholder="Masukkan email terdaftar"
                            value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <small class="text-muted mt-1 d-block">
                        <i class="bi bi-info-circle me-1"></i>Gunakan email yang terdaftar di sistem E-Learning PNC.
                    </small>
                </div>

                <button type="submit" class="btn-submit" id="btn-kirim">
                    <i class="bi bi-send me-2"></i>Kirim Link Reset Password
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="back-link">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke halaman Login
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelector('form').addEventListener('submit', function() {
        var btn = document.getElementById('btn-kirim');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengirim...';
        btn.disabled = true;
    });
</script>
</div>
