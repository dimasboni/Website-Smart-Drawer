@extends('layouts.user-admin')

@section('title', 'Dashboard User Admin')

@section('content')

    <!-- Page Header -->
    <div style="margin-bottom: 28px;">
        <h1 style="font-size: 26px; font-weight: 800; color: #0d1f3c; letter-spacing: -0.5px; margin-bottom: 4px;">
            Dashboard User Admin
        </h1>
        <p style="color: #64748b; font-size: 14px; margin: 0;">
            Kelola akun user sistem Smart Drawer ATMI
        </p>
    </div>

    <!-- Stat Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-6 col-md-6">
            <div class="sd-stat-card" style="--accent-from: #0d1f3c; --accent-to: #163566; --icon-color: #38bdf8;">
                <div class="sd-stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="sd-stat-body">
                    <div class="sd-stat-label">Total User Terdaftar</div>
                    <div class="sd-stat-value">{{ $totalUsers ?? 0 }}</div>
                    <div class="sd-stat-desc">User aktif dalam sistem</div>
                </div>
                <div class="sd-stat-bg-icon"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-xl-6 col-md-6">
            <div class="sd-stat-card" style="--accent-from: #0f3460; --accent-to: #1a4080; --icon-color: #34d399;">
                <div class="sd-stat-icon" style="background: rgba(52,211,153,0.15); color: #34d399;">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="sd-stat-body">
                    <div class="sd-stat-label">User Aktif (Punya Koin)</div>
                    <div class="sd-stat-value">{{ $activeUsers ?? 0 }}</div>
                    <div class="sd-stat-desc">User dengan koin &gt; 0</div>
                </div>
                <div class="sd-stat-bg-icon"><i class="fas fa-coin"></i></div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="sd-card mb-4">
        <div class="sd-card-header">
            <div class="sd-card-title">
                <span class="sd-card-title-icon"><i class="fas fa-bolt"></i></span>
                Quick Actions
            </div>
        </div>
        <div class="sd-card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="{{ route('user-admin.users.index') }}" class="sd-action-btn">
                        <div class="sd-action-icon" style="background: rgba(56,189,248,0.12); color: #38bdf8;">
                            <i class="fas fa-list"></i>
                        </div>
                        <div class="sd-action-label">Lihat Semua User</div>
                        <div class="sd-action-sub">Kelola daftar user</div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('user-admin.users.create') }}" class="sd-action-btn">
                        <div class="sd-action-icon" style="background: rgba(52,211,153,0.12); color: #34d399;">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="sd-action-label">Tambah User Baru</div>
                        <div class="sd-action-sub">Daftarkan akun baru</div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('user-admin.users.index') }}" class="sd-action-btn">
                        <div class="sd-action-icon" style="background: rgba(251,191,36,0.12); color: #fbbf24;">
                            <i class="fas fa-search"></i>
                        </div>
                        <div class="sd-action-label">Cari User</div>
                        <div class="sd-action-sub">Temukan user tertentu</div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Users Table -->
    <div class="sd-card mb-2">
        <div class="sd-card-header">
            <div class="sd-card-title">
                <span class="sd-card-title-icon"><i class="fas fa-clock"></i></span>
                User Terbaru
            </div>
            <a href="{{ route('user-admin.users.index') }}" class="sd-btn-outline">
                Lihat Semua <i class="fas fa-arrow-right" style="font-size:11px;"></i>
            </a>
        </div>
        <div class="sd-card-body" style="padding: 0;">
            @if(isset($recentUsers) && $recentUsers->count() > 0)
            <div class="table-responsive">
                <table class="sd-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Jurusan</th>
                            <th>Email</th>
                            <th>Koin</th>
                            <th>Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentUsers as $user)
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:12px;">
                                    <div class="sd-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                    <strong style="font-size:14px; color:#0d1f3c;">{{ $user->name }}</strong>
                                </div>
                            </td>
                            <td><code class="sd-code">{{ $user->nim }}</code></td>
                            <td><span class="sd-badge navy">{{ $user->jurusan }}</span></td>
                            <td style="color:#64748b; font-size:13px;">{{ $user->email }}</td>
                            <td>
                                <span class="sd-badge gold">
                                    <i class="fas fa-coins" style="font-size:10px;"></i> {{ $user->koin }}
                                </span>
                            </td>
                            <td style="color:#94a3b8; font-size:12px;">
                                @if($user->created_at)
                                    {{ $user->created_at->diffForHumans() }}
                                @else -
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="sd-empty">
                <div class="sd-empty-icon"><i class="fas fa-users"></i></div>
                <h5>Belum Ada User Terdaftar</h5>
                <p>Mulai dengan menambahkan user pertama ke sistem</p>
                <a href="{{ route('user-admin.users.create') }}" class="sd-btn-primary">
                    <i class="fas fa-plus"></i> Tambah User Pertama
                </a>
            </div>
            @endif
        </div>
    </div>

@endsection

