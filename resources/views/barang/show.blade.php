@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-box"></i> Detail Barang</h2>
        <div>
            <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Informasi Barang -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Informasi Barang</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Kode Barang</label>
                            <p class="h5">{{ $barang->kode }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Nama Barang</label>
                            <p class="h5">{{ $barang->nama }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Kategori</label>
                            <p><span class="badge bg-info">{{ $barang->kategori->nama ?? '-' }}</span></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Satuan</label>
                            <p><span class="badge bg-secondary">{{ $barang->satuan->nama ?? '-' }}</span></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Stok Saat Ini</label>
                            <p class="h4 {{ $barang->stok <= $barang->minimal_stok ? 'text-danger' : 'text-success' }}">
                                {{ $barang->stok }}
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Minimal Stok</label>
                            <p class="h5">{{ $barang->minimal_stok }}</p>
                        </div>
                        @if($barang->stok <= $barang->minimal_stok)
                        <div class="col-12">
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle"></i> Stok barang sudah mencapai batas minimal!
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Riwayat Stok Terakhir -->
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Riwayat Stok Terakhir</h5>
                    <a href="{{ route('stok.history', $barang) }}" class="btn btn-sm btn-light">
                        <i class="bi bi-clock-history"></i> Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Tipe</th>
                                    <th>Jumlah</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentLogs as $log)
                                <tr>
                                    <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $log->type == 'in' ? 'success' : 'danger' }}">
                                            {{ $log->type == 'in' ? 'Masuk' : 'Keluar' }}
                                        </span>
                                    </td>
                                    <td><strong>{{ $log->quantity }}</strong></td>
                                    <td>{{ $log->notes ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada riwayat stok</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Statistik</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Total Permintaan</label>
                        <p class="h3">{{ $totalPermintaan }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Total Pengiriman</label>
                        <p class="h3">{{ $totalPengiriman }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Dibuat Pada</label>
                        <p>{{ $barang->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <label class="text-muted small">Diupdate Pada</label>
                        <p>{{ $barang->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning w-100 mb-2">
                        <i class="bi bi-pencil"></i> Edit Barang
                    </a>
                    <a href="{{ route('stok.history', $barang) }}" class="btn btn-info w-100 mb-2">
                        <i class="bi bi-clock-history"></i> History Stok
                    </a>
                    <form action="{{ route('barang.destroy', $barang) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" 
                                onclick="return confirm('Yakin ingin menghapus barang ini?')">
                            <i class="bi bi-trash"></i> Hapus Barang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
