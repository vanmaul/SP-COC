@extends('layouts.app')

@section('title', 'Dashboard Manager')

@section('content')
@php
    $now = \Carbon\Carbon::now();
    $hour = $now->hour;
    $greeting = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));
    $totalPendingActions = ($stats['pending_approval'] ?? 0) + ($spb_waiting_approval ?? 0) + ($sj_waiting_approval ?? 0);
@endphp

<style>
:root {
    --mgr-radius: 14px;
    --mgr-radius-sm: 9px;
    --card-shadow: 0 2px 12px rgba(15,23,42,.07);
    --card-shadow-hover: 0 8px 28px rgba(15,23,42,.13);
}
.mgr-hero {
    background: linear-gradient(120deg,#1e3a5f 0%,#1a4d8f 55%,#1565c0 100%);
    border-radius: var(--mgr-radius);
    color:#fff;
    padding: 26px 30px;
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
}
.mgr-hero::before {
    content:''; position:absolute; right:-60px; top:-60px;
    width:220px; height:220px; border-radius:50%;
    background:rgba(255,255,255,.05);
}
.mgr-hero::after {
    content:''; position:absolute; right:60px; bottom:-80px;
    width:180px; height:180px; border-radius:50%;
    background:rgba(255,255,255,.04);
}
.stat-card {
    background:#fff; border-radius: var(--mgr-radius);
    box-shadow: var(--card-shadow); padding: 20px 22px;
    position: relative; overflow: hidden;
    transition: box-shadow .18s, transform .18s; cursor: default;
    height: 100%; min-height: 110px;
    display: flex; flex-direction: column; justify-content: center;
}
.stat-card:hover { box-shadow: var(--card-shadow-hover); transform: translateY(-2px); }
.stat-card .stat-icon {
    width:46px; height:46px; border-radius:12px;
    display:flex; align-items:center; justify-content:center; flex-shrink:0;
}
.stat-card .stat-value { font-size:2rem; font-weight:800; line-height:1; }
.stat-card .stat-label { font-size:.72rem; font-weight:600; letter-spacing:.06em; text-transform:uppercase; color:#94a3b8; }
.stat-card .stat-sub { font-size:.76rem; color:#64748b; margin-top:6px; }
.stat-card .stat-bar {
    position:absolute; left:0; top:0; bottom:0; width:4px;
    border-radius: var(--mgr-radius) 0 0 var(--mgr-radius);
}
.action-card { background:#fff; border-radius:var(--mgr-radius); box-shadow:var(--card-shadow); overflow:hidden; margin-bottom:20px; }
.action-card .ac-header {
    padding:14px 20px; display:flex; align-items:center; justify-content:space-between;
    border-bottom:1px solid #f1f5f9;
}
.action-card .ac-badge {
    display:inline-flex; align-items:center; justify-content:center;
    min-width:22px; height:22px; border-radius:99px;
    font-size:.71rem; font-weight:700; padding:0 7px;
}
.mgr-table { font-size:.82rem; }
.mgr-table thead th {
    font-size:.68rem; font-weight:700; letter-spacing:.07em;
    text-transform:uppercase; color:#94a3b8; background:#f8fafc;
    border-bottom:1px solid #e2e8f0; padding:10px 12px;
}
.mgr-table tbody td { padding:11px 12px; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
.mgr-table tbody tr:last-child td { border-bottom:none; }
.mgr-table tbody tr:hover td { background:#f8fafc; }
.chip {
    display:inline-flex; align-items:center; gap:5px;
    padding:3px 10px; border-radius:99px; font-size:.71rem; font-weight:600;
}
.chip-dot { width:6px; height:6px; border-radius:50%; flex-shrink:0; }
.qa-card {
    background:#fff; border-radius:var(--mgr-radius-sm);
    border:1.5px solid #e9eef6; padding:18px 12px 14px;
    text-align:center; text-decoration:none; display:block;
    transition:all .18s; position:relative;
}
.qa-card:hover { border-color:transparent; box-shadow:var(--card-shadow-hover); transform:translateY(-3px); }
.qa-card .qa-icon {
    width:48px; height:48px; border-radius:12px;
    display:flex; align-items:center; justify-content:center;
    margin:0 auto 10px; font-size:1.3rem;
}
.qa-card .qa-label { font-size:.8rem; font-weight:700; }
.qa-card .qa-badge {
    position:absolute; top:-7px; right:-7px;
    min-width:20px; height:20px; border-radius:99px;
    font-size:.65rem; font-weight:700; padding:0 6px;
    display:flex; align-items:center; justify-content:center;
    background:#ef4444; color:#fff; box-shadow:0 2px 6px rgba(239,68,68,.35);
}
.section-title {
    font-size:.68rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase;
    color:#94a3b8; margin:0 0 14px; display:flex; align-items:center; gap:8px;
}
.section-title::after { content:''; flex:1; height:1px; background:#e2e8f0; }
@keyframes pulse-ring {
    0%   { box-shadow:0 0 0 0 rgba(239,68,68,.4); }
    70%  { box-shadow:0 0 0 8px rgba(239,68,68,0); }
    100% { box-shadow:0 0 0 0 rgba(239,68,68,0); }
}
.pulse { animation:pulse-ring 1.8s ease infinite; }
</style>

<div class="container-fluid px-1">

{{-- HERO --}}
<div class="mgr-hero mb-4">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3" style="position:relative;z-index:1;">
        <div>
            <div style="font-size:.75rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;opacity:.65;margin-bottom:4px;">
                {{ $now->isoFormat('dddd, D MMMM YYYY') }}
            </div>
            <h2 style="font-size:1.6rem;font-weight:800;margin:0 0 6px;">{{ $greeting }}, {{ auth()->user()->name }}!</h2>
            <p style="margin:0;opacity:.75;font-size:.875rem;">
                Terdapat
                <strong style="background:rgba(255,255,255,.18);padding:1px 8px;border-radius:5px;">{{ $totalPendingActions }} item</strong>
                yang memerlukan perhatian Anda hari ini.
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('surat-permintaan.index') }}" style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);color:#fff;border-radius:8px;padding:8px 16px;font-size:.8rem;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:6px;transition:.15s;"
               onmouseover="this.style.background='rgba(255,255,255,.25)'" onmouseout="this.style.background='rgba(255,255,255,.15)'">
                <i class="bi bi-file-earmark-text"></i> SP List
            </a>
            <a href="{{ route('surat-jalan.index') }}" style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);color:#fff;border-radius:8px;padding:8px 16px;font-size:.8rem;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:6px;transition:.15s;"
               onmouseover="this.style.background='rgba(255,255,255,.25)'" onmouseout="this.style.background='rgba(255,255,255,.15)'">
                <i class="bi bi-truck"></i> SJ List
            </a>
        </div>
    </div>
</div>

{{-- KPI CARDS --}}
<div class="row g-3 mb-4" style="align-items:stretch;">
    <div class="col-xl col-lg-4 col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-bar" style="background:#3b82f6;"></div>
            <div class="d-flex align-items-start justify-content-between">
                <div class="ps-1">
                    <div class="stat-label">Total SP</div>
                    <div class="stat-value" style="color:#1e40af;">{{ $stats['total_sp'] ?? 0 }}</div>
                    <div class="stat-sub">Bulan ini: <strong>{{ $stats['total_sp_this_month'] ?? 0 }}</strong></div>
                </div>
                <div class="stat-icon" style="background:#eff6ff;">
                    <i class="bi bi-file-earmark-text" style="color:#3b82f6;font-size:1.25rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl col-lg-4 col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-bar" style="background:#f59e0b;"></div>
            <div class="d-flex align-items-start justify-content-between">
                <div class="ps-1">
                    <div class="stat-label">SP Pending</div>
                    <div class="stat-value" style="color:#b45309;">{{ $stats['pending_approval'] ?? 0 }}</div>
                    <div class="stat-sub">Menunggu approval Anda</div>
                </div>
                <div class="stat-icon {{ ($stats['pending_approval'] ?? 0) > 0 ? 'pulse' : '' }}" style="background:#fffbeb;">
                    <i class="bi bi-clock-history" style="color:#f59e0b;font-size:1.25rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl col-lg-4 col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-bar" style="background:#10b981;"></div>
            <div class="d-flex align-items-start justify-content-between">
                <div class="ps-1">
                    <div class="stat-label">Disetujui Hari Ini</div>
                    <div class="stat-value" style="color:#065f46;">{{ $sp_approved_today ?? 0 }}</div>
                    <div class="stat-sub">SP diproses hari ini</div>
                </div>
                <div class="stat-icon" style="background:#ecfdf5;">
                    <i class="bi bi-check2-all" style="color:#10b981;font-size:1.25rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl col-lg-4 col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-bar" style="background:#8b5cf6;"></div>
            <div class="d-flex align-items-start justify-content-between">
                <div class="ps-1">
                    <div class="stat-label">Surat Jalan</div>
                    <div class="stat-value" style="color:#5b21b6;">{{ $stats['total_sj'] ?? 0 }}</div>
                    <div class="stat-sub">Total seluruh periode</div>
                </div>
                <div class="stat-icon" style="background:#f5f3ff;">
                    <i class="bi bi-truck" style="color:#8b5cf6;font-size:1.25rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl col-lg-4 col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-bar" style="background:#ef4444;"></div>
            <div class="d-flex align-items-start justify-content-between">
                <div class="ps-1">
                    <div class="stat-label">SPB Pending</div>
                    <div class="stat-value" style="color:#991b1b;">{{ $spb_waiting_approval ?? 0 }}</div>
                    <div class="stat-sub">Surat Pembelian masuk</div>
                </div>
                <div class="stat-icon {{ ($spb_waiting_approval ?? 0) > 0 ? 'pulse' : '' }}" style="background:#fef2f2;">
                    <i class="bi bi-bag-check" style="color:#ef4444;font-size:1.25rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl col-lg-4 col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-bar" style="background:#06b6d4;"></div>
            <div class="d-flex align-items-start justify-content-between">
                <div class="ps-1">
                    <div class="stat-label">Total User</div>
                    <div class="stat-value" style="color:#0e7490;">{{ $stats['total_users'] ?? 0 }}</div>
                    <div class="stat-sub">Akun aktif terdaftar</div>
                </div>
                <div class="stat-icon" style="background:#ecfeff;">
                    <i class="bi bi-people" style="color:#06b6d4;font-size:1.25rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ACTION REQUIRED --}}
@if($totalPendingActions > 0)
<div class="section-title">
    <i class="bi bi-exclamation-triangle-fill text-warning"></i> Aksi Diperlukan
</div>
@endif

{{-- SP Menunggu Approval --}}
@if(($stats['pending_approval'] ?? 0) > 0)
<div class="action-card">
    <div class="ac-header">
        <div class="d-flex align-items-center gap-2">
            <div style="width:34px;height:34px;border-radius:9px;background:#fffbeb;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-clock-history" style="color:#f59e0b;font-size:1rem;"></i>
            </div>
            <div>
                <div style="font-weight:700;font-size:.9rem;color:#0f172a;">SP Menunggu Approval Anda</div>
                <div style="font-size:.72rem;color:#64748b;">Sudah disetujui SPV Report Analyst, menunggu keputusan Anda</div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="ac-badge" style="background:#fef3c7;color:#92400e;">{{ $stats['pending_approval'] }} SP</span>
            <a href="{{ route('surat-permintaan.index') }}" style="font-size:.76rem;color:#3b82f6;text-decoration:none;font-weight:600;">Lihat Semua <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table mgr-table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">No. SP</th>
                    <th>Cabang</th>
                    <th>Keperluan</th>
                    <th>Tgl Diajukan</th>
                    <th>Disetujui RA</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pending_sp ?? $recentSP ?? [] as $sp)
                <tr>
                    <td class="ps-4">
                        <a href="{{ route('surat-permintaan.show', $sp) }}" class="text-decoration-none d-block" style="color:#1e40af;font-weight:700;">{{ $sp->nomor_sp }}</a>
                        <div style="font-size:.68rem;color:#94a3b8;margin-top:1px;">{{ $sp->user?->name ?? '-' }}</div>
                    </td>
                    <td>
                        <div style="font-size:.8rem;font-weight:600;color:#334155;">{{ $sp->cabang->nama_cabang ?? '-' }}</div>
                    </td>
                    <td><span style="font-size:.8rem;color:#475569;">{{ \Illuminate\Support\Str::limit($sp->keperluan ?? '-', 45) }}</span></td>
                    <td>
                        <div style="font-size:.78rem;color:#475569;">{{ $sp->tanggal ? \Carbon\Carbon::parse($sp->tanggal)->format('d/m/Y') : '-' }}</div>
                        <div style="font-size:.68rem;color:#94a3b8;">{{ $sp->tanggal ? \Carbon\Carbon::parse($sp->tanggal)->diffForHumans() : '' }}</div>
                    </td>
                    <td>
                        @if($sp->approved_at_ra)
                        <div style="font-size:.78rem;color:#475569;">{{ \Carbon\Carbon::parse($sp->approved_at_ra)->format('d/m/Y H:i') }}</div>
                        <div style="font-size:.68rem;color:#94a3b8;">{{ \Carbon\Carbon::parse($sp->approved_at_ra)->diffForHumans() }}</div>
                        @else<span style="color:#94a3b8;font-size:.75rem;">â€”</span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <a href="{{ route('surat-permintaan.show', $sp) }}"
                           style="display:inline-flex;align-items:center;gap:5px;padding:6px 14px;background:linear-gradient(135deg,#3b82f6,#1d4ed8);color:#fff;border-radius:7px;font-size:.76rem;font-weight:600;text-decoration:none;transition:all .15s;box-shadow:0 2px 8px rgba(59,130,246,.3);"
                           onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 14px rgba(59,130,246,.4)'"
                           onmouseout="this.style.transform='';this.style.boxShadow='0 2px 8px rgba(59,130,246,.3)'">
                            <i class="bi bi-check2-circle"></i> Review & Approve
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">
                    <i class="bi bi-check-circle-fill text-success fs-3 d-block mb-2"></i>Semua SP sudah ditangani
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- SJ Menunggu Approval --}}
@if(($sj_waiting_approval ?? 0) > 0)
<div class="action-card">
    <div class="ac-header">
        <div class="d-flex align-items-center gap-2">
            <div style="width:34px;height:34px;border-radius:9px;background:#f5f3ff;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-truck" style="color:#8b5cf6;font-size:1rem;"></i>
            </div>
            <div>
                <div style="font-weight:700;font-size:.9rem;color:#0f172a;">Surat Jalan Menunggu Approval Anda</div>
                <div style="font-size:.72rem;color:#64748b;">Surat Jalan yang dikirim dan menunggu persetujuan Manager</div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="ac-badge" style="background:#ede9fe;color:#5b21b6;">{{ $sj_waiting_approval }} SJ</span>
            <a href="{{ route('surat-jalan.index') }}" style="font-size:.76rem;color:#3b82f6;text-decoration:none;font-weight:600;">Lihat Semua <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table mgr-table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">No. SJ</th>
                    <th>Cabang Tujuan</th>
                    <th>No. SP Terkait</th>
                    <th>Pengirim</th>
                    <th>Penerima</th>
                    <th>Tanggal</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pending_sj ?? [] as $sj)
                <tr>
                    <td class="ps-4">
                        <a href="{{ route('surat-jalan.show', $sj) }}" class="text-decoration-none d-block" style="color:#5b21b6;font-weight:700;">{{ $sj->nomor_sj }}</a>
                    </td>
                    <td>
                        <div style="font-size:.8rem;font-weight:600;color:#334155;">{{ $sj->cabang->nama_cabang ?? '-' }}</div>
                    </td>
                    <td style="font-size:.78rem;color:#475569;">
                        {{ $sj->suratPermintaan->nomor_sp ?? '-' }}
                    </td>
                    <td style="font-size:.78rem;color:#475569;">
                        {{ \Illuminate\Support\Str::limit($sj->pengirim_nama ?? '-', 25) }}
                    </td>
                    <td style="font-size:.78rem;color:#475569;">
                        {{ \Illuminate\Support\Str::limit($sj->penerima_nama ?? '-', 25) }}
                    </td>
                    <td>
                        <div style="font-size:.78rem;color:#475569;">{{ $sj->tanggal ? \Carbon\Carbon::parse($sj->tanggal)->format('d/m/Y') : '-' }}</div>
                        <div style="font-size:.68rem;color:#94a3b8;">{{ $sj->tanggal ? \Carbon\Carbon::parse($sj->tanggal)->diffForHumans() : '' }}</div>
                    </td>
                    <td class="text-end pe-4">
                        <a href="{{ route('surat-jalan.show', $sj) }}"
                           style="display:inline-flex;align-items:center;gap:5px;padding:6px 14px;background:linear-gradient(135deg,#8b5cf6,#6d28d9);color:#fff;border-radius:7px;font-size:.76rem;font-weight:600;text-decoration:none;transition:all .15s;box-shadow:0 2px 8px rgba(139,92,246,.3);"
                           onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 14px rgba(139,92,246,.4)'"
                           onmouseout="this.style.transform='';this.style.boxShadow='0 2px 8px rgba(139,92,246,.3)'">
                            <i class="bi bi-check2-circle"></i> Review & Approve
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">
                    <i class="bi bi-check-circle-fill text-success fs-3 d-block mb-2"></i>Semua SJ sudah ditangani
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- SPB Menunggu Approval --}}
@if(($spb_waiting_approval ?? 0) > 0)
<div class="action-card">
    <div class="ac-header">
        <div class="d-flex align-items-center gap-2">
            <div style="width:34px;height:34px;border-radius:9px;background:#fef2f2;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-bag-check" style="color:#ef4444;font-size:1rem;"></i>
            </div>
            <div>
                <div style="font-weight:700;font-size:.9rem;color:#0f172a;">Surat Pembelian Menunggu Persetujuan</div>
                <div style="font-size:.72rem;color:#64748b;">SPB yang diajukan dan menunggu approval Manager</div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="ac-badge" style="background:#fee2e2;color:#991b1b;">{{ $spb_waiting_approval }} SPB</span>
            <a href="{{ route('surat-pembelian.index') }}" style="font-size:.76rem;color:#3b82f6;text-decoration:none;font-weight:600;">Lihat Semua <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table mgr-table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">No. SPB</th>
                    <th>Supplier</th>
                    <th>Keperluan</th>
                    <th>Dibuat</th>
                    <th>Oleh</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pending_spb ?? [] as $spb)
                <tr>
                    <td class="ps-4">
                        <a href="{{ route('surat-pembelian.show', $spb) }}" class="text-decoration-none" style="color:#991b1b;font-weight:700;">{{ $spb->nomor_spb }}</a>
                    </td>
                    <td style="font-size:.8rem;">{{ $spb->nama_supplier ?? '-' }}</td>
                    <td style="font-size:.8rem;color:#475569;">{{ \Illuminate\Support\Str::limit($spb->keperluan ?? '-', 45) }}</td>
                    <td>
                        <div style="font-size:.78rem;color:#475569;">{{ $spb->created_at ? $spb->created_at->format('d/m/Y') : '-' }}</div>
                        <div style="font-size:.68rem;color:#94a3b8;">{{ $spb->created_at ? $spb->created_at->diffForHumans() : '' }}</div>
                    </td>
                    <td style="font-size:.8rem;">{{ $spb->createdBy?->name ?? '-' }}</td>
                    <td class="text-end pe-4">
                        <a href="{{ route('surat-pembelian.show', $spb) }}"
                           style="display:inline-flex;align-items:center;gap:5px;padding:6px 14px;background:linear-gradient(135deg,#ef4444,#b91c1c);color:#fff;border-radius:7px;font-size:.76rem;font-weight:600;text-decoration:none;transition:all .15s;box-shadow:0 2px 8px rgba(239,68,68,.3);"
                           onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 14px rgba(239,68,68,.4)'"
                           onmouseout="this.style.transform='';this.style.boxShadow='0 2px 8px rgba(239,68,68,.3)'">
                            <i class="bi bi-check2-circle"></i> Review
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada SPB menunggu</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- ALERT: New SP / SJ today --}}
@if(($new_sp_today ?? 0) > 0 || ($new_sj_today ?? 0) > 0)
<div id="newItemAlert" style="background:linear-gradient(135deg,#1e3a5f,#1565c0);border-radius:12px;padding:14px 20px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;gap:12px;">
    <div style="display:flex;align-items:center;gap:12px;">
        <div style="width:38px;height:38px;border-radius:10px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="bi bi-bell-fill" style="color:#fbbf24;font-size:1rem;"></i>
        </div>
        <div>
            <div style="font-weight:700;color:#fff;font-size:.875rem;">
                Ada aktivitas baru hari ini
            </div>
            <div style="font-size:.76rem;color:rgba(255,255,255,.75);margin-top:2px;">
                @if(($new_sp_today ?? 0) > 0)
                <span style="background:rgba(255,255,255,.15);padding:2px 9px;border-radius:99px;margin-right:6px;">
                    <i class="bi bi-file-earmark-text me-1"></i>{{ $new_sp_today }} SP baru
                </span>
                @endif
                @if(($new_sj_today ?? 0) > 0)
                <span style="background:rgba(255,255,255,.15);padding:2px 9px;border-radius:99px;">
                    <i class="bi bi-truck me-1"></i>{{ $new_sj_today }} SJ baru
                </span>
                @endif
            </div>
        </div>
    </div>
    <button onclick="document.getElementById('newItemAlert').style.display='none'" style="background:rgba(255,255,255,.12);border:none;color:rgba(255,255,255,.7);width:30px;height:30px;border-radius:8px;cursor:pointer;font-size:1rem;flex-shrink:0;display:flex;align-items:center;justify-content:center;">&times;</button>