@push('styles')
<style>
    /* ===== STAT CARDS ===== */
    .sd-stat-card {
        background: linear-gradient(135deg, var(--accent-from), var(--accent-to));
        border-radius: 18px;
        padding: 28px 28px 24px;
        display: flex;
        align-items: flex-start;
        gap: 20px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(7,18,36,0.18);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        cursor: default;
    }

    .sd-stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 40px rgba(7,18,36,0.25);
    }

    .sd-stat-icon {
        width: 52px; height: 52px;
        background: rgba(56,189,248,0.15);
        color: var(--icon-color, #38bdf8);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
        backdrop-filter: blur(4px);
        border: 1px solid rgba(255,255,255,0.1);
    }

    .sd-stat-body { flex: 1; min-width: 0; }

    .sd-stat-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: rgba(255,255,255,0.55);
        margin-bottom: 6px;
    }

    .sd-stat-value {
        font-size: 44px;
        font-weight: 800;
        color: #ffffff;
        line-height: 1;
        margin-bottom: 6px;
        letter-spacing: -1px;
    }

    .sd-stat-desc {
        font-size: 12px;
        color: rgba(255,255,255,0.45);
    }

    .sd-stat-bg-icon {
        position: absolute;
        right: 20px; bottom: -10px;
        font-size: 90px;
        color: rgba(255,255,255,0.04);
        pointer-events: none;
        line-height: 1;
    }

    /* ===== CARDS ===== */
    .sd-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid rgba(0,0,0,0.06);
        box-shadow: 0 2px 16px rgba(4,13,26,0.06);
        overflow: hidden;
    }

    .sd-card-header {
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(0,0,0,0.06);
        background: #fafbff;
    }

    .sd-card-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 15px;
        font-weight: 700;
        color: #0d1f3c;
    }

    .sd-card-title-icon {
        width: 30px; height: 30px;
        background: linear-gradient(135deg, #071224, #163566);
        color: #38bdf8;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px;
    }

    .sd-card-body {
        padding: 24px;
    }

    /* ===== ACTION BUTTONS ===== */
    .sd-action-btn {
        display: block;
        padding: 24px 20px;
        background: #f8faff;
        border: 1.5px solid rgba(13,31,60,0.07);
        border-radius: 14px;
        text-decoration: none;
        color: #0d1f3c;
        transition: all 0.22s ease;
        text-align: center;
    }

    .sd-action-btn:hover {
        border-color: rgba(56,189,248,0.4);
        background: #f0f9ff;
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(56,189,248,0.15);
        color: #0d1f3c;
    }

    .sd-action-icon {
        width: 52px; height: 52px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        margin: 0 auto 14px;
    }

    .sd-action-label {
        font-size: 14px;
        font-weight: 700;
        color: #0d1f3c;
        margin-bottom: 4px;
    }

    .sd-action-sub {
        font-size: 12px;
        color: #94a3b8;
    }

    /* ===== TABLE ===== */
    .sd-table {
        width: 100%;
        border-collapse: collapse;
    }

    .sd-table thead th {
        padding: 14px 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #94a3b8;
        background: #fafbff;
        border-bottom: 1px solid rgba(0,0,0,0.06);
        white-space: nowrap;
    }

    .sd-table tbody td {
        padding: 16px 20px;
        border-bottom: 1px solid rgba(0,0,0,0.04);
        vertical-align: middle;
    }

    .sd-table tbody tr:last-child td {
        border-bottom: none;
    }

    .sd-table tbody tr {
        transition: background 0.15s;
    }

    .sd-table tbody tr:hover td {
        background: #f8faff;
    }

    /* ===== MISC ===== */
    .sd-avatar {
        width: 36px; height: 36px;
        background: linear-gradient(135deg, #071224, #163566);
        color: #38bdf8;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .sd-code {
        background: #f1f5f9;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        color: #334155;
        font-weight: 600;
    }

    .sd-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .sd-badge.navy {
        background: rgba(13,31,60,0.08);
        color: #0d1f3c;
    }

    .sd-badge.gold {
        background: rgba(251,191,36,0.12);
        color: #b45309;
    }

    .sd-btn-outline {
        font-size: 13px;
        font-weight: 600;
        color: #0d1f3c;
        text-decoration: none;
        padding: 8px 16px;
        border: 1.5px solid rgba(13,31,60,0.15);
        border-radius: 8px;
        transition: all 0.18s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .sd-btn-outline:hover {
        background: #0d1f3c;
        color: #38bdf8;
        border-color: #0d1f3c;
    }

    .sd-btn-primary {
        display: inline-block;
        padding: 12px 28px;
        background: linear-gradient(135deg, #071224, #163566);
        color: #38bdf8;
        text-decoration: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 14px;
        transition: all 0.22s;
        box-shadow: 0 4px 16px rgba(7,18,36,0.2);
    }

    .sd-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(7,18,36,0.3);
        color: #7dd3fc;
    }

    /* ===== EMPTY STATE ===== */
    .sd-empty {
        text-align: center;
        padding: 60px 20px;
    }

    .sd-empty-icon {
        font-size: 60px;
        color: #e2e8f0;
        margin-bottom: 20px;
    }

    .sd-empty h5 {
        font-size: 18px;
        font-weight: 700;
        color: #0d1f3c;
        margin-bottom: 8px;
    }

    .sd-empty p {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 24px;
    }

    /* Responsive tweaks */
    @media (max-width: 640px) {
        .sd-stat-value { font-size: 36px; }
        .sd-stat-card { padding: 22px 20px; }
        .sd-card-header { padding: 16px 18px; }
        .sd-card-body { padding: 18px; }
    }
</style>
@endpush