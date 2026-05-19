@extends('layouts.super-admin')

@section('title', 'Dashboard')

@section('content')

{{-- Page Header --}}
<div style="margin-bottom:32px;">
    <p style="font-size:11.5px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--ink4);margin:0 0 6px;">Selamat datang kembali 👋</p>
    <h1 style="font-family:'Nunito',sans-serif;font-size:28px;font-weight:800;color:var(--ink);margin:0;line-height:1.1;">
        Overview Sistem
    </h1>
</div>

{{-- Stats Cards --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:16px;margin-bottom:28px;">

    @php
    $stats = [
        ['label' => 'User Biasa',       'val' => $totalUsers,      'icon' => 'fa-users',          'clr' => '#2dab6c', 'bg' => '#edfaf2', 'border' => '#c8f0d9'],
        ['label' => 'Admin Lab',        'val' => $totalAdminLab,   'icon' => 'fa-user-shield',    'clr' => '#0891b2', 'bg' => '#ecfeff', 'border' => '#a5f3fc'],
        ['label' => 'User Admin',       'val' => $totalUserAdmin,  'icon' => 'fa-user-cog',       'clr' => '#7c3aed', 'bg' => '#faf5ff', 'border' => '#e9d5ff'],
        ['label' => 'Total Peminjaman', 'val' => $totalPeminjaman, 'icon' => 'fa-clipboard-list', 'clr' => '#d97706', 'bg' => '#fffbeb', 'border' => '#fde68a'],
        ['label' => 'Total Alat',       'val' => $totalAlat,       'icon' => 'fa-box',            'clr' => '#e11d48', 'bg' => '#fff1f2', 'border' => '#fecdd3'],
    ];
    @endphp

    @foreach($stats as $s)
    <div class="sd-stat-card" style="background:#fff;border:1px solid var(--line);border-radius:var(--r-lg);padding:22px 20px;box-shadow:var(--sh-sm);transition:all .22s ease;position:relative;overflow:hidden;">
        <!-- top accent line -->
        <div style="position:absolute;top:0;left:0;right:0;height:3px;background:{{ $s['clr'] }};border-radius:var(--r-lg) var(--r-lg) 0 0;"></div>

        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
            <div>
                <p style="font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--ink4);margin:0 0 10px;">{{ $s['label'] }}</p>
                <p style="font-size:32px;font-weight:800;color:var(--ink);margin:0;font-family:'Nunito',sans-serif;line-height:1;">{{ $s['val'] }}</p>
            </div>
            <div style="width:44px;height:44px;border-radius:var(--r-sm);background:{{ $s['bg'] }};border:1px solid {{ $s['border'] }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas {{ $s['icon'] }}" style="font-size:17px;color:{{ $s['clr'] }};"></i>
            </div>
        </div>
    </div>
    @endforeach

</div>

{{-- Statistik Alat Per Kategori --}}
<div style="background:#fff;border:1px solid var(--line);border-radius:var(--r-lg);box-shadow:var(--sh-sm);overflow:hidden;">
    <div style="padding:18px 24px;border-bottom:1px solid var(--line);display:flex;align-items:center;gap:9px;">
        <div style="width:30px;height:30px;border-radius:8px;background:var(--n50);border:1px solid var(--n100);display:flex;align-items:center;justify-content:center;">
            <i class="fas fa-cubes" style="font-size:12px;color:var(--n500);"></i>
        </div>
        <h6 style="margin:0;font-weight:700;font-size:14px;color:var(--ink);">Statistik Alat Per Kategori</h6>
        <span style="margin-left:auto;font-size:11.5px;font-weight:600;color:var(--ink4);">{{ $alatPerKategori->count() }} kategori</span>
    </div>

    @if($alatPerKategori->count() > 0)
    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:var(--canvas);">
                    <th style="padding:11px 24px;text-align:left;font-size:11px;font-weight:700;color:var(--ink4);text-transform:uppercase;letter-spacing:.07em;">Kategori</th>
                    <th style="padding:11px 16px;text-align:center;font-size:11px;font-weight:700;color:var(--ink4);text-transform:uppercase;letter-spacing:.07em;">Total</th>
                    <th style="padding:11px 16px;text-align:center;font-size:11px;font-weight:700;color:var(--ink4);text-transform:uppercase;letter-spacing:.07em;">Tersedia</th>
                    <th style="padding:11px 16px;text-align:center;font-size:11px;font-weight:700;color:var(--ink4);text-transform:uppercase;letter-spacing:.07em;">Dipinjam</th>
                    <th style="padding:11px 24px;text-align:left;font-size:11px;font-weight:700;color:var(--ink4);text-transform:uppercase;letter-spacing:.07em;">Ketersediaan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($alatPerKategori as $kat)
                @php
                    $pct     = $kat->total > 0 ? round(($kat->tersedia / $kat->total) * 100) : 0;
                    $dipinjam = $kat->total - $kat->tersedia;
                    $barClr  = $pct >= 60 ? '#2dab6c' : ($pct >= 30 ? '#d97706' : '#e11d48');
                @endphp
                <tr class="sd-table-row" style="border-top:1px solid var(--line);transition:background .15s;">
                    <td style="padding:14px 24px;">
                        <span style="font-weight:600;font-size:13.5px;color:var(--ink);">{{ $kat->kategori }}</span>
                    </td>
                    <td style="padding:14px 16px;text-align:center;">
                        <span style="font-size:15px;font-weight:700;color:var(--ink);font-family:'Nunito',sans-serif;">{{ $kat->total }}</span>
                    </td>
                    <td style="padding:14px 16px;text-align:center;">
                        <span style="display:inline-block;padding:3px 11px;border-radius:99px;font-size:12px;font-weight:600;background:#edfaf2;color:#12703f;border:1px solid #c8f0d9;">{{ $kat->tersedia }}</span>
                    </td>
                    <td style="padding:14px 16px;text-align:center;">
                        <span style="display:inline-block;padding:3px 11px;border-radius:99px;font-size:12px;font-weight:600;background:#fffbeb;color:#92400e;border:1px solid #fde68a;">{{ $dipinjam }}</span>
                    </td>
                    <td style="padding:14px 24px;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="flex:1;height:5px;background:#e2ede8;border-radius:99px;overflow:hidden;max-width:100px;">
                                <div style="height:100%;width:{{ $pct }}%;background:{{ $barClr }};border-radius:99px;transition:width .5s ease;"></div>
                            </div>
                            <span style="font-size:12px;font-weight:700;color:var(--ink3);min-width:30px;font-variant-numeric:tabular-nums;">{{ $pct }}%</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div style="padding:56px 24px;text-align:center;">
        <div style="width:56px;height:56px;border-radius:50%;background:var(--n50);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
            <i class="fas fa-box-open" style="font-size:22px;color:var(--n200);"></i>
        </div>
        <p style="color:var(--ink4);margin:0;font-size:14px;">Belum ada data alat</p>
    </div>
    @endif
</div>

@endsection

@push('styles')
<style>
    .sd-stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--sh-md) !important;
        border-color: var(--line2) !important;
    }

    .sd-table-row:hover { background: var(--canvas); }

    @media (max-width: 960px) {
        [style*="grid-template-columns:260px"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endpush