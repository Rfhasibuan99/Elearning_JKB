<title>Reset Password - E-Learning PNC</title>
<link rel="icon" href="{{ asset('images/jkb.png') }}" type="image/png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
    body {
        background: url('{{ asset("images/pnc.jpg") }}') no-repeat center center fixed;
        background-size: cover;
    }
    .login-container { min-height: 100vh; display: flex; align-items: center; justify-content: center; }
    .login-box {
        background: white; border-radius: 25px; overflow: hidden; display: flex;
        max-width: 820px; width: 100%; box-shadow: 0 10px 40px rgba(0,0,0,0.25);
    }
    .login-sidebar {
        background-color: #003366; color: white; padding: 40px; width: 42%;
        display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;
    }
    .login-sidebar img { width: 130px; margin-bottom: 25px; }
    .welcome-text h2 { font-weight: bold; color: #ffcc00; }
    .form-section { padding: 45px 55px; width: 58%; display: flex; flex-direction: column; justify-content: center; }
    .form-control {
        border-radius: 8px; padding: 11px 15px; background-color: #f8f9fa;
        border: 1px solid #dee2e6; transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-control:focus { border-color: #003366; box-shadow: 0 0 0 3px rgba(0,51,102,0.12); background-color: #fff; }
    .btn-submit {
        background-color: #003366; color: white; border: none; border-radius: 8px;
        padding: 11px; font-weight: bold; width: 100%; transition: background-color 0.2s, transform 0.1s; cursor: pointer;
    }
    .btn-submit:hover { background-color: #002244; transform: translateY(-1px); }
    .toggle-pw { cursor: pointer; }
    .back-link { color: #003366; font-size: 0.85rem; text-decoration: none; font-weight: 500; }
    .back-link:hover { color: #ffc107; }
</style>

<div class="container login-container">
    <div class="login-box">
        {{-- Sidebar --}}
        <div class="login-sidebar">
            <img src="{{ asset('images/Logo-PNC.png') }}" alt="Logo PNC">
            <div class="welcome-text">
                <div style="width:75px;height:75px;border-radius:50%;background:rgba(255,204,0,0.15);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;border:2px solid rgba(255,204,0,0.4);">
                    <i class="bi bi-key-fill text-warning fs-2"></i>
                </div>
                <h2>Password Baru</h2>
                <hr style="width: 50px; border: 2px solid #ffcc00; margin: 10px auto;">
                <p class="mt-2 fw-bold" style="font-size: 0.9rem;">E-Learning PNC</p>
                <p class="mt-2 text-white-50 small">Buat password baru yang kuat dan mudah diingat.</p>
            </div>
        </div>

        {{-- Form --}}
        <div class="form-section">
            <div class="d-flex flex-column align-items-center mb-3">
                <img src="{{ asset('images/jkb.png') }}" alt="Logo JKB" style="width: 60px;">
                <h5 class="fw-bold mt-3 text-dark">Atur Password Baru</h5>
                <p class="text-muted small text-center mb-0">Email: <strong>{{ $email }}</strong></p>
            </div>

            @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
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

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <div class="mb-3">
                    <label class="small fw-bold mb-1" for="rp-password">Password Baru</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-lock text-muted"></i>
                        </span>
                        <input type="password" name="password" id="rp-password"
                            class="form-control border-start-0 border-end-0 @error('password') is-invalid @enderror"
                            placeholder="Minimal 8 karakter" required>
                        <span class="input-group-text bg-light border-start-0 toggle-pw" onclick="togglePw('rp-password','eye1')">
                            <i class="bi bi-eye-slash" id="eye1"></i>
                        </span>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mt-2 bg-light rounded" style="height:5px;">
                        <div id="strength-bar" style="width:0%;height:100%;border-radius:3px;background:#dc3545;transition:width 0.3s,background-color 0.3s;"></div>
                    </div>
                    <small id="strength-text" class="text-muted"></small>
                </div>

                <div class="mb-4">
                    <label class="small fw-bold mb-1" for="rp-confirm">Konfirmasi Password Baru</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-lock-fill text-muted"></i>
                        </span>
                        <input type="password" name="password_confirmation" id="rp-confirm"
                            class="form-control border-start-0 border-end-0"
                            placeholder="Ulangi password baru" required>
                        <span class="input-group-text bg-light border-start-0 toggle-pw" onclick="togglePw('rp-confirm','eye2')">
                            <i class="bi bi-eye-slash" id="eye2"></i>
                        </span>
                    </div>
                    <small id="match-text" class="mt-1 d-block"></small>
                </div>

                <button type="submit" class="btn-submit" id="btn-reset">
                    <i class="bi bi-check2-circle me-2"></i>Simpan Password Baru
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
    function togglePw(inputId, eyeId) {
        var input = document.getElementById(inputId);
        var eye   = document.getElementById(eyeId);
        if (input.type === 'password') {
            input.type = 'text';
            eye.className = 'bi bi-eye';
        } else {
            input.type = 'password';
            eye.className = 'bi bi-eye-slash';
        }
    }

    document.getElementById('rp-password').addEventListener('input', function() {
        var val = this.value;
        var bar = document.getElementById('strength-bar');
        var txt = document.getElementById('strength-text');
        var strength = 0;
        if (val.length >= 8)   strength++;
        if (/[A-Z]/.test(val)) strength++;
        if (/[0-9]/.test(val)) strength++;
        if (/[^A-Za-z0-9]/.test(val)) strength++;
        var levels = [
            {w:'0%',c:'#dc3545',t:''},
            {w:'25%',c:'#dc3545',t:'Sangat Lemah'},
            {w:'50%',c:'#ffc107',t:'Cukup'},
            {w:'75%',c:'#0d6efd',t:'Kuat'},
            {w:'100%',c:'#198754',t:'Sangat Kuat'},
        ];
        bar.style.width = levels[strength].w;
        bar.style.backgroundColor = levels[strength].c;
        txt.textContent = levels[strength].t;
        txt.style.color = levels[strength].c;
        checkMatch();
    });

    document.getElementById('rp-confirm').addEventListener('input', checkMatch);
    function checkMatch() {
        var pw  = document.getElementById('rp-password').value;
        var c   = document.getElementById('rp-confirm').value;
        var txt = document.getElementById('match-text');
        if (c.length === 0) { txt.textContent = ''; return; }
        if (pw === c) {
            txt.textContent = '✓ Password cocok';
            txt.style.color = '#198754';
        } else {
            txt.textContent = '✗ Password tidak cocok';
            txt.style.color = '#dc3545';
        }
    }
</script>
