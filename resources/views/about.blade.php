@extends('layouts.guest')

@section('title', 'Tentang - STORVA · Smart Drawer ATMI')

@section('styles')
<style>
    /* ── MAIN CONTENT ── */
    .about-main {
        flex: 1;
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
        width: 100%;
        padding: 4rem 3rem;
        gap: 4rem;
    }

    /* ── LEFT ── */
    .about-left {
        display: flex; flex-direction: column; gap: 1.5rem;
    }

    .eyebrow {
        display: inline-flex; align-items: center; gap: 10px;
    }
    .eyebrow-line { width: 32px; height: 2px; background: var(--gold); }
    .eyebrow-text {
        font-size: 0.72rem; font-weight: 700;
        letter-spacing: 0.18em;
        color: var(--gold-light);
        text-transform: uppercase;
    }

    .about-title {
        font-family: var(--font-head);
        font-size: clamp(2.2rem, 3.8vw, 3.2rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.03em;
        color: var(--white);
    }
    .about-title-accent {
        font-family: var(--font-serif);
        font-style: italic;
        font-weight: 500;
        color: var(--sky);
    }

    .about-desc {
        font-size: 0.95rem; line-height: 1.8;
        color: var(--muted); max-width: 420px;
    }

    .info-blocks {
        display: flex; flex-direction: column;
        gap: 1px; background: var(--border);
        border: 1px solid var(--border);
    }

    .info-block {
        display: flex; align-items: flex-start; gap: 1rem;
        background: rgba(11, 23, 48, 0.85);
        padding: 1.2rem 1.5rem;
        transition: background 0.2s;
    }
    .info-block:hover { background: rgba(22, 45, 92, 0.7); }

    .info-block-icon {
        width: 38px; height: 38px; flex-shrink: 0;
        background: rgba(37,99,235,0.15);
        border: 1px solid rgba(37,99,235,0.3);
        display: flex; align-items: center; justify-content: center;
    }
    .info-block-icon svg {
        width: 17px; height: 17px;
        stroke: var(--sky); fill: none;
        stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
    }
    .info-block-label {
        font-size: 0.68rem; font-weight: 700;
        letter-spacing: 0.12em; color: var(--sky);
        text-transform: uppercase; margin-bottom: 0.25rem;
    }
    .info-block-title {
        font-size: 0.9rem; font-weight: 700;
        color: var(--white); margin-bottom: 0.2rem;
    }
    .info-block-desc {
        font-size: 0.8rem; line-height: 1.6; color: var(--muted);
    }

    /* ── RIGHT ── */
    .about-right {
        display: flex; flex-direction: column;
        gap: 1px; background: var(--border);
        border: 1px solid var(--border);
    }

    .section-label {
        padding: 1rem 1.5rem 0.75rem;
        font-size: 0.68rem; font-weight: 700;
        letter-spacing: 0.16em; color: var(--sky);
        text-transform: uppercase;
        background: rgba(6, 13, 31, 0.95);
        border-bottom: 1px solid var(--border);
    }

    /* Team Cards */
    .team-grid {
        display: grid; grid-template-columns: 1fr 1fr;
        gap: 1px; background: var(--border);
    }

    .team-card {
        background: rgba(11, 23, 48, 0.85);
        padding: 1.25rem 1.4rem;
        display: flex; flex-direction: column; gap: 0.75rem;
        transition: background 0.2s;
    }
    .team-card:hover { background: rgba(22, 45, 92, 0.7); }

    .team-avatar {
        width: 40px; height: 40px;
        background: rgba(37,99,235,0.2);
        border: 1px solid rgba(59,130,246,0.4);
        display: flex; align-items: center; justify-content: center;
        font-size: 0.85rem; font-weight: 800;
        color: var(--sky); letter-spacing: 0.05em;
    }

    .team-name {
        font-size: 0.82rem; font-weight: 700;
        color: var(--white); line-height: 1.3;
        margin-bottom: 0.2rem;
    }
    .team-role {
        font-size: 0.72rem; font-weight: 500;
        color: var(--muted); letter-spacing: 0.04em;
    }

    /* System card */
    .system-card {
        background: rgba(6, 13, 31, 0.9);
        padding: 1.25rem 1.5rem;
        display: flex; flex-direction: column; gap: 0.6rem;
    }

    .system-row {
        display: flex; align-items: center; gap: 0.75rem;
    }
    .system-dot {
        width: 6px; height: 6px;
        background: var(--blue-mid);
        border-radius: 50%; flex-shrink: 0;
    }
    .system-text {
        font-size: 0.8rem; color: var(--muted); line-height: 1.5;
    }

    /* ── RESPONSIVE ── */
    @media (max-width: 860px) {
        .about-main { grid-template-columns: 1fr; padding: 2.5rem 1.5rem; gap: 2rem; }
        .team-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 480px) {
        .team-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="about-main">

    {{-- LEFT --}}
    <div class="about-left">

        <div class="eyebrow reveal reveal-1">
            <div class="eyebrow-line"></div>
            <span class="eyebrow-text">Politeknik ATMI Surakarta</span>
        </div>

        <h1 class="about-title reveal reveal-2">
            Tentang<br>
            <span class="about-title-accent">STORVA</span>
        </h1>

        <p class="about-desc reveal reveal-3">
            Sistem manajemen peminjaman alat laboratorium berbasis web — dirancang untuk mempermudah proses peminjaman, pengembalian, dan pemantauan alat secara real-time di Politeknik ATMI Surakarta.
        </p>

        <div class="info-blocks reveal reveal-4">
            <div class="info-block">
                <div class="info-block-icon">
                    <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                </div>
                <div>
                    <div class="info-block-label">Institusi</div>
                    <div class="info-block-title">Politeknik ATMI Surakarta</div>
                    <div class="info-block-desc">Institusi pendidikan vokasi terkemuka berfokus pada teknologi manufaktur dan rekayasa industri, berdiri sejak 1968.</div>
                </div>
            </div>
            <div class="info-block">
                <div class="info-block-icon">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </div>
                <div>
                    <div class="info-block-label">Visi</div>
                    <div class="info-block-title">Politeknik Unggulan</div>
                    <div class="info-block-desc">Menghasilkan lulusan kompeten, berkarakter, dan siap bersaing di industri global dengan teknologi terkini.</div>
                </div>
            </div>
        </div>

    </div>

    {{-- RIGHT --}}
    <div class="about-right reveal-right">

        <div class="section-label">Tim Pengembang</div>

        <div class="team-grid">
            <div class="team-card">
                <div class="team-avatar">ATD</div>
                <div>
                    <div class="team-name">Angela Tiara Dwi Hapsari</div>
                    <div class="team-role">Electrical Design & Wiring</div>
                </div>
            </div>
            <div class="team-card">
                <div class="team-avatar">BDP</div>
                <div>
                    <div class="team-name">Bonifasius Dimas Pranowo</div>
                    <div class="team-role">Frontend & Backend Developer</div>
                </div>
            </div>
            <div class="team-card">
                <div class="team-avatar">NDD</div>
                <div>
                    <div class="team-name">Nicolaus Dante Dian Adyatma</div>
                    <div class="team-role">Frontend & Backend Developer</div>
                </div>
            </div>
            <div class="team-card">
                <div class="team-avatar">RAS</div>
                <div>
                    <div class="team-name">Ridho Aiyon Subondo</div>
                    <div class="team-role">Mechanical & Design Drawer</div>
                </div>
            </div>
        </div>

        <div class="section-label" style="border-top: 1px solid var(--border);">Fitur Sistem</div>

        <div class="system-card">
            <div class="system-row">
                <div class="system-dot"></div>
                <div class="system-text">Inventaris terpusat seluruh peralatan laboratorium</div>
            </div>
            <div class="system-row">
                <div class="system-dot"></div>
                <div class="system-text">Pemantauan status peminjaman secara real-time</div>
            </div>
            <div class="system-row">
                <div class="system-dot"></div>
                <div class="system-text">Pengajuan peminjaman digital — tanpa formulir kertas</div>
            </div>
            <div class="system-row">
                <div class="system-dot"></div>
                <div class="system-text">Riwayat dan laporan peminjaman terstruktur</div>
            </div>
            <div class="system-row">
                <div class="system-dot"></div>
                <div class="system-text">Manajemen multi-role: Admin, User Admin, Super Admin</div>
            </div>
        </div>

    </div>

</div>
@endsection