<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Print Laporan Kartu Stok</title>
    <style>
        @page { size: A4 portrait; margin: 12mm; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #111; }
        .head { display:flex; justify-content:space-between; border-bottom:2px solid #111; padding-bottom:8px; margin-bottom:10px; }
        .title { font-size: 18px; font-weight: 700; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #ccc; padding:6px; }
        th { background:#f3f4f6; text-align:left; font-size:10px; text-transform:uppercase; }
        .r { text-align:right; }
        .tools { margin-bottom: 10px; }
        @media print { .tools { display:none; } }
    </style>
</head>
<body>
    <div class="tools">
        <button onclick="window.print()">Print</button>
    </div>
    <div class="head">
        <div>
            <div class="title">Laporan Kartu Stok</div>
            <div>COCMS - Operational Commercial Management System</div>
        </div>
        <div>Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th class="r">Stok</th>
                <th class="r">Minimal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangs as $barang)
                @php $isLow = $barang->stok <= $barang->minimal_stok; @endphp
                <tr>
                    <td><strong>{{ $barang->kode_barang }}</strong></td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->jenis === 'atk' ? 'ATK' : 'MATPROM' }}</td>
                    <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                    <td class="r">{{ number_format($barang->stok) }}</td>
                    <td class="r">{{ number_format($barang->minimal_stok) }}</td>
                    <td>{{ $isLow ? 'Perlu Restok' : 'Aman' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
