<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Smart Drawer</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
        }

        /* ===================== SIDEBAR ===================== */
        .sidebar {
            width: 230px;
            min-height: 100vh;
            background: #0d1b2e;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            border-right: 1px solid rgba(0, 201, 167, 0.1);
            box-shadow: 4px 0 24px rgba(13, 27, 46, 0.4);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 20px 16px 16px;
            border-bottom: 1px solid rgba(0, 201, 167, 0.1);
        }

        .logo-icon {
            width: 34px;
            height: 34px;
            background: rgba(0, 201, 167, 0.15);
            border: 1px solid rgba(0, 201, 167, 0.3);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .logo-text {
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
        }

        /* User info block */
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 16px;
            background: rgba(255, 255, 255, 0.05);
            margin: 12px 12px 0;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(0, 201, 167, 0.2);
            border: 1.5px solid rgba(0, 201, 167, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: #00c9a7;
            flex-shrink: 0;
        }

        .user-info-text {
            overflow: hidden;
        }

        .user-name {
            color: #e2e8f0;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            color: #64748b;
            font-size: 11px;
        }

        /* Nav */
        .nav-label {
            color: #475569;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 16px 16px 6px;
        }

        .nav-menu {
            list-style: none;
            padding: 0 10px;
            flex: 1;
        }

        .nav-menu li + li {
            margin-top: 2px;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-menu a:hover {
            background: rgba(255, 255, 255, 0.06);
            color: #ffffff;
        }

        .nav-menu a.active {
            background: rgba(0, 201, 167, 0.15);
            color: #00c9a7;
            border: 1px solid rgba(0, 201, 167, 0.2);
        }

        .nav-icon {
            font-size: 15px;
            width: 18px;
            text-align: center;
            flex-shrink: 0;
        }

        /* Koin badge di sidebar */
        .sidebar-koin {
            margin: 0 12px 12px;
            background: rgba(0, 201, 167, 0.08);
            border: 1px solid rgba(0, 201, 167, 0.15);
            border-radius: 10px;
            padding: 12px 14px;
        }

        .sidebar-koin-label {
            font-size: 10px;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 6px;
        }

        .sidebar-koin-value {
            font-size: 20px;
            font-weight: 700;
            color: #00c9a7;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 6px;
        }

        .sidebar-koin-bar {
            height: 4px;
            background: rgba(0, 201, 167, 0.15);
            border-radius: 4px;
            overflow: hidden;
        }

        .sidebar-koin-fill {
            height: 100%;
            background: #00c9a7;
            border-radius: 4px;
        }

        /* Logout */
        .sidebar-footer {
            padding: 10px 12px 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            margin-top: auto;
        }

        .logout-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            color: #ef4444;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            transition: background 0.2s;
        }

        .logout-link:hover {
            background: rgba(239, 68, 68, 0.1);
        }

        /* ===================== MAIN CONTENT ===================== */
        .main-wrapper {
            margin-left: 230px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Topbar */
        .topbar {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 0 24px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }

        .topbar-breadcrumb {
            font-size: 13px;
            color: #94a3b8;
        }

        .topbar-breadcrumb span {
            color: #1e293b;
            font-weight: 600;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .notif-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 16px;
            color: #64748b;
        }

        /* Mobile menu button */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: 1px solid rgba(0,201,167,0.3);
            border-radius: 7px;
            color: #00c9a7;
            cursor: pointer;
            padding: 6px 10px;
            font-size: 18px;
            line-height: 1;
        }

        main {
            flex: 1;
            padding: 24px;
        }

        /* Footer */
        footer {
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
            padding: 14px 24px;
            text-align: center;
        }

        footer p {
            font-size: 12px;
            color: #94a3b8;
        }

        /* Alerts */
        .flash-alert {
            border-radius: 10px;
            padding: 13px 18px;
            margin-bottom: 16px;
            font-size: 13px;
            font-weight: 500;
        }

        .flash-success {
            background: rgba(0, 201, 167, 0.1);
            color: #0f766e;
            border-left: 4px solid #00c9a7;
        }

        .flash-error {
            background: rgba(244, 63, 94, 0.1);
            color: #be123c;
            border-left: 4px solid #f43f5e;
        }

        /* Overlay */
        .nav-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(13, 27, 46, 0.65);
            z-index: 999;
        }

        .nav-overlay.active { display: block; }

        /* ===================== RESPONSIVE ===================== */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
            }

            .mobile-menu-btn {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            main {
                padding: 16px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="nav-overlay" id="navOverlay" onclick="closeSidebar()"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">📦</div>
        <span class="logo-text">Smart Drawer</span>
    </div>

    <div class="sidebar-user">
        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <div class="user-info-text">
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">{{ auth()->user()->nim }}</div>
        </div>
    </div>

    <div class="nav-label" style="margin-top:4px;">Menu Utama</div>

    <ul class="nav-menu">
        <li>
            <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">🏠</span> Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('user.katalog') }}" class="{{ request()->routeIs('user.katalog') || request()->routeIs('user.alat.*') ? 'active' : '' }}">
                <span class="nav-icon">📦</span> Katalog Alat
            </a>
        </li>
        <li>
            <a href="{{ route('user.riwayat') }}" class="{{ request()->routeIs('user.riwayat') || request()->routeIs('user.peminjaman.*') ? 'active' : '' }}">
                <span class="nav-icon">📜</span> Riwayat
            </a>
        </li>
        <li>
            <a href="{{ route('user.settings') }}" class="{{ request()->routeIs('user.settings') ? 'active' : '' }}">
                <span class="nav-icon">⚙️</span> Pengaturan
            </a>
        </li>
    </ul>

    <!-- Koin di sidebar -->
    <div class="sidebar-koin">
        <div class="sidebar-koin-label">🪙 Koin Tersedia</div>
        <div class="sidebar-koin-value">
            {{ auth()->user()->koin }} <span style="font-size:13px;color:#64748b;font-weight:400;">/ 10</span>
        </div>
        <div class="sidebar-koin-bar">
            <div class="sidebar-koin-fill" style="width: {{ auth()->user()->getPersentaseKoin() }}%"></div>
        </div>
    </div>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-link">
                <span class="nav-icon">🚪</span> Logout
            </button>
        </form>
    </div>
</aside>

<!-- MAIN WRAPPER -->
<div class="main-wrapper">

    <!-- Topbar -->
    <div class="topbar">
        <div style="display:flex;align-items:center;gap:12px;">
            <button class="mobile-menu-btn" onclick="toggleSidebar()">☰</button>
            <div class="topbar-breadcrumb">
                Smart Drawer › <span>@yield('page-title', 'Dashboard')</span>
            </div>
        </div>
        <div class="topbar-right">
            <button class="notif-btn" title="Notifikasi">🔔</button>
        </div>
    </div>

    <main>
        @if(session('success'))
        <div class="flash-alert flash-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="flash-alert flash-error">❌ {{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer>
        <p>&copy; 2025 Smart Drawer ATMI. Politeknik ATMI Surakarta. All rights reserved.</p>
    </footer>

</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
        document.getElementById('navOverlay').classList.toggle('active');
        document.body.style.overflow = document.getElementById('sidebar').classList.contains('active') ? 'hidden' : '';
    }

    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('active');
        document.getElementById('navOverlay').classList.remove('active');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });

    setTimeout(function () {
        document.querySelectorAll('.flash-alert').forEach(function (el) {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 500);
        });
    }, 5000);
</script>

@stack('scripts')

<script>
    window.sessionLifetime = {{ config('session.lifetime') }};
</script>

<div id="sessionExpiredModal" style="display:none; position:fixed; inset:0; background:rgba(13,27,46,0.85); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#132338; border:1px solid rgba(0,201,167,0.2); border-radius:16px; padding:40px 30px; max-width:380px; width:90%; text-align:center; box-shadow:0 20px 60px rgba(0,0,0,0.5);">
        <div style="font-size:56px; margin-bottom:15px;">🔒</div>
        <h4 style="color:#e2e8f0; margin:0 0 10px; font-size:20px;">SESSION TIMEOUT</h4>
        <p style="color:#94a3b8; margin:0 0 20px; font-size:14px; line-height:1.5;">Klik tombol OK untuk login kembali.</p>
        <button
            onclick="redirectToLogin()"
            style="width:100%; padding:13px 20px; background:linear-gradient(135deg,#00c9a7,#0ea5e9); color:#0d1b2e; border:none; border-radius:10px; font-size:15px; font-weight:700; cursor:pointer;"
        >OK, Kembali ke Login</button>
    </div>
</div>

<script src="{{ asset('js/session-timeout.js') }}"></script>

</body>
</html>