@extends('layouts.user')

@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')

@push('styles')
<style>
    /* ===== BACK BUTTON ===== */
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 18px;
        background: #ffffff;
        color: #1e293b;
        text-decoration: none;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.2s ease;
        box-shadow: 0 1px 4px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }

    .btn-back:hover {
        background: #f8fafc;
        border-color: rgba(0, 201, 167, 0.4);
        color: #00c9a7;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    }

    /* ===== LAYOUT GRID ===== */
    .detail-layout {
        display: grid;
        grid-template-columns: 1fr 280px;
        gap: 16px;
        align-items: start;
    }

    /* ===== SECTION CARD (sama dengan dashboard) ===== */
    .section-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        overflow: hidden;
        margin-bottom: 16px;
        box-shadow: 0 1px 6px rgba(0,0,0,0.05);
    }

    .section-card:last-child {
        margin-bottom: 0;
    }

    .card-header {
        padding: 16px 20px;
        border-bottom: 1px solid #f0f4f8;
        background: #f8fafc;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-header-icon {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .card-header-icon.teal   { background: #d0fdf4; }
    .card-header-icon.blue   { background: #dbeafe; }
    .card-header-icon.purple { background: #ede9fe; }
    .card-header-icon.amber  { background: #fef3c7; }
    .card-header-icon.red    { background: #fee2e2; }

    .card-header-title {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
    }

    .card-body {
        padding: 18px 20px;
    }

    /* ===== HERO KODE + STATUS ===== */
    .hero-card {
        background: linear-gradient(135deg, #0d1b2e 0%, #132338 100%);
        border-radius: 16px;
        border: 1px solid rgba(0, 201, 167, 0.15);
        padding: 22px 24px;
        margin-bottom: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        box-shadow: 0 4px 16px rgba(13, 27, 46, 0.2);
    }

    .hero-label {
        font-size: 11px;
        color: rgba(255,255,255,0.4);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 6px;
    }

    .hero-kode {
        font-size: 22px;
        font-weight: 700;
        color: #00c9a7;
        letter-spacing: 0.5px;
        word-break: break-all;
    }

    /* ===== BADGE STATUS ===== */
    .badge-status {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
        letter-spacing: 0.03em;
    }

    .badge-pending       { background: rgba(251,191,36,0.15);  color: #fbbf24; border: 1px solid rgba(251,191,36,0.3); }
    .badge-disetujui    { background: rgba(59,130,246,0.15);   color: #60a5fa; border: 1px solid rgba(59,130,246,0.3); }
    .badge-ditolak      { background: rgba(239,68,68,0.15);    color: #f87171; border: 1px solid rgba(239,68,68,0.3); }
    .badge-dipinjam     { background: rgba(0,201,167,0.15);    color: #00c9a7; border: 1px solid rgba(0,201,167,0.3); }
    .badge-dikembalikan { background: rgba(34,197,94,0.15);    color: #4ade80; border: 1px solid rgba(34,197,94,0.3); }

    /* ===== INFO GRID ===== */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .info-box {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 13px 15px;
        transition: all 0.2s;
    }

    .info-box:hover {
        border-color: rgba(0, 201, 167, 0.35);
        box-shadow: 0 3px 10px rgba(0,0,0,0.06);
    }

    .info-box-label {
        font-size: 11px;
        color: #94a3b8;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 5px;
    }

    .info-box-value {
        font-size: 14px;
        color: #1e293b;
        font-weight: 600;
    }

    .info-box-value.accent { color: #00c9a7; }

    /* ===== CONTENT BOX (keperluan, catatan) ===== */
    .content-box {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-left: 3px solid #00c9a7;
        border-radius: 10px;
        padding: 14px 16px;
        font-size: 13px;
        color: #475569;
        line-height: 1.7;
    }

    .content-box.blue  { border-left-color: #3b82f6; background: #f0f7ff; }
    .content-box.red   { border-left-color: #ef4444; background: #fff5f5; }

    /* ===== SIDEBAR CARDS ===== */
    .sidebar-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        padding: 20px;
        margin-bottom: 16px;
        box-shadow: 0 1px 6px rgba(0,0,0,0.05);
    }

    .sidebar-card:last-child { margin-bottom: 0; }

    /* Help card */
    .help-card {
        background: linear-gradient(135deg, #0d1b2e 0%, #132338 100%);
        border: 1px solid rgba(0, 201, 167, 0.15);
        border-radius: 16px;
        padding: 22px 20px;
        text-align: center;
        box-shadow: 0 4px 16px rgba(13, 27, 46, 0.15);
    }

    .help-icon {
        font-size: 36px;
        margin-bottom: 12px;
    }

    .help-card h4 {
        font-size: 14px;
        font-weight: 700;
        color: #e2e8f0;
        margin-bottom: 8px;
    }

    .help-card p {
        font-size: 12px;
        color: #64748b;
        line-height: 1.5;
        margin-bottom: 16px;
    }

    .btn-help {
        display: inline-block;
        padding: 10px 22px;
        background: linear-gradient(135deg, #0d5c46 0%, #00c9a7 100%);
        color: #fff;
        text-decoration: none;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.25s;
        box-shadow: 0 3px 10px rgba(0, 201, 167, 0.25);
    }

    .btn-help:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 16px rgba(0, 201, 167, 0.35);
        color: #fff;
    }

    /* Timeline summary */
    .timeline {
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .timeline-item {
        display: flex;
        gap: 12px;
        position: relative;
    }

    .timeline-item:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 13px;
        top: 26px;
        width: 2px;
        height: calc(100% - 4px);
        background: #e5e7eb;
    }

    .timeline-dot {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
        position: relative;
        z-index: 1;
        border: 2px solid #e5e7eb;
        background: #fff;
    }

    .timeline-dot.active {
        border-color: #00c9a7;
        background: #d0fdf4;
    }

    .timeline-content {
        padding-bottom: 16px;
        flex: 1;
    }

    .timeline-label {
        font-size: 11px;
        color: #94a3b8;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 2px;
    }

    .timeline-value {
        font-size: 13px;
        color: #1e293b;
        font-weight: 600;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 900px) {
        .detail-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .info-grid { grid-template-columns: 1fr; }
        .hero-kode { font-size: 17px; }
        .hero-card { flex-direction: column; align-items: flex-start; }
    }
</style>
@endpush

@section('content')

<a href="{{ route('user.riwayat') }}" class="btn-back">← Kembali ke Riwayat</a>

<div class="detail-layout">

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="main-col">

        {{-- Hero: Kode + Status --}}
        <div class="hero-card">
            <div>
                <div class="hero-label">Kode Peminjaman</div>
                <div class="hero-kode">{{ $peminjaman->kode_peminjaman }}</div>
            </div>
            <span class="badge-status badge-{{ $peminjaman->status }}">
                {{ $peminjaman->statusLabel }}
            </span>
        </div>

        {{-- Informasi Alat --}}
        <div class="section-card">
            <div class="card-header">
                <div class="card-header-icon teal">📦</div>
                <div class="card-header-title">Informasi Alat</div>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-box">
                        <div class="info-box-label">Nama Alat</div>
                        <div class="info-box-value">{{ $peminjaman->alat->nama_alat }}</div>
                    </div>
                    <div class="info-box">
                        <div class="info-box-label">Kode Alat</div>
                        <div class="info-box-value">{{ $peminjaman->alat->kode_alat }}</div>
                    </div>
                    <div class="info-box">
                        <div class="info-box-label">Kategori</div>
                        <div class="info-box-value">{{ $peminjaman->alat->kategori ?? '-' }}</div>
                    </div>
                    <div class="info-box">
                        <div class="info-box-label">Jumlah Dipinjam</div>
                        <div class="info-box-value accent">{{ $peminjaman->jumlah_pinjam }} unit</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Informasi Waktu --}}
        <div class="section-card">
            <div class="card-header">
                <div class="card-header-icon blue">📅</div>
                <div class="card-header-title">Informasi Waktu</div>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-box">
                        <div class="info-box-label">Tanggal Pinjam</div>
                        <div class="info-box-value">{{ $peminjaman->tanggal_pinjam->format('d F Y') }}</div>
                    </div>
                    @if($peminjaman->tanggal_kembali_aktual)
                    <div class="info-box">
                        <div class="info-box-label">Tanggal Kembali</div>
                        <div class="info-box-value accent">{{ $peminjaman->tanggal_kembali_aktual->format('d F Y') }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Keperluan --}}
        <div class="section-card">
            <div class="card-header">
                <div class="card-header-icon purple">📝</div>
                <div class="card-header-title">Keperluan</div>
            </div>
            <div class="card-body">
                <div class="content-box">{{ $peminjaman->keperluan ?? '-' }}</div>
            </div>
        </div>

        {{-- Kondisi Saat Kembali --}}
        @if($peminjaman->kondisi_saat_kembali)
        <div class="section-card">
            <div class="card-header">
                <div class="card-header-icon teal">🔍</div>
                <div class="card-header-title">Kondisi Saat Kembali</div>
            </div>
            <div class="card-body">
                <div class="content-box blue">{{ $peminjaman->kondisi_saat_kembali }}</div>
            </div>
        </div>
        @endif

        {{-- Catatan Admin --}}
        @if($peminjaman->catatan_admin)
        <div class="section-card">
            <div class="card-header">
                <div class="card-header-icon {{ $peminjaman->status == 'ditolak' ? 'red' : 'blue' }}">💬</div>
                <div class="card-header-title">Catatan Admin</div>
            </div>
            <div class="card-body">
                <div class="content-box {{ $peminjaman->status == 'ditolak' ? 'red' : 'blue' }}">
                    {{ $peminjaman->catatan_admin }}
                </div>
            </div>
        </div>
        @endif

        {{-- Catatan Pengembalian --}}
        @if($peminjaman->catatan_pengembalian)
        <div class="section-card">
            <div class="card-header">
                <div class="card-header-icon amber">📌</div>
                <div class="card-header-title">Catatan Pengembalian</div>
            </div>
            <div class="card-body">
                <div class="content-box">{{ $peminjaman->catatan_pengembalian }}</div>
            </div>
        </div>
        @endif

    </div>

    {{-- ===== SIDEBAR ===== --}}
    <div class="sidebar-col">

        {{-- Help Card --}}
        <div class="help-card">
            <div class="help-icon">ℹ️</div>
            <h4>Butuh Bantuan?</h4>
            <p>Hubungi admin jika ada pertanyaan tentang peminjaman Anda</p>
            <a href="{{ route('user.dashboard') }}" class="btn-help">📧 Hubungi Admin</a>
        </div>

        {{-- Timeline Waktu --}}
        <div class="sidebar-card" style="margin-top:16px;">
            <div style="font-size:13px;font-weight:700;color:#1e293b;margin-bottom:14px;">🕐 Riwayat Waktu</div>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot active">📅</div>
                    <div class="timeline-content">
                        <div class="timeline-label">Tanggal Pinjam</div>
                        <div class="timeline-value">{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</div>
                    </div>
                </div>
                @if($peminjaman->tanggal_kembali_aktual)
                <div class="timeline-item">
                    <div class="timeline-dot active">✅</div>
                    <div class="timeline-content">
                        <div class="timeline-label">Tanggal Kembali</div>
                        <div class="timeline-value">{{ $peminjaman->tanggal_kembali_aktual->format('d M Y') }}</div>
                    </div>
                </div>
                @else
                <div class="timeline-item">
                    <div class="timeline-dot">⏳</div>
                    <div class="timeline-content">
                        <div class="timeline-label">Tanggal Kembali</div>
                        <div class="timeline-value" style="color:#94a3b8;">Belum dikembalikan</div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Info Ringkas --}}
        <div class="sidebar-card">
            <div style="font-size:13px;font-weight:700;color:#1e293b;margin-bottom:14px;">📋 Ringkasan</div>
            <div style="display:flex;flex-direction:column;gap:10px;">
                <div style="display:flex;justify-content:space-between;font-size:13px;">
                    <span style="color:#64748b;">Alat</span>
                    <span style="color:#1e293b;font-weight:600;">{{ $peminjaman->alat->nama_alat }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:13px;">
                    <span style="color:#64748b;">Jumlah</span>
                    <span style="color:#00c9a7;font-weight:700;">{{ $peminjaman->jumlah_pinjam }} unit</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:13px;">
                    <span style="color:#64748b;">Status</span>
                    <span class="badge-status badge-{{ $peminjaman->status }}" style="padding:3px 10px;font-size:11px;">{{ $peminjaman->statusLabel }}</span>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection