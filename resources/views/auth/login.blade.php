<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – SIMAK TMI</title>
    <meta name="description" content="SIMAK TMI – Sistem Manajemen Akses Karyawan PT Tempopress Mining Indonesia.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .login-page {
            background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.9)), url('{{ asset('images/bg-login.jpg') }}') no-repeat center center;
            background-size: cover;
        }
        /* Sembunyikan shape dekoratif lama jika menggunakan gambar asli */
        .login-bg-shape { display: none !important; }
    </style>
</head>
<body>
<div class="login-page">

    <div class="login-card animate-fade-in">

        {{-- Logo --}}
        <div class="login-logo">
            <img src="{{ asset('images/logo-tmi.png') }}" alt="Logo PT Tempopress Mining Indonesia" class="login-logo-img">
        </div>

        <div class="login-app-title">SIMAK TMI</div>
        <p class="login-app-sub">Sistem Manajemen Akses Karyawan</p>
        <p class="login-company">PT Tempopress Mining Indonesia</p>

        <div class="login-divider"></div>

        <div class="login-title">Selamat Datang 👋</div>
        <p class="login-sub">Masukkan email dan password Anda untuk melanjutkan.</p>

        {{-- Errors --}}
        @if($errors->any())
            <div class="login-error">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('login.post') }}" class="login-form">
            @csrf

            <div class="form-group">
                <label class="form-label">Email atau Nama</label>
                <div class="login-input-wrapper">
                    <span class="login-input-icon">👤</span>
                    <input type="text" name="login_id" id="login_id"
                        class="form-control @error('login_id') is-invalid @enderror"
                        value="{{ old('login_id') }}"
                        placeholder="Masukkan email atau nama..."
                        required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="login-input-wrapper">
                    <span class="login-input-icon">🔒</span>
                    <input type="password" name="password" id="password"
                        class="form-control"
                        placeholder="••••••••"
                        required>
                </div>
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
                <label class="login-remember">
                    <input type="checkbox" name="remember">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="login-btn">
                Masuk ke Sistem
            </button>
        </form>



        <p class="login-footer">
            SIMAK TMI v1.0 &copy; {{ date('Y') }} &nbsp;·&nbsp; PT Tempopress Mining Indonesia
        </p>
    </div>
</div>


</body>
</html>
