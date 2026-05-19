@extends('layouts.user')

@section('title', 'Dashboard User')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    /* ===== STAT CARDS ===== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .stat-card {
        border-radius: 16px;
        padding: 20px 22px;
        display: flex;
        align-items: center;
        gap: 16px;
        color: #fff;
    }

    .stat-card.blue  { background: linear-gradient(135deg, #1a2e4a 0%, #1e3a6e 100%); }
    .stat-card.teal  { background: linear-gradient(135deg, #0b3a30 0%, #0d5c46 100%); }
    .stat-card.amber { background: linear-gradient(135deg, #3a2200 0%, #5c3a00 100%); }

    .stat-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .stat-icon-box.blue  { background: rgba(99, 161, 241, 0.18); }
    .stat-icon-box.teal  { background: rgba(0, 201, 167, 0.18); }
    .stat-icon-box.amber { background: rgba(251, 191, 36, 0.18); }

    .stat-label {
        font-size: 10px;
        color: rgba(255,255,255,0.5);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }

    .stat-value {
        font-size: 26px;
        font-weight: 700;
        line-height: 1;
        margin-bottom: 2px;
    }

    .stat-desc {
        font-size: 11px;
        color: rgba(255,255,255,0.4);
    }

    /* Koin progress */
    .koin-progress-wrap {
        margin-top: 8px;
    }

    .koin-progress-bar-bg {
        height: 5px;
        background: rgba(0, 201, 167, 0.2);
        border-radius: 5px;
        overflow: hidden;
        margin-bottom: 4px;
    }

    .koin-progress-bar-fill {
        height: 100%;
        background: #00c9a7;
        border-radius: 5px;
    }

    .koin-hint {
        font-size: 10px;
        color: rgba(255,255,255,0.35);
    }

    /* ===== ALERT ===== */
    .alert-koin {
        border-radius: 12px;
        padding: 13px 18px;
        margin-bottom: 16px;
        font-size: 13px;
        font-weight: 500;
    }

    .alert-warning { background: #fff9e6; color: #b45309; border-left: 4px solid #f59e0b; }
    .alert-info    { background: #e3f2fd; color: #1565c0; border-left: 4px solid #3b82f6; }

    /* ===== SECTION CARD ===== */
    .section-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        padding: 18px 20px;
        margin-bottom: 20px;
        box-shadow: 0 1px 6px rgba(0,0,0,0.05);
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .section-icon {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .section-icon.purple { background: #ede9fe; }
    .section-icon.teal   { background: #d0fdf4; }

    .section-title {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
    }

    /* ===== QUICK ACTIONS ===== */
    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
    }

    .action-card {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 18px 16px;
        text-decoration: none;
        color: inherit;
        display: block;
        text-align: center;
        transition: all 0.2s ease;
    }

    .action-card:hover {
        background: #fff;
        border-color: rgba(0, 201, 167, 0.4);
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        color: inherit;
    }

    .action-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        font-size: 20px;
    }

    .action-icon-box.light-blue  { background: #dbeafe; }
    .action-icon-box.light-green { background: #dcfce7; }
    .action-icon-box.light-amber { background: #fef3c7; }

    .action-label {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 3px;
    }

    .action-sub {
        font-size: 11px;
        color: #94a3b8;
    }

    /* ===== PEMINJAMAN AKTIF ===== */
    .active-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .btn-refresh {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 16px;
        background: linear-gradient(135deg, #0d5c46 0%, #00c9a7 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(0, 201, 167, 0.25);
        transition: all 0.3s ease;
    }

    .btn-refresh:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 16px rgba(0, 201, 167, 0.35);
        color: white;
    }

    .btn-refresh:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }

    .refresh-icon {
        display: inline-block;
        transition: transform 0.3s ease;
    }

    .btn-refresh.spinning .refresh-icon {
        animation: spin 0.7s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }

    .last-refresh-info {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 4px;
        text-align: right;
    }

    /* ===== PEMINJAMAN CARDS ===== */
    .peminjaman-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 14px;
    }

    .peminjaman-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        overflow: hidden;
        transition: all 0.25s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .peminjaman-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.09);
        border-color: rgba(0, 201, 167, 0.3);
    }

    .peminjaman-header {
        padding: 14px 16px;
        border-bottom: 1px solid #f0f4f8;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        background: #f8fafc;
    }

    .peminjaman-header h3 {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 3px;
    }

    .kode {
        font-size: 11px;
        color: #94a3b8;
    }

    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .badge-warning { background: #fff9e6; color: #d97706; }
    .badge-info    { background: #dbeafe; color: #1d4ed8; }
    .badge-primary { background: #ede9fe; color: #6d28d9; }

    .peminjaman-body {
        padding: 14px 16px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .info-row:last-child { margin-bottom: 0; }

    .info-row .label { color: #64748b; }
    .info-row .value { color: #1e293b; font-weight: 600; }

    .peminjaman-footer {
        padding: 12px 16px;
        background: #f8fafc;
        border-top: 1px solid #f0f4f8;
        text-align: center;
    }

    .btn-detail {
        display: inline-block;
        padding: 9px 22px;
        background: linear-gradient(135deg, #0d5c46 0%, #00c9a7 100%);
        color: white;
        text-decoration: none;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.25s ease;
        box-shadow: 0 3px 10px rgba(0, 201, 167, 0.25);
    }

    .btn-detail:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 16px rgba(0, 201, 167, 0.35);
        color: white;
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #94a3b8;
        font-size: 14px;
    }

    .empty-state .empty-icon {
        font-size: 40px;
        margin-bottom: 10px;
    }

    /* Toast */
    .toast-refresh {
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: #0d1b2e;
        border: 1px solid rgba(0, 201, 167, 0.3);
        color: #00c9a7;
        padding: 12px 20px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 6px 24px rgba(13, 27, 46, 0.4);
        z-index: 9999;
        opacity: 0;
        transform: translateY(10px);
        transition: all 0.3s ease;
        pointer-events: none;
    }

    .toast-refresh.show {
        opacity: 1;
        transform: translateY(0);
    }

    /* Responsive */
    @media (max-width: 640px) {
        .stats-grid { grid-template-columns: 1fr; }
        .actions-grid { grid-template-columns: 1fr 1fr; }
        .peminjaman-list { grid-template-columns: 1fr; }
        .active-header { flex-direction: column; align-items: flex-start; }
        .last-refresh-info { text-align: left; }
    }

    @media (max-width: 400px) {
        .actions-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

{{-- Stat Cards --}}
<div class="stats-grid">
    <div class="stat-card teal">
        <div class="stat-icon-box teal">🪙</div>
        <div style="flex:1;">
            <div class="stat-label">Koin Tersedia</div>
            <div class="stat-value">{{ auth()->user()->koin }} <span style="font-size:14px;font-weight:400;opacity:0.5;">/ 10</span></div>
            <div class="koin-progress-wrap">
                <div class="koin-progress-bar-bg">
                    <div class="koin-progress-bar-fill" style="width: {{ auth()->user()->getPersentaseKoin() }}%"></div>
                </div>
                <div class="koin-hint">💡 1 Koin = 1 Peminjaman</div>
            </div>
        </div>
    </div>

    <div class="stat-card blue">
        <div class="stat-icon-box blue">📋</div>
        <div>
            <div class="stat-label">Peminjaman Aktif</div>
            <div class="stat-value">{{ $peminjamanAktif->count() }}</div>
            <div class="stat-desc">Sedang dipinjam</div>
        </div>
    </div>
</div>

{{-- Alert Koin --}}
@if(auth()->user()->koin == 0)
<div class="alert-koin alert-warning" role="alert">
    <strong>⚠️ Koin Anda Habis!</strong> Hubungi Admin Lab jika ingin melakukan peminjaman.
</div>
@elseif(auth()->user()->koin <= 2)
<div class="alert-koin alert-info" role="alert">
    <strong>ℹ️ Koin Hampir Habis!</strong> Anda hanya memiliki {{ auth()->user()->koin }} koin tersisa.
</div>
@endif

{{-- Quick Actions --}}
<div class="section-card">
    <div class="section-header">
        <div class="section-icon purple">⚡</div>
        <div class="section-title">Quick Actions</div>
    </div>
    <div class="actions-grid">
        <a href="{{ route('user.katalog') }}" class="action-card">
            <div class="action-icon-box light-blue">📦</div>
            <div class="action-label">Katalog Alat</div>
            <div class="action-sub">Lihat & pinjam alat</div>
        </a>
        <a href="{{ route('user.riwayat') }}" class="action-card">
            <div class="action-icon-box light-green">📜</div>
            <div class="action-label">Riwayat</div>
            <div class="action-sub">Histori peminjaman</div>
        </a>
        <a href="{{ route('user.settings') }}" class="action-card">
            <div class="action-icon-box light-amber">⚙️</div>
            <div class="action-label">Pengaturan</div>
            <div class="action-sub">Kelola akun Anda</div>
        </a>
    </div>
</div>

{{-- Peminjaman Aktif --}}
<div class="section-card">
    <div class="active-header">
        <div class="section-header" style="margin-bottom:0;">
            <div class="section-icon teal">🔄</div>
            <div class="section-title">Peminjaman Aktif</div>
        </div>
        <div>
            <button class="btn-refresh" id="btnRefresh" onclick="refreshData()">
                <span class="refresh-icon">🔄</span>
                <span class="refresh-text">Refresh Data</span>
            </button>
            <div class="last-refresh-info">
                Terakhir diperbarui: <span id="lastRefreshTime">{{ now()->format('H:i:s') }}</span>
            </div>
        </div>
    </div>

    @if($peminjamanAktif->count() > 0)
    <div class="peminjaman-list" id="peminjamanList">
        @foreach($peminjamanAktif as $p)
        <div class="peminjaman-card">
            <div class="peminjaman-header">
                <div>
                    <h3>{{ $p->alat->nama_alat }}</h3>
                    <p class="kode">{{ $p->kode_peminjaman }}</p>
                </div>
                <span class="badge badge-{{ $p->status_badge }}">{{ $p->status_label }}</span>
            </div>
            <div class="peminjaman-body">
                <div class="info-row">
                    <span class="label">Jumlah:</span>
                    <span class="value">{{ $p->jumlah_pinjam }} unit</span>
                </div>
                <div class="info-row">
                    <span class="label">Tanggal Pinjam:</span>
                    <span class="value">{{ $p->tanggal_pinjam->format('d M Y') }}</span>
                </div>
            </div>
            <div class="peminjaman-footer">
                <a href="{{ route('user.peminjaman.detail', $p->id) }}" class="btn-detail">Lihat Detail</a>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-state">
        <div class="empty-icon">📭</div>
        <p>Tidak ada peminjaman aktif saat ini.</p>
    </div>
    @endif
</div>

{{-- Toast --}}
<div class="toast-refresh" id="toastRefresh">✅ Data berhasil diperbarui!</div>

@push('scripts')
<script>
function refreshData() {
    const btn = document.getElementById('btnRefresh');
    btn.classList.add('spinning');
    btn.disabled = true;
    btn.querySelector('.refresh-text').textContent = 'Memuat...';
    setTimeout(() => { window.location.reload(); }, 700);
}

window.addEventListener('load', () => {
    const isRefreshed = sessionStorage.getItem('justRefreshed');
    if (isRefreshed) {
        sessionStorage.removeItem('justRefreshed');
        const toast = document.getElementById('toastRefresh');
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 3000);
    }
});

document.getElementById('btnRefresh').addEventListener('click', () => {
    sessionStorage.setItem('justRefreshed', 'true');
});
</script>
@endpush

@endsection