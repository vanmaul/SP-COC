<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Laporan Surat Permintaan</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: 'DejaVu Sans', sans-serif;
        font-size: 10px;
        color: #1a1a1a;
        background: #fff;
    }
    .page {
        padding: 20px 30px;
    }
    /* Header */
    .header {
        border-bottom: 3px solid #1d4ed8;
        padding-bottom: 12px;
        margin-bottom: 16px;
    }
    .header-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }
    .company-name {
        font-size: 16px;
        font-weight: 700;
        color: #1d4ed8;
        letter-spacing: 0.5px;
    }
    .company-sub {
        font-size: 9px;
        color: #6b7280;
        margin-top: 2px;
    }
    .report-title {
        text-align: right;
    }
    .report-title h2 {
        font-size: 13px;
        font-weight: 700;
        color: #111827;
    }
    .report-title p {
        font-size: 8.5px;
        color: #6b7280;
        margin-top: 2px;
    }
    /* Summary badges */
    .summary {
        display: flex;
        gap: 8px;
        margin-bottom: 14px;
    }
    .summary-item {
        flex: 1;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 7px 10px;
        text-align: center;
    }
    .summary-item .num {
        font-size: 16px;
        font-weight: 700;
        color: #1d4ed8;
        display: block;
        line-height: 1;
    }
    .summary-item .lbl {
        font-size: 7.5px;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-top: 3px;
        display: block;
    }
    /* Table */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 4px;
    }
    thead tr {
        background: #1d4ed8;
        color: #fff;
    }
    thead th {
        padding: 7px 6px;
        text-align: left;
        font-size: 8.5px;
        font-weight: 600;
        letter-spacing: 0.3px;
        text-transform: uppercase;
    }
    tbody tr:nth-child(even) {
        background: #f8fafc;
    }
    tbody tr:nth-child(odd) {
        background: #ffffff;
    }
    tbody td {
        padding: 6px 6px;
        font-size: 9px;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: top;
    }
    /* Status badges */
    .badge {
        display: inline-block;
        padding: 2px 7px;
        border-radius: 999px;
        font-size: 8px;
        font-weight: 600;
    }
    .badge-secondary { background: #e5e7eb; color: #374151; }
    .badge-warning   { background: #fef9c3; color: #854d0e; }
    .badge-info      { background: #cffafe; color: #155e75; }
    .badge-success   { background: #dcfce7; color: #166534; }
    .badge-danger    { background: #fee2e2; color: #991b1b; }
    /* Footer */
    .footer {
        margin-top: 20px;
        border-top: 1px solid #e2e8f0;
        padding-top: 8px;
        display: flex;
        justify-content: space-between;
        font-size: 8px;
        color: #9ca3af;
    }
    .text-center { text-align: center; }
    .text-muted { color: #9ca3af; font-style: italic; }
    .fw-bold { font-weight: 700; }
</style>
</head>
<body>
<div class="page">

    {{-- Header --}}
    <div class="header">
        <table style="width:100%;border:none;">
            <tr>
                <td style="border:none;padding:0;vertical-align:top;">
                    <div class="company-name">OCMS</div>
                    <div class="company-sub">Operational Commercial Management System</div>
                </td>
                <td style="border:none;padding:0;text-align:right;vertical-align:top;">
                    <div style="font-size:13px;font-weight:700;color:#111827;">Laporan Surat Permintaan</div>
                    <div style="font-size:8.5px;color:#6b7280;margin-top:2px;">
                        Dicetak: {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y, HH:mm') }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- Summary --}}
    @php
        $total      = $suratPermintaans->count();
        $diajukan   = $suratPermintaans->where('status', 'diajukan')->count();
        $disetujui  = $suratPermintaans->whereIn('status', ['disetujui', 'selesai'])->count();
        $ditolak    = $suratPermintaans->where('status', 'ditolak')->count();
        $draft      = $suratPermintaans->where('status', 'draft')->count();
    @endphp
    <table style="width:100%;border:none;margin-bottom:14px;">
        <tr>
            <td style="border:none;padding:4px;text-align:center;background:#f8fafc;border:1px solid #e2e8f0;border-radius:6px;">
                <span style="font-size:18px;font-weight:700;color:#1d4ed8;display:block;">{{ $total }}</span>
                <span style="font-size:7.5px;color:#6b7280;text-transform:uppercase;">Total SP</span>
            </td>
            <td style="border:none;width:6px;"></td>
            <td style="border:none;padding:4px;text-align:center;background:#fef9c3;border:1px solid #fde68a;">
                <span style="font-size:18px;font-weight:700;color:#854d0e;display:block;">{{ $diajukan }}</span>
                <span style="font-size:7.5px;color:#92400e;text-transform:uppercase;">Diajukan</span>
            </td>
            <td style="border:none;width:6px;"></td>
            <td style="border:none;padding:4px;text-align:center;background:#dcfce7;border:1px solid #86efac;">
                <span style="font-size:18px;font-weight:700;color:#166534;display:block;">{{ $disetujui }}</span>
                <span style="font-size:7.5px;color:#166534;text-transform:uppercase;">Disetujui</span>
            </td>
            <td style="border:none;width:6px;"></td>
            <td style="border:none;padding:4px;text-align:center;background:#fee2e2;border:1px solid #fca5a5;">
                <span style="font-size:18px;font-weight:700;color:#991b1b;display:block;">{{ $ditolak }}</span>
                <span style="font-size:7.5px;color:#991b1b;text-transform:uppercase;">Ditolak</span>
            </td>
            <td style="border:none;width:6px;"></td>
            <td style="border:none;padding:4px;text-align:center;background:#f3f4f6;border:1px solid #d1d5db;">
                <span style="font-size:18px;font-weight:700;color:#374151;display:block;">{{ $draft }}</span>
                <span style="font-size:7.5px;color:#6b7280;text-transform:uppercase;">Draft</span>
            </td>
        </tr>
    </table>

    {{-- Table --}}
    @if($suratPermintaans->isNotEmpty())
    <table>
        <thead>
            <tr>
                <th style="width:20px;">#</th>
                <th style="width:100px;">No. SP</th>
                <th style="width:70px;">Tanggal</th>
                <th>Cabang</th>
                <th>Dibuat Oleh</th>
                <th style="width:80px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($suratPermintaans as $i => $sp)
            @php
                $statusClass = match($sp->status) {
                    'draft'                   => 'badge-secondary',
                    'diajukan'                => 'badge-warning',
                    'disetujui_kepala_cabang',
                    'disetujui_ra'            => 'badge-info',
                    'disetujui', 'selesai'    => 'badge-success',
                    'ditolak'                 => 'badge-danger',
                    default                   => 'badge-secondary',
                };
                $statusLabel = match($sp->status) {
                    'draft'                    => 'Draft',
                    'diajukan'                 => 'Diajukan',
                    'disetujui_kepala_cabang'  => 'Disetujui KC',
                    'disetujui_ra'             => 'Disetujui RA',
                    'disetujui'                => 'Disetujui',
                    'selesai'                  => 'Selesai',
                    'ditolak'                  => 'Ditolak',
                    default                    => ucfirst($sp->status),
                };
            @endphp
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td class="fw-bold">{{ $sp->nomor_sp }}</td>
                <td>{{ $sp->tanggal ? \Carbon\Carbon::parse($sp->tanggal)->format('d/m/Y') : '-' }}</td>
                <td>{{ $sp->cabang->nama_cabang ?? '-' }}</td>
                <td>{{ $sp->user->name ?? '-' }}</td>
                <td><span class="badge {{ $statusClass }}">{{ $statusLabel }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="text-center text-muted" style="padding:24px;">
        Tidak ada data surat permintaan.
    </div>
    @endif

    {{-- Footer --}}
    <table style="width:100%;border:none;margin-top:20px;border-top:1px solid #e2e8f0;padding-top:8px;">
        <tr>
            <td style="border:none;padding:6px 0;font-size:8px;color:#9ca3af;">
                OCMS &copy; {{ date('Y') }} &mdash; Laporan ini digenerate secara otomatis
            </td>
            <td style="border:none;padding:6px 0;font-size:8px;color:#9ca3af;text-align:right;">
                Total {{ $suratPermintaans->count() }} data
            </td>
        </tr>
    </table>

</div>
</body>
</html>
