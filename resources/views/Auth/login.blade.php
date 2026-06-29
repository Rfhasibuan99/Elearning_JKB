<title>Login - E-Learning PNC</title>
<link rel="icon" href="{{ asset('images/jkb.png') }}" type="image/png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
@vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/login.js'])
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
        max-width: 900px;
        width: 100%;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .login-sidebar {
        background-color: #003366;
        color: white;
        padding: 40px;
        width: 45%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    .login-sidebar img {
        width: 150px;
        margin-bottom: 30px;
    }

    .welcome-text h2 {
        font-weight: bold;
        color: #ffcc00;
    }

    .login-form-section {
        padding: 50px;
        width: 55%;
    }

    .btn-google {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        padding: 10px;
        border: 1px solid #ced4da;
        border-radius: 8px;
        text-decoration: none;
        color: #444;
        font-weight: 500;
        background-color: white;
        transition: background-color 0.2s;
    }

    .btn-google:hover {
        background-color: #f8f9fa;
        color: #000;
    }

    .login-form-section {
        padding: 40px 60px;
        width: 55%;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 20px 0;
        color: #888;
        font-size: 0.8rem;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #ddd;
    }

    .divider:not(:empty)::before {
        margin-right: .5em;
    }

    .divider:not(:empty)::after {
        margin-left: .5em;
    }

    .form-control {
        border-radius: 8px;
        padding: 10px 15px;
        background-color: #f8f9fa;
    }

    .btn-login {
        background-color: #003366;
        color: white;
        border-radius: 8px;
        padding: 10px;
        font-weight: bold;
    }

    .btn-login:hover {
        background-color: #002244;
        color: white;
    }
</style>

<div class="container login-container">
    <div class="login-box animate__animated animate__fadeInUp">
        <div class="login-sidebar">
            <img src="{{ asset('images/Logo-PNC.png') }}" alt="Logo">
            <div class="welcome-text">
                <h2>Selamat Datang</h2>
                <hr style="width: 50px; border: 2px solid #ffcc00; margin: 10px auto;">
                <p class="mt-3 fw-bold">E-Learning PNC</p>
            </div>
        </div>

        <div class="login-form-section">
            <div class="d-flex flex-column align-items-center mb-4">
                <img src="{{ asset('images/jkb.png') }}" alt="Logo JKB" style="width: 80px;">
                <p class="small text-muted mt-2">Masuk dan Verifikasi</p>
            </div>
            @if (session('gagal'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('gagal') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            <a href="{{ route('google.login') }}" class="btn btn-google">
                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
                    alt="Google Logo"
                    style="width: 18px;">
                Masuk dengan Google
            </a>

            <div class="divider">Atau Login dengan</div>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="small fw-bold">Masukkan Email atau Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-person"></i></span>
                        <input type="text" name="login" class="form-control border-start-0" placeholder="Email/Username/NPM" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="small fw-bold">Masukkan Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" name="password" id="password-field" class="form-control border-start-0 border-end-0" placeholder="Password" required>
                        <span class="input-group-text bg-light border-start-0" style="cursor: pointer;" id="toggle-password">
                            <i class="bi bi-eye-slash" id="eye-icon"></i>
                        </span>
                    </div>
                    <div class="text-end mt-1">
                        <a href="{{ route('password.request') }}" class="text-primary text-decoration-none" style="font-size: 0.75rem;">Lupa Password?</a>
                    </div>
                </div>

                <button type="submit" class="btn btn-login w-100 mt-3">Masuk</button>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>