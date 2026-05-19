<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Smart Drawer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #162032;
            --sidebar-hover: #1e2d45;
            --sidebar-active: #2e4a6e;
            --sidebar-accent: #4d8ef0;
            --sidebar-text: #e2eaf5;
            --sidebar-text-muted: rgba(226, 234, 245, 0.5);
            --sidebar-border: rgba(226, 234, 245, 0.08);

            --sidebar-width: 220px;
            --topbar-h: 64px;
            --body-bg: #f0f3f9;
            --card-bg: #ffffff;
            --text-main: #0f1e35;
            --text-muted: #64748b;
            --border: #d8e0ec;
            --radius: 14px;
            --shadow: 0 2px 16px rgba(15,30,53,.08);
            --btn-main: #2e5d9e;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--body-bg);
            min-height: 100vh;
            display: flex;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            min-height: 100vh;
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 200;
            transition: transform 0.3s cubic-bezier(0.4,0,0.2,1);
            box-shadow: 2px 0 16px rgba(0,0,0,0.18);
        }

        .sidebar::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 180% 80% at 20% 0%, rgba(46,93,158,.2) 0%, transparent 70%),
                radial-gradient(ellipse 120% 60% at 80% 100%, rgba(30,64,128,.15) 0%, transparent 60%);
            pointer-events: none;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 22px 20px 18px;
            border-bottom: 1px solid var(--sidebar-border);
            position: relative;
        }

        .logo-icon-box {
            width: 38px;
            height: 38px;
            background: linear-gradient(145deg, #2e5d9e, #152e63);
            color: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(46,93,158,.45);
        }

        .logo-text {
            font-size: 15px;
            font-weight: 800;
            color: var(--sidebar-text);
            letter-spacing: -0.3px;
        }

        .logo-sub {
            font-size: 10px;
            color: var(--sidebar-accent);
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .nav-section-label {
            font-size: 10px;
            font-weight: 800;
            color: var(--sidebar-text-muted);
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 20px 20px 6px;
            position: relative;
        }

        .nav-list {
            list-style: none;
            padding: 0 10px;
            position: relative;
        }

        .nav-list li a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 13px;
            color: var(--sidebar-text-muted);
            text-decoration: none;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            transition: all 0.18s;
            margin-bottom: 2px;
        }

        .nav-list li a .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        .nav-list li a:hover {
            background: var(--sidebar-hover);
            color: var(--sidebar-text);
        }

        .nav-list li a.active {
            background: var(--sidebar-active);
            color: #fff;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(30,64,128,.35);
        }

        .nav-list li a.active .nav-icon { color: var(--sidebar-accent); }

        /* User card at bottom */
        .sidebar-user {
            margin-top: auto;
            padding: 16px 14px;
            border-top: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
        }

        .sidebar-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(145deg, #4d8ef0, #2e5d9e);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 800;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(46,93,158,.45);
        }

        .sidebar-user-info { flex: 1; min-width: 0; }
        .sidebar-user-name { font-size: 13px; font-weight: 800; color: var(--sidebar-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .sidebar-user-role { font-size: 11px; color: var(--sidebar-text-muted); font-weight: 500; }

        .sidebar-logout {
            background: none;
            border: none;
            color: var(--sidebar-text-muted);
            cursor: pointer;
            font-size: 15px;
            padding: 4px;
            border-radius: 6px;
            transition: color 0.15s;
            flex-shrink: 0;
        }
        .sidebar-logout:hover { color: #ef4444; }

        /* ===== MAIN CONTENT ===== */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== TOP BAR ===== */
        .topbar {
            height: var(--topbar-h);
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 28px;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 4px rgba(15,30,53,.06);
        }

        .topbar-breadcrumb {
            flex: 1;
            font-size: 13px;
            color: var(--text-muted);
        }

        .topbar-breadcrumb strong {
            color: var(--text-main);
            font-weight: 700;
        }

        .mobile-toggle {
            display: none;
            background: none;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            color: var(--text-main);
            cursor: pointer;
            padding: 6px 10px;
            font-size: 16px;
        }

        /* ===== ALERTS ===== */
        .alert-bar {
            margin: 20px 28px 0;
            padding: 13px 18px;
            border-radius: var(--radius);
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-bar.success { background: #e8edf5; color: #1e4080; border-left: 4px solid #2e5d9e; }
        .alert-bar.error { background: #fee2e2; color: #b91c1c; border-left: 4px solid #ef4444; }

        /* ===== PAGE CONTENT ===== */
        .page-content { padding: 24px 28px; flex: 1; }

        /* ===== FOOTER ===== */
        footer {
            background: var(--card-bg);
            border-top: 1px solid var(--border);
            text-align: center;
            padding: 14px;
            font-size: 12.5px;
            color: var(--text-muted);
        }

        /* ===== OVERLAY ===== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 150;
            backdrop-filter: blur(2px);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .mobile-toggle { display: flex; align-items: center; }
            .sidebar-overlay.active { display: block; }
        }

        @media (max-width: 600px) {
            .page-content { padding: 16px 14px; }
            .topbar { padding: 0 14px; }
            .alert-bar { margin: 14px 14px 0; }
        }
    </style>

    @stack('styles')
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon-box">📦</div>
        <div>
            <div class="logo-text">Smart Drawer</div>
            <div class="logo-sub">Politeknik ATMI</div>
        </div>
    </div>

    <div class="nav-section-label">Menu</div>
    <ul class="nav-list">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-home"></i></span> Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('admin.alat.index') }}" class="{{ request()->routeIs('admin.alat.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-box-open"></i></span> Daftar Alat
            </a>
        </li>
        <li>
            <a href="{{ route('admin.peminjaman.index') }}" class="{{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-clipboard-list"></i></span> Peminjaman
            </a>
        </li>
    </ul>

    <div class="nav-section-label">Laporan</div>
    <ul class="nav-list">
        <li>
            <a href="#">
                <span class="nav-icon"><i class="fas fa-history"></i></span> Riwayat
            </a>
        </li>
    </ul>

    <div class="sidebar-user">
        <div class="sidebar-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <div class="sidebar-user-info">
            <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
            <div class="sidebar-user-role">Administrator</div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="sidebar-logout" title="Logout">
                <i class="fas fa-sign-out-alt"></i>
            </button>
        </form>
    </div>
</aside>

<div class="main-wrapper">
    <div class="topbar">
        <button class="mobile-toggle" onclick="openSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <div class="topbar-breadcrumb">
            Smart Drawer &rsaquo; <strong>@yield('title', 'Dashboard')</strong>
        </div>
        <div style="display:flex;align-items:center;gap:10px;">
            <div style="width:8px;height:8px;background:#4d8ef0;border-radius:50%;"></div>
            <span style="font-size:13px;font-weight:700;color:var(--text-main);">{{ auth()->user()->name }}</span>
        </div>
    </div>

    <div class="page-content">
        @if(session('success'))
        <div class="alert-bar success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert-bar error">
            <i class="fas fa-times-circle"></i> {{ session('error') }}
        </div>
        @endif

        @yield('content')
    </div>

    <footer>
        &copy; 2025 Smart Drawer &mdash; Politeknik ATMI Surakarta. All rights reserved.
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('sidebarOverlay').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('active');
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });

    setTimeout(() => {
        document.querySelectorAll('.alert-bar').forEach(el => {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 5000);
</script>

<script>window.sessionLifetime = {{ config('session.lifetime') }};</script>

<div id="sessionExpiredModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.65); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:white; border-radius:20px; padding:40px 32px; max-width:360px; width:90%; text-align:center; box-shadow:0 24px 64px rgba(0,0,0,0.25);">
        <div style="width:64px;height:64px;background:#e8edf5;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:28px;">🔒</div>
        <h4 style="color:var(--text-main);margin:0 0 8px;font-size:18px;font-weight:800;">Session Timeout</h4>
        <p style="color:var(--text-muted);margin:0 0 24px;font-size:14px;line-height:1.6;">Sesi Anda telah berakhir. Silakan login kembali untuk melanjutkan.</p>
        <button onclick="redirectToLogin()" style="width:100%;padding:13px;background:var(--btn-main);color:white;border:none;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;">
            OK, Kembali ke Login
        </button>
    </div>
</div>

<script src="{{ asset('js/session-timeout.js') }}"></script>
@stack('scripts')
</body>
</html>