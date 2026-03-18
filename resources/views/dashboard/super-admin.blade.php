@extends('layouts.app')

@section('title', 'Dashboard Super Admin')

@section('content')
<style>
/* ── Shadcn-style tokens ─────────────────────────────────────── */
:root {
    --sa-bg:         #f8fafc;
    --sa-panel:       #ffffff;
    --sa-border:     #e5e7eb;
    --sa-border-2:   #f3f4f6;
    --sa-text:       #111827;
    --sa-muted:      #6b7280;
    --sa-muted-2:    #9ca3af;
    --sa-primary:    #2563eb;
    --sa-primary-bg: #eff6ff;
    --sa-green:      #16a34a;
    --sa-green-bg:   #f0fdf4;
    --sa-cyan:       #0891b2;
    --sa-cyan-bg:    #ecfeff;
    --sa-amber:      #d97706;
    --sa-amber-bg:   #fffbeb;
    --sa-red:        #dc2626;
    --sa-red-bg:     #fef2f2;
    --sa-purple:     #7c3aed;
    --sa-purple-bg:  #f5f3ff;
    --sa-radius:     0.75rem;
    --sa-radius-sm:  0.5rem;
}

/* ── Base ───────────────────────────────────────────────────── */
.sa-wrap {
    min-height: 100vh;
    padding: 1.5rem;
    background:
        radial-gradient(860px 360px at -8% -18%, rgba(37, 99, 235, 0.12), transparent 60%),
        radial-gradient(760px 360px at 108% -10%, rgba(20, 184, 166, 0.11), transparent 58%),
        var(--sa-bg);
    animation: saFadeIn .35s ease;
}

