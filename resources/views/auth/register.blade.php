
<style>
      body {
    /* Mengatur gradasi dari Merah Tua ke Putih, bergerak dari kiri atas ke kanan bawah (135 derajat) */
    background: linear-gradient(135deg, #FF0000 0%, #FFFFFF 100%);
    /* Pastikan latar belakang menutupi seluruh tinggi halaman */
    min-height: 100vh; 
    margin: 0; /* Menghilangkan margin default browser */
    display: flex;
    align-items: center;
    justify-content: center; /* ← pusatkan horizontal */
}

    .register-container {
        width: 100%;
        padding: 2rem 1rem;
    }

    .register-card {
        max-width: 500px;
        margin: 0 auto;
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        animation: slideUp 0.6s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .register-header {
        background: linear-gradient(135deg, #D32F2F 0%, #B71C1C 100%);
        color: white;
        padding: 2.5rem 2rem;
        text-align: center;
    }
.register-logo img {
    width: 100%; /* Membuat gambar mengisi lebar penuh dari .login-logo */
    height: 100%; /* Membuat gambar mengisi tinggi penuh dari .login-logo */
    object-fit: contain; /* Memastikan seluruh gambar terlihat, mempertahankan aspek rasio */
    border-radius: 50%; /* Jika logo Anda berbentuk lingkaran */
}
    .register-logo {
  width: 150px;
        height: 150px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .register-header h2 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .register-header p {
        font-size: 0.9rem;
        opacity: 0.95;
    }

    .register-body {
        padding: 2.5rem 2rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        color: #333;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: #D32F2F;
        box-shadow: 0 0 0 3px rgba(211, 47, 47, 0.1);
    }

    .form-control.is-invalid {
        border-color: #dc3545;
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        display: block;
    }

    .input-icon {
        position: relative;
    }

    .input-icon input {
        padding-left: 2.75rem;
    }

    .input-icon::before {
        content: '';
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.2rem;
        color: #999;
        z-index: 1;
    }

    .input-icon.name::before {
        content: '👤';
    }

    .input-icon.email::before {
        content: '📧';
    }

    .input-icon.password::before {
        content: '🔒';
    }

    .input-icon.confirm::before {
        content: '✅';
    }

    .btn-register {
        width: 100%;
        padding: 0.875rem;
        background: linear-gradient(135deg, #D32F2F 0%, #B71C1C 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(211, 47, 47, 0.3);
        margin-top: 0.5rem;
    }

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(211, 47, 47, 0.4);
    }

    .btn-register:active {
        transform: translateY(0);
    }

    .login-link {
        text-align: center;
        margin-top: 1.5rem;
        color: #666;
        font-size: 0.9rem;
    }

    .login-link a {
        color: #D32F2F;
        text-decoration: none;
        font-weight: 600;
        transition: opacity 0.3s;
    }

    .login-link a:hover {
        opacity: 0.8;
        text-decoration: underline;
    }

    .back-home {
        text-align: center;
        margin-top: 2rem;
    }

    .back-home a {
        color: white;
        text-decoration: none;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: opacity 0.3s;
    }

    .back-home a:hover {
        opacity: 0.8;
    }

    .password-strength {
        margin-top: 0.5rem;
        font-size: 0.8rem;
        color: #666;
    }

    .strength-bar {
        height: 4px;
        background: #e0e0e0;
        border-radius: 2px;
        margin-top: 0.5rem;
        overflow: hidden;
    }

    .strength-bar-fill {
        height: 100%;
        width: 0;
        transition: all 0.3s;
        border-radius: 2px;
    }

    .strength-weak { 
        width: 33%; 
        background: #dc3545; 
    }

    .strength-medium { 
        width: 66%; 
        background: #ffc107; 
    }

    .strength-strong { 
        width: 100%; 
        background: #28a745; 
    }

    @media (max-width: 576px) {
        .register-card {
            border-radius: 0;
        }

        .register-header {
            padding: 2rem 1.5rem;
        }

        .register-body {
            padding: 2rem 1.5rem;
        }
    }
</style>

<div class="register-container">
    <div class="register-card">
        <div class="register-header">
           <div class="register-logo">
    <img src="{{ asset('img/logo.png') }}" alt="KBS Mart Logo">
</div>
            <h2>Daftar Akun</h2>
            <p>Buat akun kasir KBS Mart</p>
        </div>

        <div class="register-body">
            <form method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <div class="input-icon name">
                        <input 
                            id="name" 
                            type="text" 
                            class="form-control @error('name') is-invalid @enderror" 
                            name="name" 
                            value="{{ old('name') }}" 
                            required 
                            autocomplete="name" 
                            autofocus
                            placeholder="Masukkan nama lengkap"
                        >
                    </div>
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-icon email">
                        <input 
                            id="email" 
                            type="email" 
                            class="form-control @error('email') is-invalid @enderror" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            autocomplete="email"
                            placeholder="contoh@email.com"
                        >
                    </div>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-icon password">
                        <input 
                            id="password" 
                            type="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            name="password" 
                            required 
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                        >
                    </div>
                    <div class="password-strength">
                        <div class="strength-bar">
                            <div class="strength-bar-fill" id="strengthBar"></div>
                        </div>
                        <span id="strengthText"></span>
                    </div>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password-confirm" class="form-label">Konfirmasi Password</label>
                    <div class="input-icon confirm">
                        <input 
                            id="password-confirm" 
                            type="password" 
                            class="form-control" 
                            name="password_confirmation" 
                            required 
                            autocomplete="new-password"
                            placeholder="Ulangi password"
                        >
                    </div>
                    <span id="passwordMatch" style="font-size: 0.8rem; margin-top: 0.5rem; display: none;"></span>
                </div>

                <button type="submit" class="btn-register">
                    Daftar Sekarang
                </button>

                <div class="login-link">
                    Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
                </div>
            </form>
        </div>
    </div>

    <div class="back-home">
        <a href="/">
            <span>←</span> Kembali ke Beranda
        </a>
    </div>
</div>

<script>
    // Password strength checker
    const passwordInput = document.getElementById('password');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');

    passwordInput.addEventListener('input', function() {
        const password = this.value;
        let strength = 0;

        if (password.length >= 8) strength++;
        if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
        if (password.match(/[0-9]/)) strength++;
        if (password.match(/[^a-zA-Z0-9]/)) strength++;

        strengthBar.className = 'strength-bar-fill';
        
        if (password.length === 0) {
            strengthBar.style.width = '0';
            strengthText.textContent = '';
        } else if (strength <= 1) {
            strengthBar.classList.add('strength-weak');
            strengthText.textContent = 'Lemah';
            strengthText.style.color = '#dc3545';
        } else if (strength <= 2) {
            strengthBar.classList.add('strength-medium');
            strengthText.textContent = 'Sedang';
            strengthText.style.color = '#ffc107';
        } else {
            strengthBar.classList.add('strength-strong');
            strengthText.textContent = 'Kuat';
            strengthText.style.color = '#28a745';
        }
    });

    // Password match checker
    const passwordConfirm = document.getElementById('password-confirm');
    const passwordMatch = document.getElementById('passwordMatch');

    function checkPasswordMatch() {
        if (passwordConfirm.value.length > 0) {
            passwordMatch.style.display = 'block';
            if (passwordInput.value === passwordConfirm.value) {
                passwordMatch.textContent = '✓ Password cocok';
                passwordMatch.style.color = '#28a745';
            } else {
                passwordMatch.textContent = '✗ Password tidak cocok';
                passwordMatch.style.color = '#dc3545';
            }
        } else {
            passwordMatch.style.display = 'none';
        }
    }

    passwordInput.addEventListener('input', checkPasswordMatch);
    passwordConfirm.addEventListener('input', checkPasswordMatch);

    // Form submission animation
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const button = this.querySelector('.btn-register');
        button.innerHTML = '<span style="display: inline-block; animation: spin 1s linear infinite;">⏳</span> Mendaftar...';
        button.disabled = true;
    });

    // Auto-focus to first input
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        if (nameInput) {
            nameInput.focus();
        }
    });
</script>

<style>
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>