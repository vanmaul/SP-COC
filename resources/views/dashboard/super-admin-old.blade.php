@extends('layouts.app')

@section('title', 'Dashboard Super Admin')
@section('page-title', 'Dashboard Super Admin')

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-start border-primary border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Surat Permintaan</h6>
                            <h2 class="mb-0">{{ $total_sp }}</h2>
                            <small class="text-danger">{{ $total_sp_pending }} menunggu approval</small>
                        </div>
                        <div class="text-primary">
                            <i class="bi bi-file-earmark-text" style="font-size: 3rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-start border-success border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Cabang</h6>
                            <h2 class="mb-0">{{ $total_cabang }}</h2>
                            <small class="text-muted">Aktif</small>
                        </div>
                        <div class="text-success">
                            <i class="bi bi-building" style="font-size: 3rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-start border-info border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Barang</h6>
                            <h2 class="mb-0">{{ $total_barang }}</h2>
                            <small class="text-muted">{{ number_format($total_stok) }} unit total stok</small>
                        </div>
                        <div class="text-info">
                            <i class="bi bi-box-seam" style="font-size: 3rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-start border-warning border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Stok Rendah</h6>
                            <h2 class="mb-0 text-warning">{{ $low_stock_count }}</h2>
                            <small class="text-muted">Barang perlu restock</small>
                        </div>
                        <div class="text-warning">
                            <i class="bi bi-exclamation-triangle" style="font-size: 3rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent SP -->
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Surat Permintaan Terbaru</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nomor SP</th>
                                    <th>Tanggal</th>
                                    <th>Cabang</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_sp as $sp)
                                <tr>
                                    <td><strong>{{ $sp->nomor_sp }}</strong></td>
                                    <td>{{ $sp->tanggal->format('d/m/Y') }}</td>
                                    <td>{{ $sp->cabang->nama_cabang }}</td>
                                    <td>
                                        <span class="badge bg-{{ $sp->status_color }}">
                                            {{ $sp->status_text }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('surat-permintaan.show', $sp->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        Belum ada surat permintaan
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Low Stock Items -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Barang Stok Rendah</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($low_stock_items as $item)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $item->nama_barang }}</h6>
                                    <small class="text-muted">{{ $item->kategori->nama_kategori }}</small>
                                </div>
                                <span class="badge bg-{{ $item->stock_status_color }}">
                                    {{ $item->stok }} {{ $item->satuan->nama_satuan }}
                                </span>
                            </div>
                            <div class="progress mt-2" style="height: 5px;">
                                <div class="progress-bar bg-{{ $item->stock_status_color }}" 
                                     style="width: {{ min($item->stock_percentage, 100) }}%"></div>
                            </div>
                        </div>
                        @empty
                        <div class="list-group-item text-center text-muted py-4">
                            Semua stok normal
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SP Status Chart -->
    <div class="row mt-4">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Status Surat Permintaan</h5>
                </div>
                <div class="card-body">
                    <canvas id="spStatusChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Top 10 Cabang (SP Terbanyak)</h5>
                </div>
                <div class="card-body">
                    <canvas id="cabangChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// SP Status Chart
const spStatusCtx = document.getElementById('spStatusChart');
new Chart(spStatusCtx, {
    type: 'doughnut',
    data: {
        labels: @json(array_keys($sp_by_status->toArray())),
        datasets: [{
            data: @json(array_values($sp_by_status->toArray())),
            backgroundColor: [
                '#6c757d', '#17a2b8', '#ffc107', 
                '#0d6efd', '#0d6efd', '#17a2b8',
                '#28a745', '#dc3545'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Cabang Chart
const cabangCtx = document.getElementById('cabangChart');
new Chart(cabangCtx, {
    type: 'bar',
    data: {
        labels: @json($sp_per_cabang->pluck('cabang.nama_cabang')),
        datasets: [{
            label: 'Total SP',
            data: @json($sp_per_cabang->pluck('total')),
            backgroundColor: '#0d6efd'
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>
@endpush
