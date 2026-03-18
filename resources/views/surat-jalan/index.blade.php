@extends('layouts.app')

@section('title', 'Daftar Surat Jalan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-truck"></i> Daftar Surat Jalan</h2>
        <a href="{{ route('surat-jalan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Buat Surat Jalan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <!-- Filter -->
            <form method="GET" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="dikirim" {{ request('status') == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                            <option value="diterima" {{ request('status') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Cari</label>
                        <input type="text" name="search" class="form-control" placeholder="Nomor SJ / Penerima" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-search"></i> Filter
                        </button>
                        <a href="{{ route('surat-jalan.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Reset
                        </a>
                    </div>
                </div>
            </form>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No. SJ</th>
                            <th>Tanggal</th>
                            <th>Penerima</th>
                            <th>Pengirim</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suratJalans as $sj)
                        <tr>
                            <td>
                                <strong>{{ $sj->nomor_sj }}</strong>
                                @if($sj->catatan_approval_manager || $sj->catatan_penerima)
                                    <span class="badge bg-warning text-dark ms-1" title="Ada catatan"><i class="bi bi-chat-left-text"></i></span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($sj->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $sj->penerima_nama }}</td>
                            <td>{{ $sj->pengirim_nama }}</td>
                            <td>
                                @php
                                    $statusClass = match($sj->status) {
                                        'pending' => 'warning',
                                        'dikirim' => 'info',
                                        'diterima' => 'success',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $statusClass }}">{{ ucfirst($sj->status) }}</span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('surat-jalan.show', $sj) }}" class="btn btn-info" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($sj->status == 'pending')
                                        <a href="{{ route('surat-jalan.edit', $sj) }}" class="btn btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('surat-jalan.print', $sj) }}" class="btn btn-secondary ajax-optout" data-no-ajax target="_blank" title="Print">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                                <p class="mt-2 text-muted">Tidak ada data surat jalan</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($suratJalans->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Menampilkan {{ $suratJalans->firstItem() ?? 0 }} - {{ $suratJalans->lastItem() ?? 0 }} 
                    dari {{ $suratJalans->total() }} data
                </div>
                <div>
                    {{ $suratJalans->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
