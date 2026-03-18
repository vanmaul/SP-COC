@extends('layouts.app')

@section('title', 'Dashboard Kepala Divisi')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard Kepala Divisi</h2>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card bg-primary text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Menunggu Approval</h6>
                        <h3 class="mb-0">{{ $sp_waiting_approval ?? 0 }}</h3>
                    </div>
                    <i class="bi bi-clock-history" style="font-size: 2rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card bg-success text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Sudah Disetujui</h6>
                        <h3 class="mb-0">{{ $sp_approved_this_month ?? 0 }}</h3>
                    </div>
                    <i class="bi bi-check-circle" style="font-size: 2rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card bg-warning text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Total Cabang</h6>
                        <h3 class="mb-0">{{ $total_cabang ?? 0 }}</h3>
                    </div>
                    <i class="bi bi-building" style="font-size: 2rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Surat Permintaan Menunggu Approval</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No. SP</th>
                        <th>Cabang</th>
                        <th>Keperluan</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pending_sp ?? [] as $sp)
                    <tr>
                        <td><a href="{{ route('surat-permintaan.show', $sp) }}">{{ $sp->nomor_sp }}</a></td>
                        <td>{{ $sp->cabang->nama_cabang ?? '-' }}</td>
                        <td>{{ Str::limit($sp->keperluan, 50) }}</td>
                        <td>{{ $sp->tanggal }}</td>
                        <td>
                            <a href="{{ route('surat-permintaan.show', $sp) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i> Lihat
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada surat permintaan menunggu approval</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
@endsection
