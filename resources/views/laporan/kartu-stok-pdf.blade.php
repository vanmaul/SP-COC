<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Laporan Kartu Stok</title>
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1f2937; }
    .header { border-bottom: 2px solid #1d4ed8; padding-bottom: 8px; margin-bottom: 12px; }
    .title { font-size: 14px; font-weight: 700; color: #1d4ed8; }
    .sub { font-size: 9px; color: #6b7280; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #d1d5db; padding: 6px; }
    th { background: #eff6ff; font-size: 9px; text-transform: uppercase; text-align: left; }
    .right { text-align: right; }
</style>
</head>
<body>
    <div class="header">
        <div class="title">Laporan Kartu Stok</div>
        <div class="sub">Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th class="right">Stok</th>
                <th class="right">Minimal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangs as $barang)
            @php $isLow = $barang->stok <= $barang->minimal_stok; @endphp
            <tr>
                <td>{{ $barang->kode_barang }}</td>
                <td>{{ $barang->nama_barang }}</td>
                <td>{{ $barang->jenis === 'atk' ? 'ATK' : 'MATPROM' }}</td>
                <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                <td class="right">{{ number_format($barang->stok) }}</td>
                <td class="right">{{ number_format($barang->minimal_stok) }}</td>
                <td>{{ $isLow ? 'Perlu Restok' : 'Aman' }}</td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
