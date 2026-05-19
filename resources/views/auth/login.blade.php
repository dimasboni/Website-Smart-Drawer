<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - STORVA · Smart Drawer ATMI</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lora:ital,wght@0,600;1,500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy-950: #060d1f;
            --navy-900: #0b1730;
            --navy-800: #102040;
            --blue-vivid: #2563eb;
            --blue-mid:   #3b82f6;
            --sky:        #7dd3fc;
            --gold:       #f59e0b;
            --gold-light: #fcd34d;
            --white:      #ffffff;
            --muted:      rgba(232,238,248,0.55);
            --border:     rgba(255,255,255,0.10);
            --font-head: 'Plus Jakarta Sans', sans-serif;
            --font-serif: 'Lora', Georgia, serif;
        }

        html, body {
            height: 100%; overflow: hidden;
            font-family: var(--font-head);
            background: var(--navy-900);
            color: var(--white);
        }

        /* ── BACKGROUND ── */
        .bg {
            position: fixed; inset: 0; z-index: 0;
            background: linear-gradient(175deg, var(--navy-800) 0%, var(--navy-900) 55%, var(--navy-950) 100%);
        }
        .bg::after {
            content: ''; position: absolute; inset: 0;
            background-image: repeating-linear-gradient(
                -55deg, transparent, transparent 40px,
                rgba(255,255,255,0.018) 40px, rgba(255,255,255,0.018) 41px
            );
        }
        .bg-glow {
            position: fixed; top: -160px; left: 50%; transform: translateX(-50%);
            width: 900px; height: 400px;
            background: radial-gradient(ellipse at 50% 0%, rgba(37,99,235,0.20) 0%, transparent 70%);
            z-index: 0; pointer-events: none;
        }
        .bg-bar {
            position: fixed; top: 0; right: 0; width: 3px; height: 100vh;
            background: linear-gradient(to bottom, transparent 0%, var(--blue-vivid) 30%, var(--sky) 60%, transparent 100%);
            opacity: 0.35; z-index: 0;
        }

        /* ── NAV (56px) ── */
        nav {
            position: fixed; top: 0; left: 0; right: 0;
            display: flex; align-items: center; justify-content: space-between;
            height: 56px; padding: 0 2.5rem;
            background: var(--navy-950); border-bottom: 1px solid var(--border);
            z-index: 100;
        }
        .nav-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .nav-logo {
            width: 32px; height: 32px; background: var(--blue-vivid);
            display: flex; align-items: center; justify-content: center;
            clip-path: polygon(0 0, 100% 0, 100% 75%, 75% 100%, 0 100%);
        }
        .nav-logo svg { width: 16px; height: 16px; fill: white; }
        .nav-wordmark { display: flex; flex-direction: column; line-height: 1; }
        .nav-wordmark-main { font-size: 0.95rem; font-weight: 800; color: var(--white); letter-spacing: 0.12em; }
        .nav-wordmark-sub { font-size: 0.58rem; font-weight: 500; color: var(--sky); letter-spacing: 0.08em; margin-top: 2px; }
        .nav-back {
            display: inline-flex; align-items: center; gap: 7px;
            font-size: 0.78rem; font-weight: 600; letter-spacing: 0.04em;
            color: var(--muted); text-decoration: none; transition: color 0.15s;
        }
        .nav-back:hover { color: var(--white); }
        .nav-back svg { width: 13px; height: 13px; }

        /* ── FOOTER (36px) ── */
        .page-footer {
            position: fixed; bottom: 0; left: 0; right: 0;
            height: 36px; padding: 0 2.5rem;
            border-top: 1px solid var(--border); background: var(--navy-950);
            display: flex; justify-content: space-between; align-items: center;
            z-index: 100;
        }
        .footer-copy { font-size: 0.65rem; font-weight: 500; color: rgba(255,255,255,0.25); letter-spacing: 0.04em; }
        .footer-badge { font-size: 0.6rem; font-weight: 700; color: var(--gold); letter-spacing: 0.1em; text-transform: uppercase; }

        /* ── PAGE ── */
        .page {
            position: relative; z-index: 1;
            height: 100vh;
            display: flex; align-items: center; justify-content: center;
            padding: 56px 1.5rem 36px;
        }

        /* ── LOGIN CARD ── */
        .login-card {
            display: grid; grid-template-columns: 1fr 1.35fr;
            width: 100%; max-width: 800px;
            height: 100%; max-height: calc(100vh - 112px);
            background: var(--border); gap: 1px;
            border: 1px solid var(--border); overflow: hidden;
            opacity: 0; transform: translateY(18px);
            animation: revealUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.1s forwards;
        }
        @keyframes revealUp { to { opacity: 1; transform: translateY(0); } }

        /* ── LEFT ── */
        .login-left {
            background: rgba(6, 13, 31, 0.95);
            padding: 1.75rem;
            display: flex; flex-direction: column; justify-content: flex-start;
            overflow: hidden;
        }
        .login-brand { display: flex; flex-direction: column; gap: 0.85rem; }
        .brand-eyebrow { display: inline-flex; align-items: center; gap: 8px; }
        .eyebrow-line { width: 22px; height: 2px; background: var(--gold); }
        .eyebrow-text { font-size: 0.6rem; font-weight: 700; letter-spacing: 0.18em; color: var(--gold-light); text-transform: uppercase; }
        .brand-title { font-size: clamp(1.4rem, 2vw, 1.9rem); font-weight: 800; line-height: 1.1; letter-spacing: -0.03em; color: var(--white); }
        .brand-title-accent { font-family: var(--font-serif); font-style: italic; font-weight: 500; color: var(--sky); }
        .brand-desc { font-size: 0.775rem; line-height: 1.65; color: var(--muted); }
        .brand-features { display: flex; flex-direction: column; gap: 1px; background: var(--border); border: 1px solid var(--border); }
        .feature-item { display: flex; align-items: center; gap: 0.6rem; background: rgba(11,23,48,0.8); padding: 0.55rem 0.85rem; }
        .feature-dot { width: 5px; height: 5px; background: var(--blue-mid); border-radius: 50%; flex-shrink: 0; }
        .feature-text { font-size: 0.72rem; color: var(--muted); }

        /* ── RIGHT ── */
        .login-right {
            background: rgba(11, 23, 48, 0.85);
            padding: 1.75rem 2rem;
            display: flex; flex-direction: column; justify-content: center;
            overflow-y: auto;
        }

        .form-header { margin-bottom: 1rem; }
        .form-title { font-size: 1.2rem; font-weight: 800; letter-spacing: -0.03em; color: var(--white); margin-bottom: 0.2rem; }
        .form-subtitle { font-size: 0.75rem; color: var(--muted); }

        /* ── ALERTS ── */
        .alert {
            padding: 0.6rem 0.8rem; font-size: 0.75rem; font-weight: 600;
            margin-bottom: 0.8rem;
            display: flex; align-items: center; gap: 0.55rem;
            border-left: 3px solid;
        }
        .alert-success { background: rgba(21,128,61,0.15); border-color: #22c55e; color: #86efac; }
        .alert-error   { background: rgba(185,28,28,0.15);  border-color: #ef4444; color: #fca5a5; }
        .alert-info {
            background: rgba(37,99,235,0.12); border-color: var(--blue-mid); color: var(--sky);
            animation: slideDown 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes slideDown { from { transform: translateY(-10px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .alert-close {
            background: none; border: none; color: var(--muted); font-size: 1rem;
            cursor: pointer; margin-left: auto; opacity: 0.6; transition: opacity 0.15s; padding: 0; line-height: 1;
        }
        .alert-close:hover { opacity: 1; }

        /* ── FIELDS ── */
        .form-group { margin-bottom: 0.8rem; }
        .form-group label {
            display: block; font-size: 0.66rem; font-weight: 700;
            letter-spacing: 0.08em; color: var(--sky); text-transform: uppercase; margin-bottom: 0.38rem;
        }
        .form-group input {
            width: 100%; padding: 0.58rem 0.85rem;
            background: rgba(6,13,31,0.8); border: 1.5px solid var(--border);
            color: var(--white); font-family: var(--font-head); font-size: 0.84rem;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .form-group input::placeholder { color: rgba(232,238,248,0.22); }
        .form-group input:focus {
            outline: none; border-color: var(--blue-mid);
            background: rgba(16,32,64,0.9);
            box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
        }
        .error-message { font-size: 0.67rem; color: #fca5a5; margin-top: 0.3rem; font-weight: 600; }

        .remember-row { display: flex; align-items: center; gap: 0.55rem; margin-bottom: 0.9rem; }
        .remember-row input[type="checkbox"] { width: 14px; height: 14px; accent-color: var(--blue-vivid); cursor: pointer; }
        .remember-row label { font-size: 0.73rem; font-weight: 500; color: var(--muted); cursor: pointer; }

        /* ── BUTTONS ── */
        .btn-submit {
            width: 100%; padding: 0.68rem;
            background: var(--blue-vivid); color: white; border: none;
            font-family: var(--font-head); font-size: 0.84rem; font-weight: 700; letter-spacing: 0.04em;
            cursor: pointer; position: relative; overflow: hidden;
            transition: background 0.2s, transform 0.15s;
        }
        .btn-submit::after {
            content: ''; position: absolute; bottom: 0; left: 0;
            width: 100%; height: 2px; background: var(--gold);
            transform: scaleX(0); transform-origin: left; transition: transform 0.25s ease;
        }
        .btn-submit:hover { background: #1d4ed8; transform: translateY(-1px); }
        .btn-submit:hover::after { transform: scaleX(1); }
        .btn-submit:active { transform: translateY(0); }

        .divider {
            display: flex; align-items: center; gap: 0.85rem; margin: 0.8rem 0;
            color: rgba(232,238,248,0.2); font-size: 0.66rem; font-weight: 600;
            letter-spacing: 0.1em; text-transform: uppercase;
        }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        .btn-google {
            width: 100%; padding: 0.62rem;
            background: transparent; border: 1.5px solid var(--border);
            color: var(--muted); font-family: var(--font-head);
            font-size: 0.78rem; font-weight: 600; letter-spacing: 0.03em;
            cursor: pointer; text-decoration: none;
            display: flex; align-items: center; justify-content: center; gap: 9px;
            transition: border-color 0.2s, color 0.2s, background 0.2s;
        }
        .btn-google:hover { border-color: rgba(59,130,246,0.5); color: var(--white); background: rgba(37,99,235,0.08); }
        .btn-google svg { width: 16px; height: 16px; flex-shrink: 0; }

        .form-footer { margin-top: 0.8rem; padding-top: 0.8rem; border-top: 1px solid var(--border); text-align: center; }
        .form-footer a {
            font-size: 0.73rem; font-weight: 600; color: var(--muted); text-decoration: none;
            display: inline-flex; align-items: center; gap: 5px; transition: color 0.15s;
        }
        .form-footer a:hover { color: var(--sky); }

        /* ── RESPONSIVE ── */
        @media (max-width: 680px) {
            nav, .page-footer { padding: 0 1.25rem; }
            .login-card { grid-template-columns: 1fr; }
            .login-left { padding: 1.5rem; max-height: none; }
            .login-right { padding: 1.5rem; }
            .brand-desc { display: none; }
        }
    </style>
</head>
<body>

<div class="bg"></div>
<div class="bg-glow"></div>
<div class="bg-bar"></div>

<!-- NAV -->
<nav>
    <a href="{{ url('/') }}" class="nav-brand">
        <div class="nav-logo">
            <svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
        </div>
        <div class="nav-wordmark">
            <span class="nav-wordmark-main">STORVA</span>
            <span class="nav-wordmark-sub">Smart Drawer System</span>
        </div>
    </a>
    <a href="{{ url('/') }}" class="nav-back">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
        Kembali ke Beranda
    </a>
</nav>

<!-- PAGE -->
<div class="page">
    <div class="login-card">

        <!-- LEFT -->
        <div class="login-left">
            <div class="login-brand">
                <div class="brand-eyebrow">
                    <div class="eyebrow-line"></div>
                    <span class="eyebrow-text">Politeknik ATMI Surakarta</span>
                </div>
                <h1 class="brand-title">
                    Sistem<br>
                    <span class="brand-title-accent">Peminjaman</span><br>
                    Alat Lab
                </h1>
                <p class="brand-desc">
                    Platform terpadu untuk mengelola peminjaman peralatan laboratorium — dari pengajuan hingga pengembalian, semua tercatat secara real-time.
                </p>
                <div class="brand-features">
                    <div class="feature-item">
                        <div class="feature-dot"></div>
                        <div class="feature-text">Inventaris terpusat seluruh peralatan lab</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-dot"></div>
                        <div class="feature-text">Monitoring status peminjaman real-time</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-dot"></div>
                        <div class="feature-text">Pengajuan digital — tanpa formulir kertas</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT (FORM) -->
        <div class="login-right">

            <div class="form-header">
                <div class="form-title">Selamat Datang</div>
                <div class="form-subtitle">Masuk untuk melanjutkan ke sistem STORVA</div>
            </div>

            @if(session('success'))
            <div class="alert alert-success">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-error">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ session('error') }}
            </div>
            @endif

            @if(session('info'))
            <div class="alert alert-info">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span>{{ session('info') }}</span>
                <button class="alert-close" onclick="this.parentElement.remove()" type="button">×</button>
            </div>
            @endif

            @if($errors->has('nim'))
            <div class="alert alert-error">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ $errors->first('nim') }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label for="nim">Username</label>
                    <input type="text" id="nim" name="nim" value="{{ old('nim') }}"
                        required autofocus placeholder="Contoh: 20232006">
                    @error('nim')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                        required placeholder="Masukkan password Anda">
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <div class="remember-row">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn-submit">Masuk ke Sistem</button>
            </form>

            <div class="divider"><span>atau</span></div>

            <a href="{{ route('google.login') }}" class="btn-google">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Login dengan Google ATMI
            </a>

            <div class="form-footer">
                <a href="{{ url('/') }}">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
                    Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="page-footer">
    <span class="footer-copy">© {{ date('Y') }} Smart Drawer · Politeknik ATMI Surakarta</span>
    <span class="footer-badge">ATMI Surakarta</span>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const infoAlert = document.querySelector('.alert-info');
        if (infoAlert) {
            setTimeout(function () {
                infoAlert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                infoAlert.style.opacity = '0';
                infoAlert.style.transform = 'translateY(-10px)';
                setTimeout(() => infoAlert.remove(), 500);
            }, 10000);
        }
    });
</script>
</body>
</html>