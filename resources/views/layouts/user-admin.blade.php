<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Smart Drawer</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy-950: #040d1a;
            --navy-900: #071224;
            --navy-800: #0d1f3c;
            --navy-700: #122a52;
            --navy-600: #163566;
            --navy-500: #1a4080;
            --navy-400: #2255a4;
            --navy-300: #3b72c8;
            --navy-200: #6697d8;
            --navy-100: #b8cff0;
            --navy-50:  #e8f0fa;

            --accent:       #38bdf8;
            --accent-glow:  rgba(56, 189, 248, 0.25);
            --accent-dim:   rgba(56, 189, 248, 0.10);

            --sidebar-w: 260px;
            --topbar-h: 64px;

            --text-primary:   #f0f6ff;
            --text-secondary: #94afd4;
            --text-muted:     #5c7a9e;

            --bg-main: #f0f4fb;
            --bg-card: #ffffff;
            --border:  rgba(0,0,0,0.07);

            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;

            --shadow-card: 0 2px 16px rgba(4,13,26,0.08);
            --shadow-sidebar: 4px 0 24px rgba(4,13,26,0.18);

            --font: 'Plus Jakarta Sans', sans-serif;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: var(--font);
            background: var(--bg-main);
            min-height: 100vh;
            overflow-x: hidden;
            color: #1a2b4a;
        }

        /* ===================== SIDEBAR ===================== */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--navy-900);
            display: flex;
            flex-direction: column;
            z-index: 900;
            box-shadow: var(--shadow-sidebar);
            transition: transform 0.3s cubic-bezier(.4,0,.2,1);
        }

        /* Subtle diagonal stripe texture */
        .sidebar::before {
            content: '';
            position: absolute;
            inset: 0;
            background: repeating-linear-gradient(
                135deg,
                transparent,
                transparent 40px,
                rgba(255,255,255,0.012) 40px,
                rgba(255,255,255,0.012) 41px
            );
            pointer-events: none;
        }

        /* Brand */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 24px;
            height: var(--topbar-h);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            text-decoration: none;
            flex-shrink: 0;
        }

        .brand-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--accent), #0ea5e9);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            box-shadow: 0 0 16px var(--accent-glow);
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 17px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.3px;
        }

        /* User card inside sidebar */
        .sidebar-user {
            margin: 20px 16px 8px;
            padding: 14px 16px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-avatar {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--navy-400), var(--navy-300));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
            border: 2px solid rgba(56,189,248,0.3);
        }

        .sidebar-user-info { flex: 1; min-width: 0; }

        .sidebar-user-name {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-primary);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        .sidebar-user-role {
            font-size: 11px;
            color: var(--accent);
            font-weight: 500;
            margin-top: 1px;
        }

        /* Nav */
        .sidebar-nav {
            flex: 1;
            padding: 12px 12px;
            overflow-y: auto;
        }

        .nav-section-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--text-muted);
            padding: 16px 12px 8px;
        }

        .nav-item {
            list-style: none;
            margin-bottom: 3px;
        }

        .nav-link-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: var(--radius-sm);
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.18s ease;
            position: relative;
        }

        .nav-link-item:hover {
            background: rgba(255,255,255,0.06);
            color: var(--text-primary);
        }

        .nav-link-item.active {
            background: linear-gradient(90deg, var(--accent-dim), transparent);
            color: var(--accent);
            font-weight: 600;
        }

        .nav-link-item.active::before {
            content: '';
            position: absolute;
            left: 0; top: 20%; bottom: 20%;
            width: 3px;
            background: var(--accent);
            border-radius: 0 3px 3px 0;
        }

        .nav-link-item .nav-icon {
            width: 32px; height: 32px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 8px;
            background: rgba(255,255,255,0.04);
            font-size: 13px;
            flex-shrink: 0;
            transition: background 0.18s;
        }

        .nav-link-item.active .nav-icon {
            background: var(--accent-dim);
            color: var(--accent);
        }

        .nav-link-item:hover .nav-icon {
            background: rgba(255,255,255,0.08);
        }

        /* Sidebar Footer */
        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.06);
            flex-shrink: 0;
        }

        .logout-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: var(--radius-sm);
            color: #f87171;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            background: none;
            border: none;
            width: 100%;
            transition: all 0.18s;
        }

        .logout-link:hover {
            background: rgba(248, 113, 113, 0.1);
            color: #fca5a5;
        }

        .logout-link .nav-icon {
            width: 32px; height: 32px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 8px;
            background: rgba(248, 113, 113, 0.1);
            font-size: 13px;
        }

        /* ===================== TOPBAR ===================== */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: var(--topbar-h);
            background: rgba(240,244,251,0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            z-index: 800;
            transition: left 0.3s cubic-bezier(.4,0,.2,1);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--navy-800);
            font-size: 20px;
            cursor: pointer;
            padding: 6px;
            border-radius: 8px;
            transition: background 0.15s;
        }

        .mobile-toggle:hover { background: var(--navy-50); }

        .page-breadcrumb {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
        }

        .page-breadcrumb span {
            color: var(--navy-700);
            font-weight: 700;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-badge {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            color: #64748b;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.15s;
            position: relative;
        }

        .topbar-badge:hover { background: var(--navy-50); color: var(--navy-700); }

        /* ===================== MAIN CONTENT ===================== */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            padding-top: var(--topbar-h);
            min-height: 100vh;
            transition: margin-left 0.3s cubic-bezier(.4,0,.2,1);
        }

        .content-area {
            padding: 32px 28px;
            max-width: 1280px;
        }

        /* Alerts */
        .alert-toast {
            padding: 14px 20px;
            border-radius: var(--radius-md);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-toast.success {
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .alert-toast.error {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        /* Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(4,13,26,0.5);
            z-index: 850;
            backdrop-filter: blur(2px);
        }

        /* Footer */
        .main-footer {
            padding: 20px 28px;
            font-size: 12px;
            color: #94a3b8;
            border-top: 1px solid var(--border);
            margin-top: 40px;
        }

        /* ===================== RESPONSIVE ===================== */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .topbar {
                left: 0;
            }

            .main-wrapper {
                margin-left: 0;
            }

            .sidebar-overlay.show {
                display: block;
            }

            .mobile-toggle {
                display: flex;
            }
        }

        @media (max-width: 640px) {
            .content-area {
                padding: 20px 16px;
            }

            .topbar {
                padding: 0 16px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar" id="sidebar">
        <!-- Brand -->
        <a href="{{ route('user-admin.dashboard') }}" class="sidebar-brand">
            <div class="brand-icon">🗂️</div>
            <span class="brand-name">Smart Drawer</span>
        </a>

        <!-- User Card -->
        <div class="sidebar-user">
            <div class="sidebar-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-user-role">User Admin</div>
            </div>
        </div>

        <!-- Nav -->
        <nav class="sidebar-nav">
            <div class="nav-section-label">Menu Utama</div>
            <ul style="list-style:none; padding:0;">
                <li class="nav-item">
                    <a href="{{ route('user-admin.dashboard') }}"
                       class="nav-link-item {{ request()->routeIs('user-admin.dashboard') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-chart-pie"></i></span>
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('user-admin.users.index') }}"
                       class="nav-link-item {{ request()->routeIs('user-admin.users.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-users"></i></span>
                        Kelola User
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Logout -->
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-link">
                    <span class="nav-icon"><i class="fas fa-sign-out-alt"></i></span>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- ===== TOPBAR ===== -->
    <header class="topbar">
        <div class="topbar-left">
            <button class="mobile-toggle" onclick="toggleSidebar()" aria-label="Toggle Sidebar">
                <i class="fas fa-bars"></i>
            </button>
            <div class="page-breadcrumb">
                Smart Drawer &rsaquo; <span>@yield('title', 'Dashboard')</span>
            </div>
        </div>
        <div class="topbar-right">
            <div class="topbar-badge" title="Notifikasi">
                <i class="fas fa-bell"></i>
            </div>
        </div>
    </header>

    <!-- ===== MAIN ===== -->
    <div class="main-wrapper">
        <div class="content-area">

            @if(session('success'))
            <div class="alert-toast success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert-toast error">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
            @endif

            @yield('content')
        </div>

        <footer class="main-footer">
            &copy; 2025 Smart Drawer ATMI &mdash; Politeknik ATMI Surakarta. All rights reserved.
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }

        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('show');
        }

        // Auto-hide alerts
        setTimeout(() => {
            document.querySelectorAll('.alert-toast').forEach(el => {
                el.style.transition = 'opacity 0.5s';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 500);
            });
        }, 5000);
    </script>

    {{-- ===== SESSION TIMEOUT ===== --}}
    <script>
        window.sessionLifetime = {{ config('session.lifetime') }};
    </script>

    <div id="sessionExpiredModal" style="display:none; position:fixed; inset:0; background:rgba(4,13,26,0.8); z-index:9999; align-items:center; justify-content:center;">
        <div style="background:white; border-radius:20px; padding:40px 32px; max-width:380px; width:90%; text-align:center; box-shadow:0 24px 64px rgba(0,0,0,0.4);">
            <div style="font-size:52px; margin-bottom:16px;">🔒</div>
            <h4 style="color:#0d1f3c; margin:0 0 10px; font-size:20px; font-weight:800;">Session Timeout</h4>
            <p style="color:#64748b; margin:0 0 24px; font-size:14px; line-height:1.6;">
                Sesi Anda telah berakhir. Silakan login kembali untuk melanjutkan.
            </p>
            <button
                onclick="redirectToLogin()"
                style="width:100%; padding:14px; background:linear-gradient(135deg,#071224,#163566); color:white; border:none; border-radius:12px; font-size:15px; font-weight:700; cursor:pointer; letter-spacing:0.3px;"
            >
                OK, Kembali ke Halaman Login
            </button>
        </div>
    </div>

    <script src="{{ asset('js/session-timeout.js') }}"></script>
    {{-- ===== END SESSION TIMEOUT ===== --}}

    @stack('scripts')
</body>
</html>