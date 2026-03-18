<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Tanda Tangan Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            color: #0f172a;
        }

        /* ── Top brand strip ──────────────────────────── */
        .brand {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 28px;
        }
        .brand-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #2563eb;
        }
        .brand-name {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #64748b;
        }

        /* ── Card ─────────────────────────────────────── */
        .card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            width: 100%;
            max-width: 440px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,.04), 0 8px 32px rgba(0,0,0,.06);
        }

        /* ── Hero band ────────────────────────────────── */
        .hero {
            padding: 36px 32px 28px;
            text-align: center;
        }
        .hero-icon {
            width: 72px; height: 72px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
        }
        .hero-icon.valid {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            box-shadow: 0 8px 24px rgba(34,197,94,.35);
        }
        .hero-icon.invalid {
            background: linear-gradient(135deg, #f87171 0%, #dc2626 100%);
            box-shadow: 0 8px 24px rgba(239,68,68,.3);
        }
        .hero-icon svg { width: 32px; height: 32px; }

        .hero h1 {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -.02em;
            margin-bottom: 6px;
        }
        .hero p {
            font-size: 13px;
            color: #64748b;
            line-height: 1.6;
            max-width: 300px;
            margin: 0 auto 20px;
        }

        /* ── Status pill ──────────────────────────────── */
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 999px;
        }
        .pill.valid   { background: #dcfce7; color: #15803d; }
        .pill.invalid { background: #fee2e2; color: #b91c1c; }
        .pill-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: currentColor;
            animation: pulse 1.8s ease-in-out infinite;
        }
        @keyframes pulse {
            0%,100% { opacity:1; transform:scale(1); }
            50%      { opacity:.4; transform:scale(1.35); }
        }

        /* ── Divider ──────────────────────────────────── */
        .divider { height: 1px; background: #f1f5f9; margin: 0; }

        /* ── Info table ───────────────────────────────── */
        .info { padding: 4px 0; }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 13px 32px;
            gap: 16px;
            transition: background .1s;
        }
        .info-row:hover { background: #f8fafc; }
        .info-row + .info-row { border-top: 1px solid #f1f5f9; }
        .info-label {
            font-size: 12px;
            color: #94a3b8;
            font-weight: 500;
            flex-shrink: 0;
        }
        .info-value {
            font-size: 13px;
            font-weight: 600;
            color: #0f172a;
            text-align: right;
            word-break: break-word;
        }

        /* ── Action tag ───────────────────────────────── */
        .tag {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 6px;
        }
        .tag-approved { background: #eff6ff; color: #2563eb; }
        .tag-signed   { background: #f0fdf4; color: #16a34a; }

        /* ── Invalid body ─────────────────────────────── */
        .invalid-body {
            padding: 0 32px 28px;
            text-align: center;
        }
        .invalid-body p {
            font-size: 13px;
            color: #64748b;
            line-height: 1.65;
        }
        .reason-list {
            list-style: none;
            margin-top: 14px;
            text-align: left;
            display: inline-block;
        }
        .reason-list li {
            font-size: 12px;
            color: #94a3b8;
            padding: 3px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .reason-list li::before {
            content: '';
            width: 4px; height: 4px;
            border-radius: 50%;
            background: #cbd5e1;
            flex-shrink: 0;
        }

        /* ── Footer ───────────────────────────────────── */
        .footer {
            padding: 14px 32px;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }
        .footer-left {
            font-size: 11px;
            color: #94a3b8;
            font-weight: 500;
        }
        .footer-right {
            font-size: 11px;
            color: #cbd5e1;
            text-align: right;
            white-space: nowrap;
        }

        @media (max-width: 480px) {
            .info-row { padding: 12px 20px; }
            .hero { padding: 28px 20px 22px; }
            .footer { padding: 12px 20px; flex-direction: column; align-items: flex-start; gap: 2px; }
            .footer-right { text-align: left; }
        }
    </style>
</head>
<body>

<div class="brand">
    <div class="brand-dot"></div>
    <span class="brand-name">OCMS &mdash; Verifikasi Dokumen</span>
</div>

<div class="card">
    @if($valid)

    {{-- ── Hero ── --}}
    <div class="hero">
        <div class="hero-icon valid">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </div>
        <h1>Tanda Tangan Valid</h1>
        <p>Dokumen ini telah diotorisasi secara digital dan tercatat dalam sistem OCMS.</p>
        <span class="pill valid">
            <span class="pill-dot"></span>
            Terverifikasi
        </span>
    </div>

    <div class="divider"></div>

    {{-- ── Info rows ── --}}
    <div class="info">
        <div class="info-row">
            <span class="info-label">Jenis Dokumen</span>
            <span class="info-value">{{ $docLabel }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Nomor Dokumen</span>
            <span class="info-value" style="font-family: 'Courier New', monospace; font-size:12px; color:#2563eb;">{{ $docNumber }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Ditandatangani Oleh</span>
            <span class="info-value">{{ $signature->user->name }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Jabatan</span>
            <span class="info-value">{{ $signature->role_display }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Tindakan</span>
            <span class="info-value">
                @if($signature->action === 'signed')
                    <span class="tag tag-signed">Ditandatangani</span>
                @else
                    <span class="tag tag-approved">Disetujui</span>
                @endif
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Waktu</span>
            <span class="info-value">{{ $signature->signed_at->isoFormat('D MMM Y, HH:mm') }} WIB</span>
        </div>
    </div>

    <div class="footer">
        <span class="footer-left">{{ config('app.name') }}</span>
        <span class="footer-right">Dicek {{ now()->isoFormat('D MMM Y, HH:mm') }} WIB</span>
    </div>

    @else

    {{-- ── Invalid state ── --}}
    <div class="hero">
        <div class="hero-icon invalid">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"/>
                <line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </div>
        <h1>Tidak Terverifikasi</h1>
        <p>Token QR Code ini tidak ditemukan atau tidak valid dalam sistem.</p>
        <span class="pill invalid">Tidak Valid</span>
    </div>

    <div class="divider"></div>

    <div class="invalid-body" style="padding-top:20px;">
        <p>Kemungkinan penyebab:</p>
        <ul class="reason-list">
            <li>Dokumen belum melewati proses persetujuan</li>
            <li>Token telah dimanipulasi atau rusak</li>
            <li>QR code bukan berasal dari sistem OCMS</li>
        </ul>
    </div>

    <div class="footer">
        <span class="footer-left">{{ config('app.name') }}</span>
        <span class="footer-right">Dicek {{ now()->isoFormat('D MMM Y, HH:mm') }} WIB</span>
    </div>

    @endif
</div>

</body>
</html>
