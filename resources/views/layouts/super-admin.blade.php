<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Smart Drawer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Navy palette */
            --n50:  #eef1f8;
            --n100: #cdd5e8;
            --n200: #9aadd1;
            --n300: #6585ba;
            --n400: #3a63a8;
            --n500: #254d8e;
            --n600: #1a3a70;
            --n700: #112750;
            --n800: #091630;

            --ink:    #06111f;
            --ink2:   #1e3252;
            --ink3:   #4a6080;
            --ink4:   #8aa0b8;

            --surface:  #ffffff;
            --canvas:   #f2f5fa;
            --panel:    #f8fafd;
            --line:     #dce4ef;
            --line2:    #c2cfdf;

            --r-sm: 10px;
            --r-md: 16px;
            --r-lg: 22px;
            --r-xl: 28px;

            --sh-sm: 0 1px 4px rgba(6,17,50,.06), 0 0 0 1px rgba(6,17,50,.04);
            --sh-md: 0 4px 20px rgba(6,17,50,.09), 0 1px 4px rgba(6,17,50,.05);
            --sh-lg: 0 12px 40px rgba(6,17,50,.12), 0 2px 8px rgba(6,17,50,.06);

            --sidebar-w: 240px;
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--canvas);
            min-height: 100vh;
            color: var(--ink);
            display: flex;
            overflow-x: hidden;
        }

        /* ─── SIDEBAR ─── */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--ink);
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0; top: 0;
            z-index: 200;
            overflow: hidden;
        }

        /* subtle texture overlay */
        .sidebar::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 180% 80% at 20% 0%, rgba(58,99,168,.22) 0%, transparent 70%),
                radial-gradient(ellipse 120% 60% at 80% 100%, rgba(37,77,142,.15) 0%, transparent 60%);
            pointer-events: none;
        }

        .sidebar-logo {
            padding: 28px 24px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,.07);
            position: relative;
        }

        .logo-mark {
            width: 40px; height: 40px;
            border-radius: var(--r-sm);
            background: linear-gradient(145deg, var(--n400) 0%, var(--n600) 100%);
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            box-shadow: 0 4px 12px rgba(58,99,168,.45);
            flex-shrink: 0;
        }

        .logo-text {
            font-family: 'Nunito', sans-serif;
            font-weight: 700;
            font-size: 17px;
            color: #fff;
            line-height: 1.1;
        }

        .logo-text small {
            display: block;
            font-family: 'Nunito', sans-serif;
            font-weight: 400;
            font-size: 10.5px;
            color: rgba(255,255,255,.4);
            letter-spacing: .06em;
            text-transform: uppercase;
            margin-top: 1px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 20px 12px;
            display: flex;
            flex-direction: column;
            gap: 2px;
            position: relative;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(255,255,255,.25);
            padding: 14px 12px 6px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 14px;
            border-radius: var(--r-sm);
            color: rgba(255,255,255,.55);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: all .18s ease;
            position: relative;
        }

        .nav-link i {
            width: 18px;
            text-align: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.07);
            color: rgba(255,255,255,.9);
        }

        .nav-link.active {
            background: var(--n500);
            color: #fff;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(37,77,142,.50);
        }

        .nav-link.active i { opacity: 1; }

        /* pill badge */
        .nav-badge {
            margin-left: auto;
            background: rgba(255,255,255,.12);
            color: rgba(255,255,255,.6);
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 99px;
        }

        .nav-link.active .nav-badge {
            background: rgba(255,255,255,.2);
            color: #fff;
        }

        /* Sidebar bottom user card */
        .sidebar-user {
            padding: 16px 16px;
            border-top: 1px solid rgba(255,255,255,.07);
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
        }

        .user-avatar-sm {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(145deg, var(--n300), var(--n600));
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(58,99,168,.40);
        }

        .user-meta { flex: 1; min-width: 0; }
        .user-meta-name { font-size: 13px; font-weight: 600; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-meta-role { font-size: 11px; color: rgba(255,255,255,.35); }

        .logout-icon-btn {
            width: 32px; height: 32px;
            border-radius: var(--r-sm);
            background: rgba(255,255,255,.06);
            border: none;
            color: rgba(255,255,255,.4);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            font-size: 13px;
            transition: all .18s;
            flex-shrink: 0;
        }

        .logout-icon-btn:hover { background: rgba(220,50,50,.2); color: #ff8080; }

        /* ─── MAIN WRAPPER ─── */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        /* ─── TOPBAR ─── */
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--line);
            padding: 0 32px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky; top: 0; z-index: 100;
            box-shadow: var(--sh-sm);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-title {
            font-family: 'Nunito', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--ink);
        }

        .topbar-breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            color: var(--ink4);
        }

        .topbar-breadcrumb span { color: var(--ink3); font-weight: 500; }
        .topbar-breadcrumb i { font-size: 9px; }

        .topbar-right { display: flex; align-items: center; gap: 10px; }

        .topbar-badge {
            display: flex; align-items: center; gap: 6px;
            padding: 6px 14px;
            border-radius: 99px;
            background: var(--n50);
            border: 1px solid var(--n100);
            font-size: 12.5px;
            font-weight: 600;
            color: var(--n600);
        }

        .topbar-badge i { font-size: 11px; }

        /* ─── CONTENT ─── */
        .page-content { flex: 1; padding: 32px; }

        /* ─── ALERTS ─── */
        .alert-success, .alert-error {
            padding: 13px 18px;
            border-radius: var(--r-md);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .alert-success { background: var(--n50); color: var(--n700); border: 1px solid var(--n100); }
        .alert-error   { background: #fff5f5; color: #9b2226; border: 1px solid #fdd; }

        /* ─── CARD ─── */
        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--r-lg);
            box-shadow: var(--sh-sm);
        }

        .card-header {
            background: var(--surface);
            border-bottom: 1px solid var(--line);
            border-radius: var(--r-lg) var(--r-lg) 0 0 !important;
        }

        /* ─── FOOTER ─── */
        footer {
            background: var(--surface);
            border-top: 1px solid var(--line);
            text-align: center;
            padding: 18px 32px;
        }

        footer p { font-size: 12.5px; color: var(--ink4); margin: 0; }

        /* ─── MOBILE ─── */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: 1px solid var(--line);
            border-radius: var(--r-sm);
            color: var(--ink);
            font-size: 15px;
            cursor: pointer;
            padding: 7px 10px;
        }

        .sidebar-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.5);
            z-index: 199;
        }

        @media (max-width: 960px) {
            body { display: block; }
            .sidebar {
                left: calc(-1 * var(--sidebar-w));
                transition: left .28s ease;
            }
            .sidebar.open { left: 0; }
            .sidebar-overlay.open { display: block; }
            .main-wrapper { margin-left: 0; }
            .topbar { padding: 0 20px; }
            .page-content { padding: 20px; }
            .mobile-menu-btn { display: flex; align-items: center; }
        }

        @media (max-width: 480px) {
            .topbar-breadcrumb { display: none; }
            .page-content { padding: 16px; }
        }
    </style>

    @stack('styles')
