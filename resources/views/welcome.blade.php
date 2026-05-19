@extends('layouts.guest')

@section('title', 'Beranda - STORVA · Smart Drawer ATMI')

@section('styles')
<style>
    /* ── HERO ── */
    .hero {
        flex: 1;
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
        width: 100%;
        padding: 5rem 3rem 4rem;
        gap: 4rem;
    }

    .hero-left { display: flex; flex-direction: column; }

    .hero-eyebrow {
        display: inline-flex; align-items: center; gap: 10px;
        margin-bottom: 1.75rem;
    }
    .eyebrow-line { width: 32px; height: 2px; background: var(--gold); }
    .eyebrow-text {
        font-size: 0.72rem; font-weight: 700;
        letter-spacing: 0.18em;
        color: var(--gold-light);
        text-transform: uppercase;
    }

    .hero-title {
        font-family: var(--font-head);
        font-size: clamp(2.6rem, 4.5vw, 3.8rem);
        font-weight: 800;
        line-height: 1.08;
        letter-spacing: -0.03em;
        color: var(--white);
        margin-bottom: 0.5rem;
    }
    .hero-title-accent {
        font-family: var(--font-serif);
        font-style: italic;
        font-weight: 500;
        color: var(--sky);
        letter-spacing: -0.01em;
    }

    .hero-inst {
        font-size: 0.8rem; font-weight: 600;
        letter-spacing: 0.08em;
        color: rgba(125,211,252,0.7);
        margin-bottom: 1.75rem;
        text-transform: uppercase;
    }

    .hero-desc {
        font-size: 0.975rem; line-height: 1.8;
        color: var(--muted);
        max-width: 400px;
        margin-bottom: 2.5rem;
    }

    /* ── RIGHT PANEL ── */
    .hero-right {
        display: flex; flex-direction: column;
        gap: 1px;
        border: 1px solid var(--border);
        background: var(--border);
    }

    .info-card {
        background: rgba(11, 23, 48, 0.85);
        padding: 1.5rem 1.75rem;
        display: flex; align-items: flex-start; gap: 1rem;
        transition: background 0.2s;
    }
    .info-card:hover { background: rgba(22, 45, 92, 0.7); }

    .info-card-icon {
        width: 40px; height: 40px; flex-shrink: 0;
        background: rgba(37,99,235,0.15);
        border: 1px solid rgba(37,99,235,0.3);
        display: flex; align-items: center; justify-content: center;
    }
    .info-card-icon svg {
        width: 18px; height: 18px;
        stroke: var(--sky); fill: none;
        stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
    }

    .info-card-label {
        font-size: 0.68rem; font-weight: 700;
        letter-spacing: 0.12em; color: var(--sky);
        text-transform: uppercase; margin-bottom: 0.3rem;
    }
    .info-card-title {
        font-size: 0.95rem; font-weight: 700;
        color: var(--white); margin-bottom: 0.25rem;
    }
    .info-card-desc {
        font-size: 0.8rem; line-height: 1.6; color: var(--muted);
    }

    /* ── RESPONSIVE ── */
    @media (max-width: 860px) {
        .hero { grid-template-columns: 1fr; padding: 3rem 1.5rem; gap: 2.5rem; }
        .hero-title { font-size: 2.4rem; }
    }
</style>
@endsection

@section('content')
<div class="hero">

    {{-- LEFT: text --}}
    <div class="hero-left">
        <div class="hero-eyebrow reveal reveal-1">
            <div class="eyebrow-line"></div>
            <span class="eyebrow-text">Politeknik ATMI Surakarta</span>
        </div>

        <h1 class="hero-title reveal reveal-2">
            Sistem<br>
            <span class="hero-title-accent">Peminjaman</span><br>
            Alat Lab
        </h1>

        <p class="hero-inst reveal reveal-3">Smart Drawer Management</p>

        <p class="hero-desc reveal reveal-4">
            Platform terpadu untuk mengelola peminjaman peralatan laboratorium — dari pengajuan hingga pengembalian, semua tercatat dan terpantau secara real-time.
        </p>
    </div>

    {{-- RIGHT: info panel --}}
    <div class="hero-right reveal-right">

        <div class="info-card">
            <div class="info-card-icon">
                <svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="1"/><path d="M8 21h8M12 17v4"/></svg>
            </div>
            <div class="info-card-body">
                <div class="info-card-label">Kelola Alat</div>
                <div class="info-card-title">Inventaris Terpusat</div>
                <div class="info-card-desc">Seluruh peralatan lab terdaftar dan dapat dipinjam melalui satu sistem yang terintegrasi.</div>
            </div>
        </div>

        <div class="info-card">
            <div class="info-card-icon">
                <svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <div class="info-card-body">
                <div class="info-card-label">Lacak Status</div>
                <div class="info-card-title">Riwayat & Monitoring</div>
                <div class="info-card-desc">Pantau status peminjaman secara langsung — siapa meminjam apa dan kapan harus dikembalikan.</div>
            </div>
        </div>

        <div class="info-card">
            <div class="info-card-icon">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="info-card-body">
                <div class="info-card-label">Efisiensi</div>
                <div class="info-card-title">Proses Cepat & Mudah</div>
                <div class="info-card-desc">Pengajuan peminjaman hanya butuh beberapa langkah — tanpa antrian, tanpa formulir kertas.</div>
            </div>
        </div>

    </div>

</div>
@endsection