@keyframes saFadeIn {
    from { opacity: 0; transform: translateY(3px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ── Header ─────────────────────────────────────────────────── */
.sa-page-title {
    font-size: 1.35rem;
    font-weight: 700;
    color: var(--sa-text);
    letter-spacing: -.02em;
    margin: 0;
}
.sa-page-sub { font-size: .8rem; color: var(--sa-muted); margin-top: .15rem; }

/* ── Ghost buttons ──────────────────────────────────────────── */
.sa-action {
    display: inline-flex; align-items: center; gap: .4rem;
    font-size: .8rem; font-weight: 500; padding: .35rem .75rem;
    border-radius: var(--sa-radius-sm); border: 1px solid var(--sa-border);
    background: rgba(255,255,255,.9); color: var(--sa-muted); text-decoration: none;
    transition: all .15s ease; line-height: 1.4;
    box-shadow: 0 1px 0 rgba(15,23,42,.03);
}
.sa-action:hover { background: #fff; color: var(--sa-text); border-color: #cbd5e1; transform: translateY(-1px); }
.sa-action-primary {
    background: linear-gradient(90deg, #2563eb, #1d4ed8);
    color: #fff;
    border-color: #1d4ed8;
    box-shadow: 0 8px 18px rgba(37,99,235,.28);
}
.sa-action-primary:hover { background: #1d4ed8; color: #fff; border-color: #1d4ed8; }

/* ── Stat Cards ─────────────────────────────────────────────── */
.sa-stat {
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(255,255,255,.92));
    border: 1px solid var(--sa-border);
    border-radius: var(--sa-radius);
    padding: 1.25rem 1.4rem;
    height: 100%;
    position: relative;
    overflow: hidden;
    transition: box-shadow .18s, transform .18s;
}
.sa-stat::after {
    content: '';
    position: absolute;
    right: -24px;
    top: -24px;
    width: 88px;
    height: 88px;
    border-radius: 50%;
    background: rgba(148,163,184,.12);
    pointer-events: none;
}
.sa-stat:hover { box-shadow: 0 10px 28px rgba(2,6,23,.10); transform: translateY(-2px); }
.sa-stat-icon {
    width: 40px; height: 40px;
    border-radius: var(--sa-radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; flex-shrink: 0;
    margin-bottom: .85rem;
}
.sa-stat-label { font-size: .7rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--sa-muted); margin-bottom: .25rem; }
.sa-stat-value { font-size: 1.9rem; font-weight: 700; color: var(--sa-text); letter-spacing: -.03em; line-height: 1; }
.sa-stat-sub { font-size: .72rem; margin-top: .35rem; color: var(--sa-muted-2); }
.sa-stat-sub.warn  { color: #f59e0b; font-weight: 600; }
.sa-stat-sub.danger{ color: var(--sa-red); font-weight: 600; }
.sa-stat-accent { position: absolute; top: 0; left: 0; width: 3px; height: 100%; border-radius: 3px 0 0 3px; }

/* ── Cards ──────────────────────────────────────────────────── */
.sa-panel {
    background: rgba(255,255,255,.92);
    backdrop-filter: blur(5px);
    border: 1px solid var(--sa-border);
    border-radius: var(--sa-radius);
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(15,23,42,.05);
}
.sa-panel-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: .85rem 1.25rem;
    border-bottom: 1px solid var(--sa-border);
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.88));
}
.sa-panel-title {
    font-size: .83rem; font-weight: 600; color: var(--sa-text);
    display: flex; align-items: center; gap: .45rem; margin: 0;
}
.sa-panel-title .dot {
    width: 7px; height: 7px; border-radius: 50%; flex-shrink:0;
}
.sa-panel-body { padding: 1.25rem; }

.sa-chart-body {
    background:
        linear-gradient(180deg, rgba(255,255,255,.74), rgba(248,250,252,.88));
}

/* ── Tables ─────────────────────────────────────────────────── */
.sa-grid { width: 100%; border-collapse: collapse; font-size: .8rem; }
.sa-grid th {
    padding: .6rem 1rem; font-size: .68rem; font-weight: 600;
    text-transform: uppercase; letter-spacing: .06em; color: var(--sa-muted);
    border-bottom: 1px solid var(--sa-border); background: var(--sa-bg);
    white-space: nowrap;
}
.sa-grid td {
    padding: .7rem 1rem; color: var(--sa-text); border-bottom: 1px solid var(--sa-border-2);
    vertical-align: middle;
}
.sa-grid tbody tr:last-child td { border-bottom: none; }
.sa-grid tbody tr:hover td { background: var(--sa-bg); }

/* ── Badges ─────────────────────────────────────────────────── */
.sa-pill {
    display: inline-flex; align-items: center;
    font-size: .68rem; font-weight: 500; padding: .2rem .55rem;
    border-radius: 999px; border: 1px solid transparent; white-space: nowrap;
}
.sa-pill-draft     { background:#f3f4f6; color:#6b7280; border-color:#e5e7eb; }
.sa-pill-info      { background:#ecfeff; color:#0891b2; border-color:#a5f3fc; }
.sa-pill-warning   { background:#fffbeb; color:#d97706; border-color:#fde68a; }
.sa-pill-primary   { background:#eff6ff; color:#2563eb; border-color:#bfdbfe; }
.sa-pill-success   { background:#f0fdf4; color:#16a34a; border-color:#bbf7d0; }
.sa-pill-purple    { background:#f5f3ff; color:#7c3aed; border-color:#ddd6fe; }
.sa-pill-dark      { background:#1f2937; color:#f9fafb; border-color:#374151; }
.sa-pill-danger    { background:#fef2f2; color:#dc2626; border-color:#fecaca; }

/* ── Pill count ─────────────────────────────────────────────── */
.sa-pill {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 22px; height: 22px; padding: 0 6px;
    border-radius: 999px; font-size: .68rem; font-weight: 600;
}

/* ── Progress strip ─────────────────────────────────────────── */
.sa-progress { background: var(--sa-border); border-radius: 999px; height: 5px; overflow: hidden; }
.sa-progress-bar { height: 100%; border-radius: 999px; }

/* ── Separator ──────────────────────────────────────────────── */
.sa-sep { border: none; border-top: 1px solid var(--sa-border); margin: 0; }
</style>
<div class="sa-wrap">

    {{-- ── Header ──────────────────────────────────────────────── --}}
    <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="sa-page-title">
                <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:var(--sa-primary);margin-right:8px;"></span>
                Dashboard Super Admin
            </p>
            <p class="sa-page-sub">{{ now()->translatedFormat('l, d F Y') }} &mdash; Selamat datang, <strong>{{ Auth::user()->name }}</strong></p>
            <span class="sa-pill sa-pill-primary mt-1" style="font-size:.65rem;">Live Overview</span>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('surat-permintaan.index') }}" class="sa-action"><i class="bi bi-file-earmark-text"></i>Surat Permintaan</a>
            <a href="{{ route('surat-jalan.index') }}" class="sa-action"><i class="bi bi-truck"></i>Surat Jalan</a>
            <a href="{{ route('surat-pembelian.index') }}" class="sa-action"><i class="bi bi-cart3"></i>Surat Pembelian</a>
            <a href="{{ route('stok.index') }}" class="sa-action sa-action-primary"><i class="bi bi-box-seam"></i>Manajemen Stok</a>
        </div>
    </div>

    {{-- ── Stat Cards ──────────────────────────────────────────── --}}
    <div class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        {{-- SP --}}
        <div>
            <div class="sa-stat">
                <div class="sa-stat-accent" style="background:var(--sa-primary)"></div>
                <div class="sa-stat-icon" style="background:var(--sa-primary-bg); color:var(--sa-primary);">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div class="sa-stat-label">Surat Permintaan</div>
                <div class="sa-stat-value">{{ $total_sp }}</div>
                <div class="sa-stat-sub {{ $total_sp_pending > 0 ? 'warn' : '' }}">
                    {{ $total_sp_pending }} pending
                </div>
            </div>
        </div>
        {{-- Cabang --}}
        <div>
            <div class="sa-stat">
                <div class="sa-stat-accent" style="background:var(--sa-green)"></div>
                <div class="sa-stat-icon" style="background:var(--sa-green-bg); color:var(--sa-green);">
                    <i class="bi bi-building"></i>
                </div>
                <div class="sa-stat-label">Total Cabang</div>
                <div class="sa-stat-value">{{ $total_cabang }}</div>
                <div class="sa-stat-sub">Aktif</div>
            </div>
        </div>
        {{-- Barang --}}
        <div>
            <div class="sa-stat">
                <div class="sa-stat-accent" style="background:var(--sa-cyan)"></div>
                <div class="sa-stat-icon" style="background:var(--sa-cyan-bg); color:var(--sa-cyan);">
                    <i class="bi bi-box"></i>
                </div>
                <div class="sa-stat-label">Total Barang</div>
                <div class="sa-stat-value">{{ $total_barang }}</div>
                <div class="sa-stat-sub {{ $low_stock_count > 0 ? 'danger' : '' }}">
                    {{ $low_stock_count }} low stock
                </div>
            </div>
        </div>
        {{-- Stok --}}
        <div>
            <div class="sa-stat">
                <div class="sa-stat-accent" style="background:var(--sa-amber)"></div>
                <div class="sa-stat-icon" style="background:var(--sa-amber-bg); color:var(--sa-amber);">
                    <i class="bi bi-boxes"></i>
                </div>
                <div class="sa-stat-label">Total Stok</div>
                <div class="sa-stat-value">{{ number_format($total_stok) }}</div>
                <div class="sa-stat-sub">Unit</div>
            </div>
        </div>
    </div>

    {{-- ── Charts ───────────────────────────────────────────────── --}}
    <div class="mb-4 grid grid-cols-1 gap-3 xl:grid-cols-12">
        {{-- Trend --}}
        <div class="xl:col-span-8">
            <div class="sa-panel h-full">
                <div class="sa-panel-header">
                    <p class="sa-panel-title">
                        <span class="dot" style="background:var(--sa-primary)"></span>
                        Trend Surat Permintaan
                        <span style="font-size:.7rem;font-weight:400;color:var(--sa-muted);">6 Bulan Terakhir</span>
                    </p>
                </div>
                <div class="sa-panel-body sa-chart-body">
                    <canvas id="spTrendChart" height="80"></canvas>
                </div>
            </div>
        </div>
        {{-- Doughnut --}}
        <div class="xl:col-span-4">
            <div class="sa-panel h-full">
                <div class="sa-panel-header">
                    <p class="sa-panel-title">
                        <span class="dot" style="background:var(--sa-muted)"></span>
                        SP by Status
                    </p>
                </div>
                <div class="sa-panel-body sa-chart-body flex items-center justify-center">
                    <canvas id="spStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Top Barang + Low Stock ───────────────────────────────── --}}
    <div class="mb-4 grid grid-cols-1 gap-3 xl:grid-cols-12">
        {{-- Top Barang --}}
        <div class="xl:col-span-6">
            <div class="sa-panel h-full">
                <div class="sa-panel-header">
                    <p class="sa-panel-title">
                        <span class="dot" style="background:var(--sa-green)"></span>
                        Top 10 Barang Paling Diminta
                    </p>
                </div>
                <div class="sa-panel-body sa-chart-body">
                    <canvas id="topBarangChart" height="120"></canvas>
                </div>
            </div>
        </div>
        {{-- Low Stock --}}
        <div class="xl:col-span-6">
            <div class="sa-panel h-full">
                <div class="sa-panel-header">
                    <p class="sa-panel-title">
                        <span class="dot" style="background:var(--sa-red)"></span>
                        Low Stock Alert
                    </p>
                    @if($low_stock_count > 0)
                    <span class="sa-pill" style="background:var(--sa-red-bg);color:var(--sa-red);">{{ $low_stock_count }}</span>
                    @else
                    <span class="sa-pill" style="background:var(--sa-green-bg);color:var(--sa-green);">Aman</span>
                    @endif
                </div>
                <div style="overflow:auto;">
                    <table class="sa-grid">
                        <thead>
                            <tr>
                                <th style="width:45%">Barang</th>
                                <th class="text-center">Stok</th>
                                <th class="text-center">Min</th>
                                <th class="pr-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($low_stock_items as $item)
                            <tr>
                                <td class="font-semibold" style="font-size:.8rem;">{{ $item->nama_barang }}</td>
                                <td class="text-center">
                                    <span class="sa-pill {{ $item->stok == 0 ? 'sa-pill-danger' : 'sa-pill-warning' }}">{{ $item->stok }}</span>
                                </td>
                                <td class="text-center" style="color:var(--sa-muted)">{{ $item->minimal_stok }}</td>
                                <td class="pr-3 text-right">
                                    @if($item->stok == 0)
                                        <span class="sa-pill sa-pill-danger">Habis</span>
                                    @else
                                        <span class="sa-pill sa-pill-warning">Rendah</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center" style="color:var(--sa-muted)">
                                    <i class="bi bi-check-circle mr-2" style="color:var(--sa-green)"></i>Semua stok aman
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($low_stock_count > 0)
                <div class="px-4 py-2" style="border-top:1px solid var(--sa-border);text-align:right;">
                    <a href="{{ route('stok.index') }}" class="sa-action" style="font-size:.75rem;">
                        <i class="bi bi-arrow-right"></i>Lihat Semua Stok
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── SP Terbaru + SP per Cabang ──────────────────────────── --}}
    <div class="mb-2 grid grid-cols-1 gap-3 xl:grid-cols-12">
        {{-- SP Terbaru --}}
        <div class="xl:col-span-8">
            <div class="sa-panel">
                <div class="sa-panel-header">
                    <p class="sa-panel-title">
                        <span class="dot" style="background:var(--sa-muted)"></span>
                        Surat Permintaan Terbaru
                    </p>
                    <a href="{{ route('surat-permintaan.index') }}" class="sa-action" style="font-size:.73rem;padding:.25rem .65rem;">
                        Lihat semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="sa-grid">
                        <thead>
                            <tr>
                                <th class="pl-4">No. SP</th>
                                <th>Tanggal</th>
                                <th>Pemohon</th>
                                <th>Cabang</th>
                                <th>Status</th>
                                <th class="pr-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_sp as $sp)
                            @php
                                [$badgeCls, $label] = match($sp->status) {
                                    'draft'                   => ['sa-pill-draft',   'Draft'],
                                    'diajukan'                => ['sa-pill-info',    'Diajukan'],
                                    'revisi'                  => ['sa-pill-warning', 'Revisi'],
                                    'disetujui_kepala_cabang' => ['sa-pill-primary', 'Disetujui KC'],
                                    'disetujui_ra'            => ['sa-pill-purple',  'Disetujui RA'],
                                    'disetujui_manager'       => ['sa-pill-success', 'Disetujui Mgr'],
                                    'diproses_oc'             => ['sa-pill-info',    'Diproses OC'],
                                    'selesai'                 => ['sa-pill-dark',    'Selesai'],
                                    'ditolak'                 => ['sa-pill-danger',  'Ditolak'],
                                    'dibatalkan'              => ['sa-pill-danger',  'Dibatalkan'],
                                    default                   => ['sa-pill-draft',   ucfirst(str_replace('_',' ',$sp->status))],
                                };
                            @endphp
                            <tr>
                                <td class="pl-4">
                                    <a href="{{ route('surat-permintaan.show', $sp) }}"
                                       style="color:var(--sa-primary);font-weight:600;text-decoration:none;font-size:.8rem;">
                                        {{ $sp->nomor_sp }}
                                    </a>
                                </td>
                                <td style="color:var(--sa-muted);">{{ $sp->created_at?->format('d/m/Y') ?? '-' }}</td>
                                <td style="font-weight:500;">{{ $sp->user?->name ?? '-' }}</td>
                                <td style="color:var(--sa-muted);">{{ $sp->cabang->nama_cabang ?? '-' }}</td>
                                <td><span class="sa-pill {{ $badgeCls }}">{{ $label }}</span></td>
                                <td class="pr-4 text-right">
                                    <a href="{{ route('surat-permintaan.show', $sp) }}" class="sa-action" style="padding:.25rem .5rem;font-size:.75rem;">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-5 text-center" style="color:var(--sa-muted);">
                                    <i class="bi bi-inbox mr-2"></i>Belum ada data
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- SP per Cabang --}}
        <div class="xl:col-span-4">
            <div class="sa-panel h-full">
                <div class="sa-panel-header">
                    <p class="sa-panel-title">
                        <span class="dot" style="background:var(--sa-primary)"></span>
                        SP per Cabang
                    </p>
                </div>
                <div style="overflow-x:auto;">
                    <table class="sa-grid">
                        <thead>
                            <tr>
                                <th class="pl-4">Cabang</th>
                                <th class="pr-4 text-right">Jumlah SP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $maxSP = $sp_per_cabang->max('total') ?: 1; @endphp
                            @forelse($sp_per_cabang as $item)
                            <tr>
                                <td class="pl-4">
                                    <div style="font-weight:500;font-size:.8rem;">{{ $item->cabang->nama_cabang ?? '-' }}</div>
                                    <div class="sa-progress mt-1" style="width:90%;">
                                        <div class="sa-progress-bar"
                                             style="width:{{ round(($item->total/$maxSP)*100) }}%;background:var(--sa-primary);"></div>
                                    </div>
                                </td>
                                <td class="pr-4 text-right">
                                    <span class="sa-pill" style="background:var(--sa-primary-bg);color:var(--sa-primary);">{{ $item->total }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="py-5 text-center" style="color:var(--sa-muted);">
                                    <i class="bi bi-inbox mr-2"></i>Belum ada data
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>{{-- /.sa-wrap --}}

<script>
function initSuperAdminCharts() {
    if (typeof Chart === 'undefined') {
        return;
    }

    Chart.defaults.font.family = 'Manrope, Segoe UI, sans-serif';
    Chart.defaults.font.size = 11;
    Chart.defaults.color = '#64748b';

    const saLegendStyle = {
        position: 'bottom',
        labels: {
            boxWidth: 11,
            usePointStyle: true,
            pointStyle: 'circle',
            padding: 13,
            color: '#64748b',
            borderRadius: 4
        }
    };

    const saTooltipStyle = {
        backgroundColor: 'rgba(15,23,42,.92)',
        titleColor: '#f8fafc',
        bodyColor: '#e2e8f0',
        borderColor: 'rgba(148,163,184,.35)',
        borderWidth: 1,
        padding: 10,
        cornerRadius: 8
    };

    const trendCanvas = document.getElementById('spTrendChart');
    if (trendCanvas) {
        if (trendCanvas._chart) trendCanvas._chart.destroy();
        const trendCtx = trendCanvas.getContext('2d');
        trendCanvas._chart = new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: @json($monthly_trend_labels),
                datasets: [
                    {
                        label: 'Surat Permintaan',
                        data: @json($monthly_trend_values),
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59,130,246,.14)',
                        pointBackgroundColor: '#3b82f6',
                        pointRadius: 3.5,
                        pointHoverRadius: 4.5,
                        borderWidth: 2.4,
                        tension: 0.35,
                        fill: true
                    },
                    {
                        label: 'Surat Jalan',
                        data: @json($monthly_sj_trend_values),
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16,185,129,.08)',
                        pointBackgroundColor: '#10b981',
                        pointRadius: 3.2,
                        pointHoverRadius: 4.4,
                        borderWidth: 2.2,
                        tension: 0.35,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: { legend: saLegendStyle, tooltip: saTooltipStyle },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(148,163,184,.15)' }, border: { display: false } },
                    x: { grid: { display: false }, border: { display: false } }
                }
            }
        });
    }

    const statusCanvas = document.getElementById('spStatusChart');
    if (statusCanvas) {
        if (statusCanvas._chart) statusCanvas._chart.destroy();
        const statusCtx = statusCanvas.getContext('2d');
        const statusData = @json($sp_status_focus);
        const statusLabels = {
            ditolak: 'Ditolak',
            diajukan: 'Diajukan',
            selesai: 'Selesai'
        };
        const statusColors = {
            ditolak: '#ef4444',
            diajukan: '#14b8a6',
            selesai: '#6366f1'
        };
        const statusKeys = ['ditolak', 'diajukan', 'selesai'];

        statusCanvas._chart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: statusKeys.map(function (k) { return statusLabels[k]; }),
                datasets: [{
                    data: statusKeys.map(function (k) { return Number(statusData[k] || 0); }),
                    backgroundColor: statusKeys.map(function (k) { return statusColors[k]; }),
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverBorderWidth: 3,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '64%',
                plugins: { legend: saLegendStyle, tooltip: saTooltipStyle }
            }
        });
    }

    const barangCanvas = document.getElementById('topBarangChart');
    if (barangCanvas) {
        if (barangCanvas._chart) barangCanvas._chart.destroy();
        const barangCtx = barangCanvas.getContext('2d');
        const barangData = @json($top_barang);
        barangCanvas._chart = new Chart(barangCtx, {
            type: 'bar',
            data: {
                labels: barangData.map(d => d.nama),
                datasets: [{
                    label: 'Total Permintaan',
                    data: barangData.map(d => d.total),
                    backgroundColor: 'rgba(22,163,74,.75)',
                    borderColor: '#16a34a',
                    borderWidth: 0,
                    borderRadius: 4
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: { legend: saLegendStyle, tooltip: saTooltipStyle },
                scales: {
                    x: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(148,163,184,.15)' }, border: { display: false } },
                    y: { grid: { display: false }, border: { display: false } }
                }
            }
        });
    }
}

initSuperAdminCharts();
document.addEventListener('cocms:page-loaded', initSuperAdminCharts);
</script>
@endsection
