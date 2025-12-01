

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


    .login-container {
        width: 100%;
        padding: 2rem 1rem;
    }

    .login-card {
        max-width: 450px;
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

    .login-header {
        background: linear-gradient(135deg, #D32F2F 0%, #B71C1C 100%);
        color: white;
        padding: 2.5rem 2rem;
        text-align: center;
    }

    .login-logo {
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

    .login-header h2 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .login-header p {
        font-size: 0.9rem;
        opacity: 0.95;
    }

    .login-body {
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

    .form-check {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .form-check-input {
        width: 18px;
        height: 18px;
        margin-right: 0.5rem;
        cursor: pointer;
        accent-color: #D32F2F;
    }

    .form-check-label {
        color: #666;
        font-size: 0.9rem;
        cursor: pointer;
        user-select: none;
    }

    .btn-login {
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
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(211, 47, 47, 0.4);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    .forgot-password {
        text-align: center;
        margin-top: 1.5rem;
    }

    .forgot-password a {
        color: #D32F2F;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        transition: opacity 0.3s;
    }

    .forgot-password a:hover {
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
.login-logo img {
    width: 100%; /* Membuat gambar mengisi lebar penuh dari .login-logo */
    height: 100%; /* Membuat gambar mengisi tinggi penuh dari .login-logo */
    object-fit: contain; /* Memastikan seluruh gambar terlihat, mempertahankan aspek rasio */
    border-radius: 50%; /* Jika logo Anda berbentuk lingkaran */
}
    .back-home a:hover {
        opacity: 0.8;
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
    }

    .input-icon.email::before {
        content: '📧';
    }

    .input-icon.password::before {
        content: '🔒';
    }

    @media (max-width: 576px) {
        .login-card {
            border-radius: 0;
        }

        .login-header {
            padding: 2rem 1.5rem;
        }

        .login-body {
            padding: 2rem 1.5rem;
        }
    }
</style>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
          <div class="login-logo">
    <img src="{{ asset('img/logo.png') }}" alt="KBS Mart Logo">
</div>
            <h2>KBS Mart</h2>
            <p>Sistem Kasir Digital</p>
        </div>

        <div class="login-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf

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
                            autofocus
                            placeholder="Masukkan email Anda"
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
                            autocomplete="current-password"
                            placeholder="Masukkan password Anda"
                        >
                    </div>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-check">
                    <input 
                        class="form-check-input" 
                        type="checkbox" 
                        name="remember" 
                        id="remember" 
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <label class="form-check-label" for="remember">
                        Ingat Saya
                    </label>
                </div>

                <button type="submit" class="btn-login">
                    Login ke Dashboard
                </button>

                @if (Route::has('password.request'))
                    <div class="forgot-password">
                        <a href="{{ route('password.request') }}">
                            Lupa Password?
                        </a>
                    </div>
                @endif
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
    // Auto-focus to first input on load
    document.addEventListener('DOMContentLoaded', function() {
        const emailInput = document.getElementById('email');
        if (emailInput) {
            emailInput.focus();
        }
    });

    // Add animation on form submission
    document.querySelector('form').addEventListener('submit', function(e) {
        const button = this.querySelector('.btn-login');
        button.innerHTML = '<span style="display: inline-block; animation: spin 1s linear infinite;">⏳</span> Loading...';
        button.disabled = true;
    });
</script>

<style>
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>