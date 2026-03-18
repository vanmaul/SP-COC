@extends('layouts.app')

@section('title', 'Statistik Approval')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">Statistik Approval</h2>
                    <p class="text-muted">Analisis performa approval flow</p>
                </div>
                <a href="{{ route('approval-flows.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    @foreach($statistics as $moduleKey => $moduleStat)
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">{{ $moduleStat['label'] }}</h5>
        </div>
        <div class="card-body">
            <!-- Overall Statistics -->
            <h6 class="mb-3">Statistik Keseluruhan</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card bg-light">
                        <div class="card-body text-center">
                            <h3 class="mb-1">{{ $moduleStat['overall']['total'] }}</h3>
                            <p class="text-muted mb-0">Total Transaksi</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success bg-opacity-10 border-success">
                        <div class="card-body text-center">
                            <h3 class="mb-1 text-success">{{ $moduleStat['overall']['approved'] }}</h3>
                            <p class="text-muted mb-0">Disetujui</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning bg-opacity-10 border-warning">
                        <div class="card-body text-center">
                            <h3 class="mb-1 text-warning">{{ $moduleStat['overall']['pending'] }}</h3>
                            <p class="text-muted mb-0">Pending</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger bg-opacity-10 border-danger">
                        <div class="card-body text-center">
                            <h3 class="mb-1 text-danger">{{ $moduleStat['overall']['rejected'] }}</h3>
                            <p class="text-muted mb-0">Ditolak</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Average Time -->
            <div class="alert alert-info">
                <i class="bi bi-clock"></i> 
                <strong>Rata-rata Waktu Approval:</strong> 
                {{ number_format($moduleStat['overall']['avg_approval_time_hours'], 1) }} jam
                ({{ number_format($moduleStat['overall']['avg_approval_time_hours'] / 24, 1) }} hari)
            </div>

            <!-- Statistics by Role -->
            @if(isset($moduleStat['by_role']) && count($moduleStat['by_role']) > 0)
            <hr>
            <h6 class="mb-3">Statistik Per Role</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Role</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Disetujui</th>
                            <th class="text-center">Pending</th>
                            <th class="text-center">Ditolak</th>
                            <th class="text-center">Rata-rata Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($moduleStat['by_role'] as $roleName => $roleStat)
                        <tr>
                            <td><strong>{{ $roleName }}</strong></td>
                            <td class="text-center">{{ $roleStat['total'] }}</td>
                            <td class="text-center">
                                <span class="badge bg-success">{{ $roleStat['approved'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning">{{ $roleStat['pending'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-danger">{{ $roleStat['rejected'] }}</span>
                            </td>
                            <td class="text-center">
                                {{ number_format($roleStat['avg_approval_time_hours'], 1) }} jam
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

            <!-- Chart Placeholder -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <canvas id="chart{{ $moduleKey }}" height="200"></canvas>
                </div>
                <div class="col-md-6">
                    <canvas id="timeChart{{ $moduleKey }}" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
@foreach($statistics as $moduleKey => $moduleStat)
// Status Chart
new Chart(document.getElementById('chart{{ $moduleKey }}'), {
    type: 'doughnut',
    data: {
        labels: ['Disetujui', 'Pending', 'Ditolak'],
        datasets: [{
            data: [
                {{ $moduleStat['overall']['approved'] }},
                {{ $moduleStat['overall']['pending'] }},
                {{ $moduleStat['overall']['rejected'] }}
            ],
            backgroundColor: ['#28a745', '#ffc107', '#dc3545']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            title: {
                display: true,
                text: 'Status Approval - {{ $moduleStat['label'] }}'
            },
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Time Chart
@if(isset($moduleStat['by_role']))
new Chart(document.getElementById('timeChart{{ $moduleKey }}'), {
    type: 'bar',
    data: {
        labels: [@foreach($moduleStat['by_role'] as $roleName => $roleStat)'{{ $roleName }}',@endforeach],
        datasets: [{
            label: 'Rata-rata Waktu (jam)',
            data: [@foreach($moduleStat['by_role'] as $roleName => $roleStat){{ $roleStat['avg_approval_time_hours'] }},@endforeach],
            backgroundColor: '#3498db'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            title: {
                display: true,
                text: 'Rata-rata Waktu Approval Per Role'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Jam'
                }
            }
        }
    }
});
@endif
@endforeach
</script>
@endpush
@endsection
