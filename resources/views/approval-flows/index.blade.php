@extends('layouts.app')

@section('title', 'Konfigurasi Approval Flow')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">Konfigurasi Approval Flow</h2>
                    <p class="text-muted">Kelola alur approval untuk setiap modul</p>
                </div>
                <a href="{{ route('approval-flows.statistics') }}" class="btn btn-info">
                    <i class="bi bi-graph-up"></i> Lihat Statistik
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @foreach($modules as $moduleKey => $moduleLabel)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">{{ $moduleLabel }}</h5>
                </div>
                <div class="card-body">
                    @if(isset($flows[$moduleKey]) && $flows[$moduleKey]->isNotEmpty())
                        <div class="approval-levels mb-3">
                            @foreach($flows[$moduleKey] as $flow)
                            <div class="level-item d-flex align-items-center mb-2 p-2 border rounded {{ $flow->is_active ? 'bg-light' : 'bg-secondary bg-opacity-10' }}">
                                <div class="level-badge bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; min-width: 30px;">
                                    {{ $flow->level_order }}
                                </div>
                                <div class="ms-2 flex-grow-1">
                                    <strong>{{ $flow->role->display_name }}</strong>
                                    @if($flow->sla_hours)
                                        <br><small class="text-muted">SLA: {{ $flow->sla_readable }}</small>
                                    @endif
                                </div>
                                <div>
                                    @if($flow->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </div>
                            </div>
                            @if(!$loop->last)
                                <div class="text-center">
                                    <i class="bi bi-arrow-down text-primary"></i>
                                </div>
                            @endif
                            @endforeach
                        </div>

                        <!-- Statistics -->
                        @if(isset($statistics[$moduleKey]))
                        <div class="statistics border-top pt-3">
                            <h6 class="mb-2">Statistik Approval</h6>
                            <div class="row g-2 text-center">
                                <div class="col-6">
                                    <div class="small text-muted">Total</div>
                                    <div class="fw-bold">{{ $statistics[$moduleKey]['total'] }}</div>
                                </div>
                                <div class="col-6">
                                    <div class="small text-muted">Disetujui</div>
                                    <div class="fw-bold text-success">{{ $statistics[$moduleKey]['approved'] }}</div>
                                </div>
                                <div class="col-6">
                                    <div class="small text-muted">Pending</div>
                                    <div class="fw-bold text-warning">{{ $statistics[$moduleKey]['pending'] }}</div>
                                </div>
                                <div class="col-6">
                                    <div class="small text-muted">Ditolak</div>
                                    <div class="fw-bold text-danger">{{ $statistics[$moduleKey]['rejected'] }}</div>
                                </div>
                            </div>
                            <div class="mt-2 text-center">
                                <small class="text-muted">
                                    Rata-rata: {{ number_format($statistics[$moduleKey]['avg_approval_time_hours'], 1) }} jam
                                </small>
                            </div>
                        </div>
                        @endif
                    @else
                        <p class="text-muted mb-3">Belum ada approval flow dikonfigurasi</p>
                    @endif
                </div>
                <div class="card-footer">
                    <a href="{{ route('approval-flows.edit', $moduleKey) }}" class="btn btn-sm btn-primary w-100">
                        <i class="bi bi-gear"></i> Konfigurasi
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Info Card -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-info">
                <div class="card-body">
                    <h5 class="card-title text-info"><i class="bi bi-info-circle"></i> Informasi Penting</h5>
                    <ul class="mb-0">
                        <li>Perubahan approval flow hanya berlaku untuk transaksi <strong>baru</strong></li>
                        <li>Transaksi yang sudah berjalan tetap mengikuti flow lama</li>
                        <li>Minimal harus ada 1 level approval untuk setiap modul</li>
                        <li>Level approval tidak boleh memiliki urutan yang sama</li>
                        <li>Role yang dipilih harus unik per level dalam satu modul</li>
                        <li>SLA (Service Level Agreement) adalah target waktu approval dalam jam</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .level-badge {
        font-size: 0.9rem;
        font-weight: bold;
    }
    .level-item {
        transition: all 0.2s;
    }
    .level-item:hover {
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
</style>
@endpush
