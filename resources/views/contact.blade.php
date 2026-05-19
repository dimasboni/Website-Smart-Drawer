@extends('layouts.guest')

@section('title', 'Kontak - STORVA · Smart Drawer ATMI')

@section('styles')
<style>
    /* ── MAIN ── */
    .contact-main {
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
    .contact-left {
        display: flex; flex-direction: column; gap: 1.5rem;
    }

    .eyebrow {
        display: inline-flex; align-items: center; gap: 10px;
    }
    .eyebrow-line { width: 32px; height: 2px; background: var(--gold); }
    .eyebrow-text {
        font-size: 0.72rem; font-weight: 700;
        letter-spacing: 0.18em; color: var(--gold-light);
        text-transform: uppercase;
    }

    .contact-title {
        font-family: var(--font-head);
        font-size: clamp(2.2rem, 3.8vw, 3.2rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.03em;
        color: var(--white);
    }
    .contact-title-accent {
        font-family: var(--font-serif);
        font-style: italic;
        font-weight: 500;
        color: var(--sky);
    }

    .contact-desc {
        font-size: 0.95rem; line-height: 1.8;
        color: var(--muted); max-width: 400px;
    }

    /* Contact items */
    .contact-items {
        display: flex; flex-direction: column;
        gap: 1px; background: var(--border);
        border: 1px solid var(--border);
    }

    .contact-item {
        display: flex; align-items: flex-start; gap: 1rem;
        background: rgba(11, 23, 48, 0.85);
        padding: 1.1rem 1.4rem;
        transition: background 0.2s;
    }
    .contact-item:hover { background: rgba(22, 45, 92, 0.7); }

    .contact-icon {
        width: 36px; height: 36px; flex-shrink: 0;
        background: rgba(37,99,235,0.15);
        border: 1px solid rgba(37,99,235,0.3);
        display: flex; align-items: center; justify-content: center;
    }
    .contact-icon svg {
        width: 16px; height: 16px;
        stroke: var(--sky); fill: none;
        stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
    }

    .contact-label {
        font-size: 0.68rem; font-weight: 700;
        letter-spacing: 0.12em; color: var(--sky);
        text-transform: uppercase; margin-bottom: 0.2rem;
    }
    .contact-value {
        font-size: 0.85rem; font-weight: 600;
        color: var(--white); margin-bottom: 0.1rem;
    }
    .contact-sub {
        font-size: 0.78rem; color: var(--muted); line-height: 1.5;
    }
    .contact-sub a {
        color: var(--sky); text-decoration: none;
        transition: color 0.15s;
    }
    .contact-sub a:hover { color: var(--white); }

    /* ── RIGHT ── */
    .contact-right {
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

    /* Hours */
    .hours-block {
        background: rgba(11, 23, 48, 0.85);
        padding: 1.25rem 1.5rem;
        display: flex; flex-direction: column; gap: 0.6rem;
    }

    .hour-row {
        display: flex; justify-content: space-between; align-items: center;
    }
    .hour-day {
        font-size: 0.8rem; color: var(--muted); font-weight: 500;
    }
    .hour-time {
        font-size: 0.8rem; color: var(--white); font-weight: 600;
    }
    .hour-row.active .hour-day { color: var(--sky); }
    .hour-row.active .hour-time { color: var(--gold-light); }

    .hour-divider { height: 1px; background: var(--border); }

    /* ── RESPONSIVE ── */
    @media (max-width: 860px) {
        .contact-main { grid-template-columns: 1fr; padding: 2.5rem 1.5rem; gap: 2rem; }
    }
</style>
@endsection

@section('content')
<div class="contact-main">

    {{-- LEFT --}}
    <div class="contact-left">

        <div class="eyebrow reveal reveal-1">
            <div class="eyebrow-line"></div>
            <span class="eyebrow-text">Hubungi Kami</span>
        </div>

        <h1 class="contact-title reveal reveal-2">
            Kontak &<br>
            <span class="contact-title-accent">Dukungan</span>
        </h1>

        <p class="contact-desc reveal reveal-3">
            Ada pertanyaan, kendala, atau ingin mengetahui lebih lanjut tentang sistem STORVA? Jangan ragu untuk menghubungi kami.
        </p>

        <div class="contact-items reveal reveal-4">

            <div class="contact-item">
                <div class="contact-icon">
                    <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <div>
                    <div class="contact-label">Alamat</div>
                    <div class="contact-value">Politeknik ATMI Surakarta</div>
                    <div class="contact-sub">Jl. Adi Sucipto KM 9.5, Blulukan, Colomadu, Karanganyar, Jawa Tengah 57174</div>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-icon">
                    <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.58 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.7a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                </div>
                <div>
                    <div class="contact-label">Telepon</div>
                    <div class="contact-value">(0271) 634971</div>
                    <div class="contact-sub"><a href="https://wa.me/6281234567890" target="_blank">WhatsApp: +62 812-3456-7890</a></div>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-icon">
                    <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                </div>
                <div>
                    <div class="contact-label">Website</div>
                    <div class="contact-value">atmi.ac.id</div>
                    <div class="contact-sub"><a href="https://www.atmi.ac.id" target="_blank">www.atmi.ac.id</a></div>
                </div>
            </div>

        </div>

    </div>

    {{-- RIGHT --}}
    <div class="contact-right reveal-right">

        <div class="section-label" style="border-top: 1px solid var(--border);">Jam Operasional</div>

        <div class="hours-block">
            <div class="hour-row active">
                <span class="hour-day">Senin – Jumat</span>
                <span class="hour-time">08.00 – 17.00 WIB</span>
            </div>
            <div class="hour-divider"></div>
            <div class="hour-row">
                <span class="hour-day">Sabtu</span>
                <span class="hour-time">08.00 – 13.00 WIB</span>
            </div>
            <div class="hour-divider"></div>
            <div class="hour-row">
                <span class="hour-day">Minggu & Hari Libur</span>
                <span class="hour-time">Tutup</span>
            </div>
        </div>

    </div>

</div>
@endsection