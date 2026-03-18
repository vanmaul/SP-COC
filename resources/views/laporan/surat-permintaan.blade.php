@extends('layouts.app')

@section('title', 'Laporan Surat Permintaan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-file-earmark-bar-graph"></i> Laporan Surat Permintaan</h2>
        <div class="btn-group">
            <a class="ajax-optout" data-no-ajax href="{{ route('laporan.surat-permintaan.export', request()->all()) }}" class="btn btn-success ajax-optout" data-no-ajax>
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>
            <a class="ajax-optout" data-no-ajax href="{{ route('laporan.surat-permintaan.pdf', request()->all()) }}" class="btn btn-danger ajax-optout" data-no-ajax>
                <i class="bi bi-file-earmark-pdf"></i> Export PDF
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="GET" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="diajukan" {{ request('status') == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Cabang</label>
                        <select name="cabang_id" class="form-select">
                            <option value="">Semua</option>
                            @foreach($cabangs as $cabang)
                                <option value="{{ $cabang->id }}" {{ request('cabang_id') == $cabang->id ? 'selected' : '' }}>
                                    {{ $cabang->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No. SP</th>
                            <th>Tanggal</th>
                            <th>Cabang</th>
                            <th>Pembuat</th>
                            <th>Keperluan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suratPermintaans as $sp)
                        <tr>
                            <td><a href="{{ route('surat-permintaan.show', $sp) }}">{{ $sp->nomor_sp }}</a></td>
                            <td>{{ \Carbon\Carbon::parse($sp->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $sp->cabang->nama_cabang ?? '-' }}</td>
                            <td>{{ $sp->user->name ?? '-' }}</td>
                            <td>{{ Str::limit($sp->keperluan, 50) }}</td>
                            <td><span class="badge bg-info">{{ $sp->status }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($suratPermintaans->hasPages())
                <div class="mt-3">
                    {{ $suratPermintaans->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

