@extends('layouts.app')

@section('title', 'Daftar Surat Pembelian')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0"><i class="bi bi-cart-check me-2"></i>Daftar Surat Pembelian</h2>
        <a href="{{ route('surat-pembelian.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Buat Surat Pembelian
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. SPB</th>
                            <th>Tanggal</th>
                            <th>Supplier</th>
                            <th>Keperluan</th>
                            <th>Total Estimasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suratPembelians as $spb)
                        <tr>
                            <td>
                                <strong class="text-dark">{{ $spb->nomor_spb }}</strong>
                                @if($spb->alasan_penolakan || $spb->catatan_approval)
                                    <span class="badge bg-warning text-dark ms-1" title="Ada catatan"><i class="bi bi-chat-left-text"></i></span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($spb->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $spb->supplier_nama }}</td>
                            <td>{{ $spb->keperluan ?: '-' }}</td>
                            <td>Rp {{ number_format($spb->total_estimasi, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ $spb->status_color }}">{{ $spb->status_text }}</span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('surat-pembelian.show', $spb) }}" class="btn btn-sm btn-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($spb->canEdit() || Auth::user()->hasRole('super_admin'))
                                    <a href="{{ route('surat-pembelian.edit', $spb) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $spb->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    @endif
                                    @if(in_array($spb->status, ['disetujui', 'selesai']))
                                    <a href="{{ route('surat-pembelian.print', $spb) }}" target="_blank" class="btn btn-sm btn-success ajax-optout" data-no-ajax title="Cetak">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="deleteModal{{ $spb->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title"><i class="bi bi-trash3 text-danger me-2"></i>Hapus Surat Pembelian?</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body pt-2">
                                        <p class="text-muted mb-2">Anda akan menghapus <strong>{{ $spb->nomor_spb }}</strong> secara permanen.</p>
                                        <p class="text-muted mb-0">Tindakan ini tidak dapat dibatalkan.</p>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <form method="POST" action="{{ route('surat-pembelian.destroy', $spb) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">
                                                <i class="bi bi-trash3"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 2.6rem; opacity: 0.35;"></i>
                                <p class="mt-2 mb-1 fw-semibold text-secondary">Belum ada surat pembelian</p>
                                <small class="text-muted">Klik tombol Buat Surat Pembelian untuk menambahkan data baru.</small>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($suratPembelians->hasPages())
    <div class="mt-3">{{ $suratPembelians->links() }}</div>
    @endif
</div>

@endsection
