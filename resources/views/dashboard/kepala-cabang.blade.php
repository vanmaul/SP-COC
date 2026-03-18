@extends('layouts.app')

@section('title', 'Dashboard Kepala Cabang')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard Kepala Cabang</h2>
            <small class="text-muted">{{ auth()->user()->cabang->nama_cabang ?? '-' }} &mdash; {{ now()->translatedFormat('l, d F Y') }}</small>
        </div>
        <a href="{{ route('surat-permintaan.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-file-earmark-text me-1"></i> Semua Surat Permintaan
        </a>
    </div>

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #0d6efd !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:50px;height:50px;background:rgba(13,110,253,.1);">
                        <i class="bi bi-file-earmark-text text-primary fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.05em;">Total SP Cabang</div>
                        <div class="fw-bold fs-3 lh-1">{{ $total_sp }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #ffc107 !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:50px;height:50px;background:rgba(255,193,7,.1);">
                        <i class="bi bi-hourglass-split text-warning fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.05em;">Menunggu Approval</div>
                        <div class="fw-bold fs-3 lh-1">{{ $sp_waiting_approval }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #6c757d !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:50px;height:50px;background:rgba(108,117,125,.1);">
                        <i class="bi bi-file-earmark text-secondary fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.05em;">Draft</div>
                        <div class="fw-bold fs-3 lh-1">{{ $sp_draft }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #198754 !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:50px;height:50px;background:rgba(25,135,84,.1);">
                        <i class="bi bi-check-circle text-success fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.05em;">Disetujui Bulan Ini</div>
                        <div class="fw-bold fs-3 lh-1">{{ $sp_approved_this_month }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Aksi --}}
    <div class="row g-3 mb-4">
        {{-- Menunggu Approval --}}
        <div class="col-12 col-xl-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center py-3" style="background:#fffbea;border-bottom:1px solid #ffedb0;">
                    <span class="fw-semibold text-warning">
                        <i class="bi bi-hourglass-split me-1"></i> Menunggu Approval Anda
                    </span>
                    <span class="badge bg-warning text-dark rounded-pill">{{ $pending_sp->count() }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">No. SP</th>
                                    <th>Pengaju</th>
                                    <th>Tanggal</th>
                                    <th class="pe-3 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pending_sp as $sp)
                                <tr>
                                    <td class="ps-3">
                                        <a href="{{ route('surat-permintaan.show', $sp) }}" class="text-decoration-none fw-semibold">{{ $sp->nomor_sp }}</a>
                                    </td>
                                    <td>{{ $sp->user?->name ?? '-' }}</td>
                                    <td>{{ $sp->tanggal ? \Carbon\Carbon::parse($sp->tanggal)->format('d/m/Y') : '-' }}</td>
                                    <td class="pe-3 text-end">
                                        <a href="{{ route('surat-permintaan.show', $sp) }}" class="btn btn-warning btn-sm">
                                            <i class="bi bi-eye me-1"></i>Review
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="bi bi-check-circle text-success me-2"></i>Tidak ada yang menunggu approval
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- SP Terbaru --}}
        <div class="col-12 col-xl-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center py-3" style="background:#f0f4ff;border-bottom:1px solid #d5dfff;">
                    <span class="fw-semibold text-primary">
                        <i class="bi bi-file-earmark-text me-1"></i> Surat Permintaan Terbaru
                    </span>
                    <a href="{{ route('surat-permintaan.index') }}" class="btn btn-outline-primary btn-sm py-0 px-2" style="font-size:.75rem;">Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">No. SP</th>
                                    <th>Pengaju</th>
                                    <th>Status</th>
                                    <th class="pe-3 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_sp as $sp)
                                @php
                                    $badge = match($sp->status) {
                                        'draft'                   => 'secondary',
                                        'diajukan'                => 'warning',
                                        'disetujui_kepala_cabang' => 'info',
                                        'disetujui_ra'            => 'primary',
                                        'disetujui_manager'       => 'success',
                                        'diproses_oc'             => 'info',
                                        'selesai'                 => 'dark',
                                        'ditolak'                 => 'danger',
                                        'dibatalkan'              => 'danger',
                                        default                   => 'secondary',
                                    };
                                    $label = match($sp->status) {
                                        'draft'                   => 'Draft',
                                        'diajukan'                => 'Diajukan',
                                        'disetujui_kepala_cabang' => 'Disetujui KC',
                                        'disetujui_ra'            => 'Disetujui RA',
                                        'disetujui_manager'       => 'Disetujui Manager',
                                        'diproses_oc'             => 'Diproses OC',
                                        'selesai'                 => 'Selesai',
                                        'ditolak'                 => 'Ditolak',
                                        'dibatalkan'              => 'Dibatalkan',
                                        default                   => ucfirst(str_replace('_',' ',$sp->status)),
                                    };
                                @endphp
                                <tr>
                                    <td class="ps-3">
                                        <a href="{{ route('surat-permintaan.show', $sp) }}" class="text-decoration-none fw-semibold">{{ $sp->nomor_sp }}</a>
                                        <div class="text-muted" style="font-size:.72rem;">{{ $sp->tanggal ? \Carbon\Carbon::parse($sp->tanggal)->format('d/m/Y') : '-' }}</div>
                                    </td>
                                    <td>{{ $sp->user?->name ?? '-' }}</td>
                                    <td><span class="badge bg-{{ $badge }}">{{ $label }}</span></td>
                                    <td class="pe-3 text-end">
                                        <a href="{{ route('surat-permintaan.show', $sp) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i></a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada surat permintaan</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart --}}
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header py-3" style="background:#f8f9fa;">
                    <span class="fw-semibold"><i class="bi bi-bar-chart me-2 text-secondary"></i>Distribusi Status Surat Permintaan</span>
                </div>
                <div class="card-body">
                    <div style="position: relative; width: 100%; height: 320px; max-height: 320px;">
                        <canvas id="spStatusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    (function () {
    if (typeof Chart === 'undefined') return;
    const canvas = document.getElementById('spStatusChart');
    if (!canvas) return;

    if (canvas._chart) {
        canvas._chart.destroy();
    }

    Chart.defaults.font.family = 'Manrope, Segoe UI, sans-serif';
    Chart.defaults.color = '#64748b';

    const ctx = canvas.getContext('2d');
    const statusData = @json($sp_by_status);

    const statusLabels = {
        'draft': 'Draft',
        'diajukan': 'Diajukan',
        'disetujui_kepala_cabang': 'Disetujui KC',
        'disetujui_ra': 'Disetujui RA',
        'disetujui_manager': 'Disetujui Manager',
        'diproses_oc': 'Diproses OC',
        'selesai': 'Selesai',
        'ditolak': 'Ditolak',
        'dibatalkan': 'Dibatalkan'
    };

    const statusColors = {
        'draft': '#94a3b8',
        'diajukan': '#06b6d4',
        'disetujui_kepala_cabang': '#3b82f6',
        'disetujui_ra': '#6366f1',
        'disetujui_manager': '#10b981',
        'diproses_oc': '#14b8a6',
        'selesai': '#334155',
        'ditolak': '#ef4444',
        'dibatalkan': '#f43f5e'
    };

    canvas._chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: Object.keys(statusData).map(k => statusLabels[k] || k),
            datasets: [{
                label: 'Jumlah SP',
                data: Object.values(statusData),
                backgroundColor: Object.keys(statusData).map(k => statusColors[k] || '#6c757d'),
                borderRadius: 6,
                maxBarThickness: 50,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 11,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 12,
                        color: '#64748b'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(15,23,42,.92)',
                    titleColor: '#f8fafc',
                    bodyColor: '#e2e8f0',
                    borderColor: 'rgba(148,163,184,.35)',
                    borderWidth: 1,
                    padding: 10,
                    cornerRadius: 8
                }
            },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(148,163,184,.15)' }, border: { display: false } },
                x: { grid: { display: false }, border: { display: false } }
            }
        }
    });
    })();
</script>
@endsection