</div>
@endif

{{-- RECENT DATA --}}
<div class="section-title mt-2">
    <i class="bi bi-clock text-primary"></i> Aktivitas Terkini
</div>
<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="action-card h-100" style="margin-bottom:0;">
            <div class="ac-header">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:30px;height:30px;border-radius:8px;background:#eff6ff;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-file-earmark-text" style="color:#3b82f6;font-size:.9rem;"></i>
                    </div>
                    <span style="font-weight:700;font-size:.875rem;">Surat Permintaan Terbaru</span>
                    @if(($new_sp_today ?? 0) > 0)
                    <span style="background:#dcfce7;color:#166534;font-size:.65rem;font-weight:700;padding:2px 8px;border-radius:99px;">{{ $new_sp_today }} baru hari ini</span>
                    @endif
                </div>
                <a href="{{ route('surat-permintaan.index') }}" style="font-size:.75rem;color:#3b82f6;text-decoration:none;font-weight:600;white-space:nowrap;">Lihat Semua <i class="bi bi-arrow-right"></i></a>
            </div>
            <div>
                <table class="table mgr-table mb-0" style="table-layout:fixed;width:100%;">
                    <colgroup>
                        <col style="width:30%">
                        <col style="width:20%">
                        <col style="width:22%">
                        <col style="width:20%">
                        <col style="width:8%">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="ps-4">No. SP</th>
                            <th>Cabang</th>
                            <th>Keperluan</th>
                            <th>Status</th>
                            <th class="text-center pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSP ?? [] as $sp)
                        @php
                            $actedOn = in_array($sp->status, ['disetujui_manager', 'selesai', 'ditolak', 'revisi']);
                            $isNew = $sp->created_at && $sp->created_at->isToday() && !$actedOn;
                            [$chipBg,$chipColor,$chipDot,$chipLabel] = match($sp->status) {
                                'draft'                   => ['#f1f5f9','#64748b','#94a3b8','Draft'],
                                'diajukan'                => ['#fef3c7','#92400e','#f59e0b','Diajukan'],
                                'disetujui_kepala_cabang' => ['#dbeafe','#1e40af','#3b82f6','Disetujui KC'],
                                'disetujui_ra'            => ['#fef9c3','#713f12','#eab308','Disetujui RA'],
                                'disetujui_manager'       => ['#dcfce7','#14532d','#22c55e','Disetujui Mgr'],
                                'diproses_oc'             => ['#e0f2fe','#0c4a6e','#06b6d4','Diproses OC'],
                                'selesai'                 => ['#f0fdf4','#166534','#4ade80','Selesai'],
                                'ditolak'                 => ['#fee2e2','#991b1b','#ef4444','Ditolak'],
                                'revisi'                  => ['#fef3c7','#78350f','#f97316','Revisi'],
                                default                    => ['#f1f5f9','#64748b','#94a3b8', ucfirst(str_replace('_',' ',$sp->status))],
                            };
                        @endphp
                        <tr style="{{ $isNew ? 'background:linear-gradient(90deg,rgba(240,253,244,.8),transparent);' : '' }}">
                            <td class="ps-4">
                                <div style="display:flex;align-items:center;gap:6px;">
                                    @if($isNew)<span style="width:6px;height:6px;border-radius:50%;background:#22c55e;flex-shrink:0;display:inline-block;"></span>@endif
                                    <div style="overflow:hidden;">
                                        <div style="color:#1e40af;font-weight:600;font-size:.8rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $sp->nomor_sp }}</div>
                                        <div style="font-size:.67rem;color:#94a3b8;">{{ $sp->tanggal ? \Carbon\Carbon::parse($sp->tanggal)->format('d/m/Y') : '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:.78rem;color:#334155;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $sp->cabang->nama_cabang ?? '-' }}</td>
                            <td style="font-size:.78rem;color:#64748b;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $sp->keperluan ?? '-' }}</td>
                            <td>
                                <span class="chip" style="background:{{ $chipBg }};color:{{ $chipColor }};font-size:.68rem;padding:2px 6px;white-space:nowrap;">
                                    <span class="chip-dot" style="background:{{ $chipDot }};"></span>{{ $chipLabel }}
                                </span>
                            </td>
                            <td class="text-center pe-3">
                                <a href="{{ route('surat-permintaan.show', $sp) }}" title="Lihat detail"
                                   style="width:28px;height:28px;border-radius:7px;border:1.5px solid #e2e8f0;color:#64748b;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;font-size:.82rem;"
                                   onmouseover="this.style.background='#eff6ff';this.style.borderColor='#93c5fd';this.style.color='#3b82f6'"
                                   onmouseout="this.style.background='';this.style.borderColor='#e2e8f0';this.style.color='#64748b'">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4" style="font-size:.82rem;">Tidak ada pengajuan baru hari ini</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>{{-- /action-card --}}
    </div>{{-- /col-lg-7 --}}
    <div class="col-lg-5">
        <div class="action-card h-100" style="margin-bottom:0;">
            <div class="ac-header">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:30px;height:30px;border-radius:8px;background:#f5f3ff;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-truck" style="color:#8b5cf6;font-size:.9rem;"></i>
                    </div>
                    <span style="font-weight:700;font-size:.875rem;">Surat Jalan Terbaru</span>
                    @if(($new_sj_today ?? 0) > 0)
                    <span style="background:#dcfce7;color:#166534;font-size:.65rem;font-weight:700;padding:2px 8px;border-radius:99px;">{{ $new_sj_today }} baru hari ini</span>
                    @endif
                </div>
                <a href="{{ route('surat-jalan.index') }}" style="font-size:.75rem;color:#3b82f6;text-decoration:none;font-weight:600;white-space:nowrap;">Lihat Semua <i class="bi bi-arrow-right"></i></a>
            </div>
            <div>
                <table class="table mgr-table mb-0" style="table-layout:fixed;width:100%;">
                    <colgroup>
                        <col style="width:36%">
                        <col style="width:30%">
                        <col style="width:24%">
                        <col style="width:10%">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="ps-4">No. SJ</th>
                            <th>Cabang</th>
                            <th>Status</th>
                            <th class="text-center pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recent_sj ?? [] as $sj)
                        @php
                            $actedOnSj = in_array($sj->status, ['disetujui_manager', 'selesai', 'diterima']);
                            $isNewSj = $sj->created_at && $sj->created_at->isToday() && !$actedOnSj;
                            [$sjBg,$sjColor,$sjDot,$sjLabel] = match($sj->status) {
                                'draft'             => ['#f1f5f9','#64748b','#94a3b8','Draft'],
                                'menunggu_approval' => ['#fef3c7','#92400e','#f59e0b','Menunggu'],
                                'disetujui_manager' => ['#dcfce7','#14532d','#22c55e','Disetujui'],
                                'dikirim'           => ['#dbeafe','#1e40af','#3b82f6','Dikirim'],
                                'diterima'          => ['#fef9c3','#713f12','#eab308','Diterima'],
                                'selesai'           => ['#f0fdf4','#166534','#4ade80','Selesai'],
                                default              => ['#f1f5f9','#64748b','#94a3b8', ucfirst($sj->status)],
                            };
                        @endphp
                        <tr style="{{ $isNewSj ? 'background:linear-gradient(90deg,rgba(240,253,244,.8),transparent);' : '' }}">
                            <td class="ps-4">
                                <div style="display:flex;align-items:center;gap:6px;">
                                    @if($isNewSj)<span style="width:6px;height:6px;border-radius:50%;background:#22c55e;flex-shrink:0;display:inline-block;"></span>@endif
                                    <div style="overflow:hidden;">
                                        <div style="color:#5b21b6;font-weight:600;font-size:.8rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $sj->nomor_sj }}</div>
                                        <div style="font-size:.67rem;color:#94a3b8;">{{ $sj->tanggal ? \Carbon\Carbon::parse($sj->tanggal)->format('d/m/Y') : '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:.78rem;color:#334155;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $sj->cabang->nama_cabang ?? '-' }}</td>
                            <td>
                                <span class="chip" style="background:{{ $sjBg }};color:{{ $sjColor }};font-size:.68rem;padding:2px 6px;white-space:nowrap;">
                                    <span class="chip-dot" style="background:{{ $sjDot }};"></span>{{ $sjLabel }}
                                </span>
                            </td>
                            <td class="text-center pe-3">
                                <a href="{{ route('surat-jalan.show', $sj) }}" title="Lihat detail"
                                   style="width:28px;height:28px;border-radius:7px;border:1.5px solid #e2e8f0;color:#64748b;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;font-size:.82rem;"
                                   onmouseover="this.style.background='#f5f3ff';this.style.borderColor='#c4b5fd';this.style.color='#8b5cf6'"
                                   onmouseout="this.style.background='';this.style.borderColor='#e2e8f0';this.style.color='#64748b'">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4" style="font-size:.82rem;">Tidak ada surat jalan baru hari ini</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>{{-- /action-card --}}
    </div>{{-- /col-lg-5 --}}
</div>{{-- /row --}}

{{-- QUICK ACCESS --}}
<div class="section-title mt-2">
    <i class="bi bi-lightning-charge-fill text-warning"></i> Akses Cepat
</div>
<div class="row g-3 mb-2">
    <div class="col-xl col-md-4 col-6">
        <a href="{{ route('surat-permintaan.index') }}" class="qa-card">
            <div class="qa-icon" style="background:#eff6ff;"><i class="bi bi-file-earmark-text" style="color:#3b82f6;"></i></div>
            <div class="qa-label" style="color:#1e40af;">Surat Permintaan</div>
            @if(($stats['pending_approval'] ?? 0) > 0)<span class="qa-badge">{{ $stats['pending_approval'] }}</span>@endif
        </a>
    </div>
    <div class="col-xl col-md-4 col-6">
        <a href="{{ route('surat-jalan.index') }}" class="qa-card">
            <div class="qa-icon" style="background:#f5f3ff;"><i class="bi bi-truck" style="color:#8b5cf6;"></i></div>
            <div class="qa-label" style="color:#5b21b6;">Surat Jalan</div>
        </a>
    </div>
    <div class="col-xl col-md-4 col-6">
        <a href="{{ route('surat-pembelian.index') }}" class="qa-card">
            <div class="qa-icon" style="background:#fef2f2;"><i class="bi bi-bag-check" style="color:#ef4444;"></i></div>
            <div class="qa-label" style="color:#991b1b;">Surat Pembelian</div>
            @if(($spb_waiting_approval ?? 0) > 0)<span class="qa-badge">{{ $spb_waiting_approval }}</span>@endif
        </a>
    </div>
    <div class="col-xl col-md-4 col-6">
        <a href="{{ route('approval-flows.index') }}" class="qa-card">
            <div class="qa-icon" style="background:#ecfdf5;"><i class="bi bi-diagram-3" style="color:#10b981;"></i></div>
            <div class="qa-label" style="color:#065f46;">Approval Flows</div>
        </a>
    </div>
    <div class="col-xl col-md-4 col-6">
        <a href="{{ route('users.index') }}" class="qa-card">
            <div class="qa-icon" style="background:#ecfeff;"><i class="bi bi-people" style="color:#06b6d4;"></i></div>
            <div class="qa-label" style="color:#0e7490;">Manajemen User</div>
        </a>
    </div>
</div>

</div>
@endsection
