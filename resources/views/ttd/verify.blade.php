<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Verifikasi TTD Digital – OCMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: linear-gradient(135deg,#eff6ff 0%,#f0fdf4 100%); min-height:100vh; }
        .verify-card { max-width:520px; margin:60px auto; }
        .stamp-valid   { border: 3px solid #16a34a; color:#16a34a; border-radius:50%; width:80px;height:80px;display:flex;align-items:center;justify-content:center;font-size:2.4rem;margin:0 auto; }
        .stamp-invalid { border: 3px solid #dc2626; color:#dc2626; border-radius:50%; width:80px;height:80px;display:flex;align-items:center;justify-content:center;font-size:2.4rem;margin:0 auto; }
        .token-box { font-family:monospace; font-size:.72rem; word-break:break-all; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:10px 14px; }
        .info-row { display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid #f1f5f9; font-size:.88rem; }
        .info-row:last-child { border-bottom:none; }
    </style>
</head>
<body>
<div class="verify-card">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        {{-- Header --}}
        @php $valid = isset($sigReq) && $sigReq !== null; @endphp
        <div class="py-4 text-center {{ $valid ? 'bg-success' : 'bg-danger' }} bg-opacity-10">
            <div class="{{ $valid ? 'stamp-valid' : 'stamp-invalid' }} mb-3">
                <i class="bi bi-{{ $valid ? 'shield-check' : 'shield-x' }}"></i>
            </div>
            <h4 class="fw-bold {{ $valid ? 'text-success' : 'text-danger' }}">
                {{ $valid ? 'Tanda Tangan Valid' : 'Tidak Ditemukan' }}
            </h4>
            <p class="text-muted small mb-0">
                {{ $valid
                    ? 'Tanda tangan digital ini telah terverifikasi dan sah.'
                    : 'Token tidak valid atau tanda tangan tidak ditemukan dalam sistem.' }}
            </p>
        </div>

        <div class="card-body px-4 pb-4">
            @if($valid && isset($sigReq))
            {{-- Document info --}}
            <div class="mb-3">
                <div class="text-muted small fw-semibold text-uppercase mb-2" style="letter-spacing:.05em;">Dokumen</div>
                <div class="fw-bold fs-6">{{ $sigReq->document->judul }}</div>
                @if($sigReq->document->deskripsi)
                <div class="text-muted small mt-1">{{ $sigReq->document->deskripsi }}</div>
                @endif
            </div>
            <hr class="my-3">
            {{-- Signer info --}}
            <div class="mb-3">
                <div class="text-muted small fw-semibold text-uppercase mb-2" style="letter-spacing:.05em;">Penanda Tangan</div>
                <div class="info-row">
                    <span class="text-muted">Nama</span>
                    <span class="fw-semibold">{{ $sigReq->user->name ?? '(tidak diketahui)' }}</span>
                </div>
                <div class="info-row">
                    <span class="text-muted">Jabatan</span>
                    <span>{{ $sigReq->role_display }}</span>
                </div>
                <div class="info-row">
                    <span class="text-muted">Waktu TTD</span>
                    <span>{{ $sigReq->signed_at ? \Carbon\Carbon::parse($sigReq->signed_at)->format('d M Y, H:i:s') : '-' }}</span>
                </div>
                @if($sigReq->ip_address)
                <div class="info-row">
                    <span class="text-muted">IP Address</span>
                    <span class="font-monospace small">{{ $sigReq->ip_address }}</span>
                </div>
                @endif
                @if($sigReq->catatan)
                <div class="info-row">
                    <span class="text-muted">Catatan</span>
                    <span>{{ $sigReq->catatan }}</span>
                </div>
                @endif
            </div>
            <hr class="my-3">
            {{-- Token --}}
            <div class="mb-1">
                <div class="text-muted small fw-semibold text-uppercase mb-2" style="letter-spacing:.05em;">Token Verifikasi</div>
                <div class="token-box">{{ $sigReq->token }}</div>
            </div>
            @else
            <div class="text-center text-muted py-4">
                <i class="bi bi-question-circle fs-1 d-block mb-3 opacity-25"></i>
                <p>Token verifikasi tidak ditemukan dalam sistem.<br>Pastikan URL yang Anda gunakan benar.</p>
            </div>
            @endif
        </div>

        {{-- Footer --}}
        <div class="card-footer bg-white border-top text-center py-3">
            <div class="text-muted small">
                <i class="bi bi-building me-1"></i>
                <strong>OCMS</strong> – Operational & Commercial Management System
            </div>
            <div class="text-muted mt-1" style="font-size:.7rem;">
                Halaman ini dapat diakses oleh siapapun untuk memverifikasi keabsahan tanda tangan digital.
            </div>
        </div>
    </div>
    <div class="text-center mt-3">
        <a href="{{ url('/') }}" class="text-decoration-none text-muted small">
            <i class="bi bi-house me-1"></i>Kembali ke Beranda
        </a>
    </div>
</div>
</body>
</html>