</head>
<body>

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('super-admin.dashboard') }}" class="sidebar-logo" style="text-decoration:none;">
            <div class="logo-mark">📦</div>
            <div class="logo-text">
                Smart Drawer
                <small>Super Admin</small>
            </div>
        </a>

        <nav class="sidebar-nav">
            <div class="nav-label">Menu</div>

            <a href="{{ route('super-admin.dashboard') }}" class="nav-link {{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Dashboard
            </a>

            <a href="{{ route('super-admin.admins.index') }}" class="nav-link {{ request()->routeIs('super-admin.admins.*') ? 'active' : '' }}">
                <i class="fas fa-user-shield"></i> Kelola Admin
            </a>

            <a href="{{ route('super-admin.users.index') }}" class="nav-link {{ request()->routeIs('super-admin.users.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Kelola User
            </a>

            <a href="{{ route('super-admin.alat.index') }}" class="nav-link {{ request()->routeIs('super-admin.alat.*') ? 'active' : '' }}">
                <i class="fas fa-box"></i> Kelola Alat
            </a>

            <div class="nav-label">Laporan</div>

            <a href="{{ route('super-admin.peminjaman.index') }}" class="nav-link {{ request()->routeIs('super-admin.peminjaman.*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i> Peminjaman
            </a>

            <a href="{{ route('super-admin.riwayat-peminjaman') }}" class="nav-link {{ request()->routeIs('super-admin.riwayat-peminjaman') ? 'active' : '' }}">
                <i class="fas fa-history"></i> Riwayat
            </a>
        </nav>

        <div class="sidebar-user">
            <div class="user-avatar-sm">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="user-meta">
                <div class="user-meta-name">{{ auth()->user()->name }}</div>
                <div class="user-meta-role">Super Admin</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-icon-btn" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    {{-- MAIN --}}
    <div class="main-wrapper">

        {{-- TOPBAR --}}
        <header class="topbar">
            <div class="topbar-left">
                <button class="mobile-menu-btn" onclick="openSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <div class="topbar-title">@yield('title', 'Dashboard')</div>
                    <div class="topbar-breadcrumb">
                        Smart Drawer <i class="fas fa-chevron-right"></i>
                        <span>@yield('title', 'Dashboard')</span>
                    </div>
                </div>
            </div>
            <div class="topbar-right">
                <div class="topbar-badge">
                    <i class="fas fa-shield-alt"></i>
                    Super Admin
                </div>
            </div>
        </header>

        {{-- CONTENT --}}
        <main class="page-content">
            @if(session('success'))
            <div class="alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
            @endif

            @yield('content')
        </main>

        <footer>
            <p>&copy; 2025 Smart Drawer ATMI &mdash; Politeknik ATMI Surakarta. All rights reserved.</p>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openSidebar() {
            document.getElementById('sidebar').classList.add('open');
            document.getElementById('sidebarOverlay').classList.add('open');
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('open');
        }
        setTimeout(() => {
            document.querySelectorAll('.alert-success, .alert-error').forEach(el => {
                el.style.transition = 'opacity .5s';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 500);
            });
        }, 5000);
    </script>

    @stack('scripts')

    {{-- SESSION TIMEOUT --}}
    <script>window.sessionLifetime = {{ config('session.lifetime') }};</script>
    <div id="sessionExpiredModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:9999;align-items:center;justify-content:center;">
        <div style="background:#fff;border-radius:20px;padding:40px 32px;max-width:360px;width:90%;text-align:center;box-shadow:0 24px 60px rgba(0,0,0,.2);">
            <div style="width:64px;height:64px;border-radius:50%;background:#eef1f8;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:28px;">🔒</div>
            <h4 style="color:#06111f;margin:0 0 8px;font-size:18px;font-weight:700;">Sesi Berakhir</h4>
            <p style="color:#4a6080;margin:0 0 24px;font-size:14px;line-height:1.6;">Sesi Anda telah habis. Silakan login kembali untuk melanjutkan.</p>
            <button onclick="redirectToLogin()" style="width:100%;padding:12px;background:linear-gradient(135deg,#3a63a8,#1a3a70);color:#fff;border:none;border-radius:10px;font-size:15px;font-weight:700;cursor:pointer;font-family:inherit;">
                OK, Kembali ke Login
            </button>
        </div>
    </div>
    <script src="{{ asset('js/session-timeout.js') }}"></script>
    {{-- END SESSION TIMEOUT --}}
</body>
</html>