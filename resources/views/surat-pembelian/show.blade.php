@extends('layouts.app')

@section('title', 'Detail Surat Pembelian')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-cart-check"></i> Detail Surat Pembelian</h2>
        <div class="d-flex gap-2">
            {{-- Print (disetujui/selesai) --}}
            @if(in_array($suratPembelian->status, ['disetujui', 'selesai']))
            <a href="{{ route('surat-pembelian.print', $suratPembelian) }}" target="_blank" class="btn btn-success ajax-optout" data-no-ajax>
                <i class="bi bi-printer"></i> Cetak
            </a>
            @endif
            {{-- Edit (hanya draft) --}}
            @if($suratPembelian->canEdit() || Auth::user()->hasRole('super_admin'))
            <a href="{{ route('surat-pembelian.edit', $suratPembelian) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            @endif
            {{-- Ajukan ke Manager (hanya draft + ada item) --}}
            @if($suratPembelian->canSubmit())
            <form id="formAjukan" method="POST" action="{{ route('surat-pembelian.ajukan', $suratPembelian) }}" class="ajax-optout" data-no-ajax>
                @csrf
                <button type="button" class="btn btn-primary" onclick="openDialog('dialogAjukan')">
                    <i class="bi bi-send"></i> Ajukan ke Manager
                </button>
            </form>
            @endif
            {{-- Approve / Reject (manager/super_admin, status diajukan) --}}
            @if($suratPembelian->canApprove() && (Auth::user()->hasRole('manager') || Auth::user()->hasRole('super_admin')))
            <button class="btn btn-success" onclick="openDialog('dialogApprove')">
                <i class="bi bi-check-lg"></i> Setujui
            </button>
            <button class="btn btn-danger" onclick="openDialog('dialogReject')">
                <i class="bi bi-x-lg"></i> Tolak
            </button>
            @endif
            {{-- Hapus (draft only) --}}
            @if($suratPembelian->canEdit() || Auth::user()->hasRole('super_admin'))
            <form id="formHapus" method="POST" action="{{ route('surat-pembelian.destroy', $suratPembelian) }}" class="ajax-optout" data-no-ajax>
                @csrf @method('DELETE')
                <button type="button" class="btn btn-outline-danger" onclick="openDialog('dialogHapus')">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </form>
            @endif
            <a href="{{ route('surat-pembelian.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    {{-- Info Umum --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Surat Pembelian</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Nomor SPB</small>
                    <strong>{{ $suratPembelian->nomor_spb }}</strong>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Tanggal</small>
                    <strong>{{ \Carbon\Carbon::parse($suratPembelian->tanggal)->isoFormat('D MMMM Y') }}</strong>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Tanggal Dibutuhkan</small>
                    <strong>{{ $suratPembelian->tanggal_dibutuhkan ? \Carbon\Carbon::parse($suratPembelian->tanggal_dibutuhkan)->isoFormat('D MMMM Y') : '-' }}</strong>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Status</small>
                    <span class="badge bg-{{ $suratPembelian->status_color }} fs-6">{{ $suratPembelian->status_text }}</span>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Keperluan</small>
                    <strong>{{ $suratPembelian->keperluan ?: '-' }}</strong>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Dibuat Oleh</small>
                    <strong>{{ $suratPembelian->createdBy->name ?? '-' }}</strong>
                </div>
                @if($suratPembelian->approvedBy)
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Disetujui Oleh</small>
                    <strong>{{ $suratPembelian->approvedBy->name }}</strong>
                    <small class="d-block text-muted">{{ \Carbon\Carbon::parse($suratPembelian->approved_at)->isoFormat('D MMM Y HH:mm') }}</small>
                </div>
                @endif
                @if($suratPembelian->alasan_penolakan)
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Alasan Penolakan</small>
                    <span class="text-danger fw-semibold">{{ $suratPembelian->alasan_penolakan }}</span>
                </div>
                @endif
                @if($suratPembelian->catatan_approval)
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Catatan Approval</small>
                    <span class="fw-semibold">{{ $suratPembelian->catatan_approval }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Data Supplier --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="bi bi-building"></i> Data Supplier</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <small class="text-muted d-block">Nama Supplier</small>
                    <strong>{{ $suratPembelian->supplier_nama }}</strong>
                </div>
                <div class="col-md-4 mb-2">
                    <small class="text-muted d-block">Telepon</small>
                    <strong>{{ $suratPembelian->supplier_telepon ?: '-' }}</strong>
                </div>
                <div class="col-md-4 mb-2">
                    <small class="text-muted d-block">Alamat</small>
                    <strong>{{ $suratPembelian->supplier_alamat ?: '-' }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Barang --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-box-seam"></i> Daftar Barang</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:40px">#</th>
                            <th>Nama Barang</th>
                            <th style="width:80px">Satuan</th>
                            <th style="width:80px">Qty</th>
                            <th style="width:160px">Harga Estimasi</th>
                            <th style="width:160px">Subtotal</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suratPembelian->details as $i => $detail)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $detail->nama_barang ?: ($detail->barang->nama_barang ?? '-') }}</td>
                            <td class="text-center">{{ $detail->satuan ?: ($detail->barang->satuan->nama_satuan ?? '-') }}</td>
                            <td class="text-center">{{ $detail->qty }}</td>
                            <td class="text-end">Rp {{ number_format($detail->harga_estimasi, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            <td>{{ $detail->keterangan ?: '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">Belum ada barang</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="5" class="text-end">Total Estimasi:</td>
                            <td class="text-end">Rp {{ number_format($suratPembelian->total_estimasi, 0, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    @if($suratPembelian->catatan)
    <div class="card shadow-sm mb-4">
        <div class="card-header"><h5 class="mb-0"><i class="bi bi-chat-left-text"></i> Catatan</h5></div>
        <div class="card-body">{{ $suratPembelian->catatan }}</div>
    </div>
    @endif
</div>

{{-- Modal Approve --}}
@if($suratPembelian->canApprove() && (Auth::user()->hasRole('manager') || Auth::user()->hasRole('super_admin')))
<div class="shad-overlay" id="dialogApprove" onclick="if(event.target===this) closeDialog('dialogApprove')">
    <div class="shad-dialog">
        <div class="shad-dialog-icon shad-icon-success">
            <i class="bi bi-check-circle-fill fs-3 text-success"></i>
        </div>
        <h5 class="shad-dialog-title">Setujui Surat Pembelian</h5>
        <p class="shad-dialog-desc">
            Anda akan menyetujui <strong>{{ $suratPembelian->nomor_spb }}</strong>.<br>
            <small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>
        </p>
        <form method="POST" action="{{ route('surat-pembelian.approve', $suratPembelian) }}" class="ajax-optout" data-no-ajax>
            @csrf
            <div class="mb-3 text-start">
                <label class="form-label fw-semibold small text-muted text-uppercase">Catatan Approval <span class="text-muted fw-normal">(opsional)</span></label>
                <textarea name="catatan_approval" class="form-control form-control-sm" rows="3" placeholder="Tambahkan catatan..."></textarea>
            </div>
            <div class="shad-dialog-footer">
                <button type="button" class="shad-btn shad-btn-ghost" onclick="closeDialog('dialogApprove')">Batal</button>
                <button type="submit" class="shad-btn shad-btn-success"><i class="bi bi-check-lg me-1"></i> Setujui</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Reject --}}
<div class="shad-overlay" id="dialogReject" onclick="if(event.target===this) closeDialog('dialogReject')">
    <div class="shad-dialog">
        <div class="shad-dialog-icon shad-icon-danger">
            <i class="bi bi-x-circle-fill fs-3 text-danger"></i>
        </div>
        <h5 class="shad-dialog-title">Tolak Surat Pembelian</h5>
        <p class="shad-dialog-desc">
            Anda akan menolak <strong>{{ $suratPembelian->nomor_spb }}</strong>.<br>
            <small class="text-muted">Berikan alasan penolakan yang jelas.</small>
        </p>
        <form method="POST" action="{{ route('surat-pembelian.reject', $suratPembelian) }}" class="ajax-optout" data-no-ajax>
            @csrf
            <div class="mb-3 text-start">
                <label class="form-label fw-semibold small text-muted text-uppercase">Alasan Penolakan <span class="text-danger">*</span></label>
                <textarea name="alasan_penolakan" class="form-control form-control-sm" rows="3" placeholder="Wajib diisi..." required></textarea>
            </div>
            <div class="shad-dialog-footer">
                <button type="button" class="shad-btn shad-btn-ghost" onclick="closeDialog('dialogReject')">Batal</button>
                <button type="submit" class="shad-btn shad-btn-danger"><i class="bi bi-x-lg me-1"></i> Tolak</button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- Dialog Ajukan --}}
@if($suratPembelian->canSubmit())
<div class="shad-overlay" id="dialogAjukan" onclick="if(event.target===this) closeDialog('dialogAjukan')">
    <div class="shad-dialog">
        <div class="shad-dialog-icon shad-icon-primary">
            <i class="bi bi-send-fill fs-3 text-primary"></i>
        </div>
        <h5 class="shad-dialog-title">Ajukan ke Manager</h5>
        <p class="shad-dialog-desc">
            Anda akan mengajukan <strong>{{ $suratPembelian->nomor_spb }}</strong> kepada manager untuk mendapatkan persetujuan.<br>
            <small class="text-muted">Pastikan semua data sudah benar sebelum diajukan.</small>
        </p>
        <div class="shad-dialog-footer">
            <button type="button" class="shad-btn shad-btn-ghost" onclick="closeDialog('dialogAjukan')">Batal</button>
            <button type="button" class="shad-btn shad-btn-primary" onclick="document.getElementById('formAjukan').submit()">
                <i class="bi bi-send me-1"></i> Ajukan Sekarang
            </button>
        </div>
    </div>
</div>
@endif

{{-- Dialog Hapus --}}
@if($suratPembelian->canEdit() || Auth::user()->hasRole('super_admin'))
<div class="shad-overlay" id="dialogHapus" onclick="if(event.target===this) closeDialog('dialogHapus')">
    <div class="shad-dialog">
        <div class="shad-dialog-icon shad-icon-danger">
            <i class="bi bi-exclamation-triangle-fill fs-3 text-danger"></i>
        </div>
        <h5 class="shad-dialog-title">Hapus Surat Pembelian?</h5>
        <p class="shad-dialog-desc">
            <strong>{{ $suratPembelian->nomor_spb }}</strong> akan dihapus secara permanen.<br>
            <small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>
        </p>
        <div class="shad-dialog-footer">
            <button type="button" class="shad-btn shad-btn-ghost" onclick="closeDialog('dialogHapus')">Batal</button>
            <button type="button" class="shad-btn shad-btn-danger" onclick="document.getElementById('formHapus').submit()">
                <i class="bi bi-trash me-1"></i> Hapus Permanen
            </button>
        </div>
    </div>
</div>
@endif

<style>
/* ── Shadcn Dialog ── */
.shad-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(0,0,0,0);
    backdrop-filter: blur(0px);
    align-items: center;
    justify-content: center;
    transition: background 0.15s ease, backdrop-filter 0.15s ease;
}
.shad-overlay.active {
    display: flex;
    animation: shad-bg-in 0.15s ease forwards;
}
.shad-overlay.closing {
    animation: shad-bg-out 0.15s ease forwards;
}
@keyframes shad-bg-in {
    from { background: rgba(0,0,0,0); backdrop-filter: blur(0px); }
    to   { background: rgba(0,0,0,0.45); backdrop-filter: blur(4px); }
}
@keyframes shad-bg-out {
    from { background: rgba(0,0,0,0.45); backdrop-filter: blur(4px); }
    to   { background: rgba(0,0,0,0); backdrop-filter: blur(0px); }
}
.shad-dialog {
    background: #fff;
    border-radius: 16px;
    padding: 2rem 2rem 1.5rem;
    width: 100%;
    max-width: 420px;
    box-shadow: 0 25px 60px rgba(0,0,0,0.18), 0 8px 24px rgba(0,0,0,0.10);
    text-align: center;
    animation: shad-dialog-in 0.18s cubic-bezier(.34,1.56,.64,1) forwards;
    position: relative;
}
.shad-overlay.closing .shad-dialog {
    animation: shad-dialog-out 0.15s ease forwards;
}
@keyframes shad-dialog-in {
    from { opacity:0; transform: scale(0.92) translateY(12px); }
    to   { opacity:1; transform: scale(1) translateY(0); }
}
@keyframes shad-dialog-out {
    from { opacity:1; transform: scale(1) translateY(0); }
    to   { opacity:0; transform: scale(0.92) translateY(12px); }
}
.shad-dialog-icon {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
}
.shad-icon-primary { background: #dbeafe; }
.shad-icon-success { background: #dcfce7; }
.shad-icon-danger  { background: #fee2e2; }
.shad-icon-warning { background: #fef9c3; }
.shad-dialog-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #111827;
    margin-bottom: 0.5rem;
}
.shad-dialog-desc {
    font-size: 0.875rem;
    color: #6b7280;
    margin-bottom: 1.5rem;
    line-height: 1.6;
}
.shad-dialog-footer {
    display: flex;
    gap: 0.5rem;
    justify-content: flex-end;
    margin-top: 1rem;
}
.shad-btn {
    padding: 0.5rem 1.25rem;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all 0.15s ease;
    display: inline-flex;
    align-items: center;
}
.shad-btn:active { transform: scale(0.97); }
.shad-btn-ghost {
    background: transparent;
    color: #374151;
    border: 1px solid #d1d5db;
}
.shad-btn-ghost:hover { background: #f3f4f6; }
.shad-btn-primary {
    background: #2563eb;
    color: #fff;
    box-shadow: 0 2px 8px rgba(37,99,235,0.3);
}
.shad-btn-primary:hover { background: #1d4ed8; }
.shad-btn-success {
    background: #16a34a;
    color: #fff;
    box-shadow: 0 2px 8px rgba(22,163,74,0.3);
}
.shad-btn-success:hover { background: #15803d; }
.shad-btn-danger {
    background: #dc2626;
    color: #fff;
    box-shadow: 0 2px 8px rgba(220,38,38,0.3);
}
.shad-btn-danger:hover { background: #b91c1c; }
</style>

<script>
function initSuratPembelianShowDialog() {
    // Move overlays to <body> so position:fixed is relative to viewport
    // (fixes "mereng" caused by parent CSS transform on sidebar)
    document.querySelectorAll('.shad-overlay').forEach(function(el) {
        if (el.parentElement !== document.body) {
            document.body.appendChild(el);
        }
    });
}

document.addEventListener('DOMContentLoaded', initSuratPembelianShowDialog);
document.addEventListener('cocms:page-loaded', initSuratPembelianShowDialog);

function openDialog(id) {
    const el = document.getElementById(id);
    el.classList.remove('closing');
    el.classList.add('active');
}
function closeDialog(id) {
    const el = document.getElementById(id);
    el.classList.add('closing');
    setTimeout(() => {
        el.classList.remove('active', 'closing');
    }, 150);
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.shad-overlay.active').forEach(el => closeDialog(el.id));
    }
});
</script>

@endsection
