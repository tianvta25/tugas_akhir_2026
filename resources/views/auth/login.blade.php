<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login &mdash; Zwageri Generation</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            min-height: 100vh;
            background-color: #1B4332;
            background-image:
                radial-gradient(ellipse at 20% 50%, rgba(45,106,79,0.6) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(27,67,50,0.8) 0%, transparent 50%),
                radial-gradient(ellipse at 60% 80%, rgba(52,128,90,0.4) 0%, transparent 50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.05);
            top: -100px; right: -100px;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.04);
            bottom: -80px; left: -80px;
            pointer-events: none;
        }

        .brand-top {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }
        .logo-circle {
            background: #fff;
            border-radius: 50%;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            margin-bottom: 12px;
        }
        .logo-circle img {
            width: 75px; height: 75px;
            object-fit: contain; display: block;
        }
        .brand-name {
            font-size: 14px; font-weight: 700;
            color: #fff; letter-spacing: 2px;
            text-transform: uppercase;
        }
        .brand-sub {
            font-size: 10px;
            color: rgba(255,255,255,0.65);
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-top: 3px;
        }

        .card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 2.5rem 2.25rem;
            width: 100%; max-width: 400px;
            position: relative; z-index: 1;
        }
        .card-title {
            font-size: 24px; font-weight: 700;
            color: #1B4332; text-align: center;
            margin-bottom: 5px;
        }
        .card-subtitle {
            font-size: 13px; color: #999;
            text-align: center; margin-bottom: 2rem;
        }

        .alert-error {
            background: #FFF0F0;
            border: 1px solid #FFCDD2;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px; color: #C62828;
            margin-bottom: 1.25rem;
            display: flex; align-items: center; gap: 8px;
        }

        .form-group { margin-bottom: 1.1rem; }
        .form-label {
            display: block; font-size: 13px;
            font-weight: 500; color: #444; margin-bottom: 7px;
        }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 13px; top: 50%;
            transform: translateY(-50%);
            color: #B0C4B8; pointer-events: none;
            display: flex; align-items: center;
        }
        .form-input {
            width: 100%; height: 46px;
            border: 1.5px solid #DCF0E4;
            border-radius: 11px;
            padding: 0 14px 0 40px;
            font-size: 14px; font-family: inherit;
            color: #222; background: #F5FBF7;
            outline: none;
            transition: border-color 0.18s, background 0.18s, box-shadow 0.18s;
        }
        .form-input:focus {
            border-color: #2D6A4F; background: #fff;
            box-shadow: 0 0 0 3px rgba(45,106,79,0.1);
        }
        .form-input.is-invalid {
            border-color: #E53935; background: #FFF8F8;
        }
        .form-input::placeholder { color: #C5D8CC; }
        .invalid-feedback {
            font-size: 12px; color: #E53935;
            margin-top: 5px; padding-left: 2px;
        }

        .input-wrap-pass { position: relative; }
        .input-pass-field { padding-right: 44px; }
        .toggle-pw {
            position: absolute; right: 13px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: #9EB8A8; padding: 0;
            display: flex; align-items: center;
            transition: color 0.15s;
        }
        .toggle-pw:hover { color: #2D6A4F; }

        /* Ingat saya — row sendiri tanpa lupa password */
        .remember-row {
            display: flex;
            align-items: center;
            margin: 1rem 0 1.75rem;
        }
        .check-label {
            display: flex; align-items: center;
            gap: 7px; font-size: 13px; color: #666;
            cursor: pointer; user-select: none;
        }
        .check-label input[type="checkbox"] {
            width: 15px; height: 15px;
            accent-color: #2D6A4F; cursor: pointer;
        }
        /* Info teks kecil di bawah checkbox */
        .remember-hint {
            font-size: 11px; color: #aaa;
            margin-top: 4px; margin-left: 22px;
        }

        .btn-login {
            width: 100%; height: 48px;
            background: linear-gradient(135deg, #2D6A4F 0%, #1B4332 100%);
            color: #fff; border: none; border-radius: 11px;
            font-size: 15px; font-weight: 600;
            font-family: inherit; cursor: pointer;
            letter-spacing: 0.3px;
            display: flex; align-items: center;
            justify-content: center; gap: 9px;
            transition: opacity 0.18s, transform 0.1s, box-shadow 0.18s;
            box-shadow: 0 4px 16px rgba(27,67,50,0.3);
        }
        .btn-login:hover {
            opacity: 0.92;
            box-shadow: 0 6px 20px rgba(27,67,50,0.4);
        }
        .btn-login:active { transform: scale(0.988); }

        .back-link {
            margin-top: 1.75rem;
            font-size: 13px;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            display: inline-flex; align-items: center; gap: 5px;
            font-weight: 500;
            transition: color 0.15s;
            position: relative; z-index: 1;
        }
        .back-link:hover { color: #fff; text-decoration: underline; }

        .login-footer {
            margin-top: 1rem;
            font-size: 11px;
            color: rgba(255,255,255,0.35);
            text-align: center;
            position: relative; z-index: 1;
        }

        @media (max-width: 480px) {
            .card { padding: 2rem 1.5rem; border-radius: 16px; }
        }
    </style>
</head>
<body>

    <div class="brand-top">
        <div class="logo-circle">
            <img src="{{ asset('images/logo-zwageri.png') }}" alt="Logo Zwageri Generation">
        </div>
        <div class="brand-name">Zwageri Generation</div>
        <div class="brand-sub">YIARI Ketapang</div>
    </div>

    <div class="card">
        <h1 class="card-title">Selamat Datang</h1>
        <p class="card-subtitle">Masuk ke panel admin SIEZ</p>

        @if ($errors->any())
            <div class="alert-error">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" style="flex-shrink:0">
                    <circle cx="12" cy="12" r="9" stroke="#C62828" stroke-width="1.5"/>
                    <path d="M12 8v4M12 16h.01" stroke="#C62828" stroke-width="1.75" stroke-linecap="round"/>
                </svg>
                Email atau password salah. Silakan coba lagi.
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf

            {{-- Email --}}
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2" stroke="#B0C4B8" stroke-width="1.5"/>
                            <path d="M3 7l9 6 9-6" stroke="#B0C4B8" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <input id="email" type="email" name="email"
                           class="form-input @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="admin@siez.com"
                           required autofocus autocomplete="email">
                </div>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Password --}}
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div class="input-wrap input-wrap-pass">
                    <span class="input-icon">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                            <rect x="5" y="11" width="14" height="10" rx="2" stroke="#B0C4B8" stroke-width="1.5"/>
                            <path d="M8 11V7a4 4 0 0 1 8 0v4" stroke="#B0C4B8" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <input id="password" type="password" name="password"
                           class="form-input input-pass-field @error('password') is-invalid @enderror"
                           placeholder="••••••••"
                           required autocomplete="current-password">
                    <button type="button" class="toggle-pw" onclick="togglePassword()"
                            aria-label="Tampilkan/sembunyikan password">
                        <svg id="eye-icon" width="17" height="17" fill="none" viewBox="0 0 24 24">
                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" stroke="currentColor" stroke-width="1.5"/>
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Ingat saya — aktif by default, tanpa lupa password --}}
            <div class="remember-row">
                <label class="check-label">
                    <input type="checkbox" name="remember" id="remember" checked>
                    Ingat saya di perangkat ini
                </label>
            </div>
            <p class="remember-hint">Anda tidak perlu login ulang selama sesi aktif.</p>

            <button type="submit" class="btn-login" style="margin-top:1.25rem">
                <svg width="17" height="17" fill="none" viewBox="0 0 24 24">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"
                          stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Masuk
            </button>
        </form>
    </div>

    <a href="{{ url('/') }}" class="back-link">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
            <path d="M19 12H5M5 12l7 7M5 12l7-7"
                  stroke="rgba(255,255,255,0.75)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        Kembali ke Beranda
    </a>

    <div class="login-footer">
        Sistem Informasi Edukasi Zwageri &copy; {{ date('Y') }} &middot; YIARI Ketapang
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon  = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = `<path d="M17.94 17.94A10.94 10.94 0 0 1 12 19C5 19 1 12 1 12a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19M1 1l22 22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>`;
            } else {
                input.type = 'password';
                icon.innerHTML = `<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"/>`;
            }
        }
    </script>

</body>
</html>
