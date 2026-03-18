@extends('layouts.app')

@section('title', 'Dashboard Cabang')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard Cabang</h2>
            <small class="text-muted">{{ auth()->user()->cabang->nama_cabang ?? '-' }} &mdash; {{ now()->translatedFormat('l, d F Y') }}</small>
        </div>
        <a href="{{ route('surat-permintaan.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Buat Surat Permintaan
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
                        <div class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.05em;">Total SP Saya</div>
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
                        <div class="fw-bold fs-3 lh-1">{{ $sp_pending }}</div>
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
                        <div class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.05em;">Selesai</div>
                        <div class="fw-bold fs-3 lh-1">{{ $sp_completed }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Surat Permintaan Saya --}}
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center py-3" style="background:#f0f4ff;border-bottom:1px solid #d5dfff;">
                    <span class="fw-semibold text-primary">
                        <i class="bi bi-file-earmark-text me-1"></i> Surat Permintaan Saya
                    </span>
                    <a href="{{ route('surat-permintaan.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i> Buat Baru
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">No. SP</th>
                                    <th>Tanggal</th>
                                    <th>Keperluan</th>
                                    <th>Status</th>
                                    <th class="pe-3 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($my_sp as $sp)
                                @php
                                    $badge = match($sp->status) {
                                        'draft'                   => 'secondary',
                                        'diajukan'                => 'info',
                                        'revisi'                  => 'warning',
                                        'disetujui_kepala_cabang' => 'primary',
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
                                        'revisi'                  => 'Perlu Revisi',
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
                                    </td>
                                    <td>{{ $sp->tanggal ? \Carbon\Carbon::parse($sp->tanggal)->format('d/m/Y') : '-' }}</td>
                                    <td>{{ Str::limit($sp->keperluan, 50) }}</td>
                                    <td><span class="badge bg-{{ $badge }}">{{ $label }}</span></td>
                                    <td class="pe-3 text-end">
                                        <a href="{{ route('surat-permintaan.show', $sp) }}" class="btn btn-outline-secondary btn-sm" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($sp->status == 'draft')
                                        <a href="{{ route('surat-permintaan.edit', $sp) }}" class="btn btn-outline-warning btn-sm" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                        <p class="text-muted mb-3">Belum ada surat permintaan</p>
                                        <a href="{{ route('surat-permintaan.create') }}" class="btn btn-primary btn-sm">
                                            <i class="bi bi-plus-circle me-1"></i> Buat Surat Permintaan
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Surat Jalan Terbaru --}}
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center py-3" style="background:#eaf7ef;border-bottom:1px solid #c3e6d0;">
                    <span class="fw-semibold text-success">
                        <i class="bi bi-truck me-1"></i> Surat Jalan Terbaru
                    </span>
                    <span class="badge bg-success rounded-pill">{{ $recent_sj->count() }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">No. SJ</th>
                                    <th>No. SP</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th class="pe-3 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_sj as $sj)
                                @php
                                    $sjBadge = match($sj->status) {
                                        'draft'             => 'secondary',
                                        'menunggu_approval' => 'warning',
                                        'disetujui_manager' => 'success',
                                        'dikirim'           => 'info',
                                        'diterima'          => 'primary',
                                        'selesai'           => 'dark',
                                        'ditolak'           => 'danger',
                                        default             => 'secondary',
                                    };
                                    $sjLabel = match($sj->status) {
                                        'draft'             => 'Draft',
                                        'menunggu_approval' => 'Menunggu Manager',
                                        'disetujui_manager' => 'Disetujui',
                                        'dikirim'           => 'Dikirim',
                                        'diterima'          => 'Diterima',
                                        'selesai'           => 'Selesai',
                                        'ditolak'           => 'Ditolak',
                                        default             => ucfirst(str_replace('_',' ',$sj->status)),
                                    };
                                @endphp
                                <tr>
                                    <td class="ps-3">
                                        <a href="{{ route('surat-jalan.show', $sj) }}" class="text-decoration-none fw-semibold">{{ $sj->nomor_sj }}</a>
                                    </td>
                                    <td>{{ $sj->suratPermintaan->nomor_sp ?? '-' }}</td>
                                    <td>{{ $sj->tanggal_kirim ? \Carbon\Carbon::parse($sj->tanggal_kirim)->format('d/m/Y') : ($sj->tanggal ? \Carbon\Carbon::parse($sj->tanggal)->format('d/m/Y') : '-') }}</td>
                                    <td><span class="badge bg-{{ $sjBadge }}">{{ $sjLabel }}</span></td>
                                    <td class="pe-3 text-end">
                                        <a href="{{ route('surat-jalan.show', $sj) }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox me-2"></i>Belum ada surat jalan
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
