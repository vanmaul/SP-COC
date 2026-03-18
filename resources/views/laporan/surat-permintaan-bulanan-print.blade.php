<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Print Laporan SP Bulanan</title>
    <style>
        @page { size: A4 landscape; margin: 10mm; }
        body { font-family: Arial, sans-serif; font-size: 10px; color:#111; }
        .tools { margin-bottom: 8px; }
        .head { display:flex; justify-content:space-between; border-bottom:2px solid #111; padding-bottom:8px; margin-bottom:8px; }
        .title { font-size: 16px; font-weight: 700; }
        .summary { display:flex; gap:8px; margin-bottom:8px; }
        .box { border:1px solid #ccc; padding:6px; min-width:90px; text-align:center; }
        table { width:100%; border-collapse:collapse; }
        th, td { border:1px solid #ccc; padding:5px; }
        th { background:#f3f4f6; text-align:left; font-size:9px; text-transform:uppercase; }
        @media print { .tools { display:none; } }
    </style>
</head>
<body>
    <div class="tools"><button onclick="window.print()">Print</button></div>

    <div class="head">
        <div>
            <div class="title">Laporan Surat Permintaan Bulanan</div>
            <div>Periode: {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}</div>
        </div>
        <div>Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    <div class="summary">
        <div class="box"><div>Total</div><strong>{{ number_format($summary['total']) }}</strong></div>
        <div class="box"><div>Diajukan</div><strong>{{ number_format($summary['diajukan']) }}</strong></div>
        <div class="box"><div>Disetujui</div><strong>{{ number_format($summary['disetujui']) }}</strong></div>
        <div class="box"><div>Ditolak</div><strong>{{ number_format($summary['ditolak']) }}</strong></div>
    </div>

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
            <tr>
                <td><strong>{{ $sp->nomor_sp }}</strong></td>
                <td>{{ \Carbon\Carbon::parse($sp->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $sp->cabang->nama_cabang ?? '-' }}</td>
                <td>{{ $sp->user->name ?? '-' }}</td>
                <td>{{ $sp->keperluan }}</td>
                <td>{{ ucwords(str_replace('_', ' ', $sp->status)) }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
