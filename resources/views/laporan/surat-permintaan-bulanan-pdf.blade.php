<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Laporan Surat Permintaan Bulanan</title>
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1f2937; }
    .header { border-bottom: 2px solid #1d4ed8; padding-bottom: 8px; margin-bottom: 10px; }
    .title { font-size: 14px; font-weight: 700; color: #1d4ed8; }
    .sub { font-size: 9px; color: #6b7280; }
    .summary { margin: 8px 0 12px; }
    .summary td { border: 1px solid #d1d5db; text-align: center; padding: 6px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #d1d5db; padding: 6px; vertical-align: top; }
    th { background: #eff6ff; font-size: 9px; text-transform: uppercase; text-align: left; }
</style>
</head>
<body>
    <div class="header">
        <div class="title">Laporan Surat Permintaan Bulanan</div>
        <div class="sub">Periode: {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }} | Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    <table class="summary" style="width:100%; border-collapse:collapse;">
        <tr>
            <td><strong>Total</strong><br>{{ number_format($summary['total']) }}</td>
            <td><strong>Diajukan</strong><br>{{ number_format($summary['diajukan']) }}</td>
            <td><strong>Disetujui</strong><br>{{ number_format($summary['disetujui']) }}</td>
            <td><strong>Ditolak</strong><br>{{ number_format($summary['ditolak']) }}</td>
        </tr>
    </table>

    <table>
        <thead>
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
            @php
                $statusText = match($sp->status) {
                    'disetujui_kepala_cabang' => 'Disetujui KC',
                    'disetujui_ra' => 'Disetujui RA',
                    'disetujui_manager' => 'Disetujui Manager',
                    'dalam_proses_approval' => 'Dalam Proses',
                    default => ucwords(str_replace('_', ' ', $sp->status))
                };
            @endphp
            <tr>
                <td>{{ $sp->nomor_sp }}</td>
                <td>{{ \Carbon\Carbon::parse($sp->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $sp->cabang->nama_cabang ?? '-' }}</td>
                <td>{{ $sp->user->name ?? '-' }}</td>
                <td>{{ $sp->keperluan }}</td>
                <td>{{ $statusText }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
