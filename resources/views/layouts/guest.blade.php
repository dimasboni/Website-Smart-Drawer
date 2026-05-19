<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'STORVA · Smart Drawer ATMI')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lora:ital,wght@0,600;1,500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy-950: #060d1f;
            --navy-900: #0b1730;
            --navy-800: #102040;
            --navy-700: #162d5c;
            --navy-600: #1d3d7a;
            --blue-vivid: #2563eb;
            --blue-mid:   #3b82f6;
            --sky:        #7dd3fc;
            --gold:       #f59e0b;
            --gold-light: #fcd34d;
            --white:      #ffffff;
            --off-white:  #e8eef8;
            --muted:      rgba(232,238,248,0.55);
            --border:     rgba(255,255,255,0.10);
            --font-head: 'Plus Jakarta Sans', sans-serif;
            --font-serif: 'Lora', Georgia, serif;
        }

        html, body {
            height: 100%;
            font-family: var(--font-head);
            background: var(--navy-900);
            color: var(--white);
            overflow-x: hidden;
        }

        /* ── BACKGROUND ── */
        .bg {
            position: fixed; inset: 0; z-index: 0;
            background: linear-gradient(175deg, var(--navy-800) 0%, var(--navy-900) 55%, var(--navy-950) 100%);
        }
        .bg::after {
            content: '';
            position: absolute; inset: 0;
            background-image: repeating-linear-gradient(
                -55deg,
                transparent,
                transparent 40px,
                rgba(255,255,255,0.018) 40px,
                rgba(255,255,255,0.018) 41px
            );
        }

        .bg-glow {
            position: fixed;
            top: -160px; left: 50%;
            transform: translateX(-50%);
            width: 900px; height: 400px;
            background: radial-gradient(ellipse at 50% 0%, rgba(37,99,235,0.20) 0%, transparent 70%);
            z-index: 0; pointer-events: none;
        }

        .bg-bar {
            position: fixed;
            top: 0; right: 0;
            width: 3px; height: 100vh;
            background: linear-gradient(to bottom, transparent 0%, var(--blue-vivid) 30%, var(--sky) 60%, transparent 100%);
            opacity: 0.35; z-index: 0;
        }

        .page {
            position: relative; z-index: 1;
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        /* ── NAV ── */
        nav {
            display: flex; align-items: center;
            justify-content: space-between;
            height: 68px;
            padding: 0 3rem;
            background: var(--navy-950);
            border-bottom: 1px solid var(--border);
            position: sticky; top: 0; z-index: 100;
        }

        .nav-brand {
            display: flex; align-items: center; gap: 14px;
            text-decoration: none;
        }
        .nav-logo {
            width: 36px; height: 36px;
            background: var(--blue-vivid);
            display: flex; align-items: center; justify-content: center;
            clip-path: polygon(0 0, 100% 0, 100% 75%, 75% 100%, 0 100%);
        }
        .nav-logo svg { width: 18px; height: 18px; fill: white; }

        .nav-wordmark { display: flex; flex-direction: column; line-height: 1; }
        .nav-wordmark-main {
            font-size: 1rem; font-weight: 800;
            color: var(--white); letter-spacing: 0.12em;
        }
        .nav-wordmark-sub {
            font-size: 0.6rem; font-weight: 500;
            color: var(--sky); letter-spacing: 0.08em; margin-top: 2px;
        }

        .nav-links {
            display: flex; align-items: center; gap: 0.25rem; list-style: none;
        }
        .nav-links a {
            padding: 0.4rem 1rem;
            font-size: 0.82rem; font-weight: 600;
            letter-spacing: 0.04em;
            color: var(--muted); text-decoration: none;
            border-bottom: 2px solid transparent;
            transition: color 0.15s, border-color 0.15s;
        }
        .nav-links a:hover { color: var(--white); }
        .nav-links a.active { color: var(--white); border-bottom-color: var(--blue-mid); }

        .btn-login {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 0.5rem 1.4rem;
            background: transparent;
            border: 1.5px solid rgba(59,130,246,0.6);
            color: var(--sky);
            font-family: var(--font-head);
            font-size: 0.8rem; font-weight: 700;
            letter-spacing: 0.06em;
            text-decoration: none;
            transition: background 0.2s, border-color 0.2s, color 0.2s;
        }
        .btn-login:hover {
            background: var(--blue-vivid);
            border-color: var(--blue-vivid);
            color: var(--white);
        }

        /* ── FOOTER ── */
        footer {
            border-top: 1px solid var(--border);
            background: var(--navy-950);
            padding: 1rem 3rem;
            display: flex; justify-content: space-between; align-items: center;
        }
        .footer-left { display: flex; align-items: center; gap: 1.5rem; }
        .footer-copy {
            font-size: 0.72rem; font-weight: 500;
            letter-spacing: 0.04em; color: rgba(255,255,255,0.3);
        }
        .footer-divider { width: 1px; height: 14px; background: var(--border); }
        .footer-badge {
            font-size: 0.65rem; font-weight: 700;
            letter-spacing: 0.1em; color: var(--gold); text-transform: uppercase;
        }
        .footer-links { display: flex; gap: 1.5rem; }
        .footer-links a {
            font-size: 0.72rem; font-weight: 600;
            letter-spacing: 0.05em; color: rgba(255,255,255,0.3);
            text-decoration: none; transition: color 0.15s;
        }
        .footer-links a:hover { color: var(--sky); }

        /* ── ANIMATIONS ── */
        .reveal {
            opacity: 0; transform: translateY(20px);
            animation: revealUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .reveal-1 { animation-delay: 0.08s; }
        .reveal-2 { animation-delay: 0.18s; }
        .reveal-3 { animation-delay: 0.26s; }
        .reveal-4 { animation-delay: 0.34s; }
        .reveal-5 { animation-delay: 0.42s; }

        .reveal-right {
            opacity: 0; transform: translateX(24px);
            animation: revealRight 0.6s cubic-bezier(0.22, 1, 0.36, 1) 0.2s forwards;
        }

        @keyframes revealUp { to { opacity: 1; transform: translateY(0); } }
        @keyframes revealRight { to { opacity: 1; transform: translateX(0); } }

        /* ── MAIN ── */
        main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 860px) {
            nav { padding: 0 1.5rem; }
            .nav-links { display: none; }
            footer { padding: 1rem 1.5rem; flex-direction: column; gap: 0.75rem; text-align: center; }
            .footer-left { justify-content: center; }
        }
    </style>
    @yield('styles')
</head>
<body>

<div class="bg"></div>
<div class="bg-glow"></div>
<div class="bg-bar"></div>

<div class="page">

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

        <ul class="nav-links">
            <li><a href="{{ url('/') }}" @class(['active' => request()->is('/')])>Beranda</a></li>
            <li><a href="{{ url('/about') }}" @class(['active' => request()->is('about')])>Tentang</a></li>
            <li><a href="{{ url('/contact') }}" @class(['active' => request()->is('contact')])>Kontak</a></li>
        </ul>

        <a href="{{ route('login') }}" class="btn-login">
            Masuk
            <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/>
            </svg>
        </a>
    </nav>

    <!-- MAIN CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer>
        <div class="footer-left">
            <span class="footer-copy">© {{ date('Y') }} Smart Drawer · Politeknik ATMI Surakarta</span>
            <div class="footer-divider"></div>
            <span class="footer-badge">ATMI Surakarta</span>
        </div>
        <div class="footer-links">
            <a href="{{ url('/about') }}">Tentang</a>
            <a href="{{ url('/contact') }}">Kontak</a>
        </div>
    </footer>

</div>
</body>
</html>