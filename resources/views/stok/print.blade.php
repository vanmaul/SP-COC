<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Manajemen Stok - {{ $jenis === 'atk' ? 'ATK' : 'Material Promosi' }}</title>
    <style>
        @page { size: A4 landscape; margin: 1.2cm; }
        body { font-family: Arial, sans-serif; font-size: 10pt; color: #111; }
        .header { text-align: center; border-bottom: 2px solid #222; margin-bottom: 12px; padding-bottom: 8px; }
        .header h2 { margin: 0 0 3px; font-size: 15pt; }
        .header p { margin: 0; font-size: 9pt; color: #444; }
        .meta { margin-bottom: 10px; font-size: 9pt; }
        .meta span { margin-right: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #666; padding: 5px 6px; }
        th { background: #ececec; text-align: center; }
        td.center { text-align: center; }
        .low { color: #b91c1c; font-weight: 700; }
        .ok { color: #166534; font-weight: 700; }
        .no-print { text-align: center; margin-bottom: 14px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
<div class="no-print">
    <button onclick="window.print()" style="padding:8px 16px; cursor:pointer;">Print</button>
    <button onclick="window.close()" style="padding:8px 16px; cursor:pointer;">Tutup</button>
</div>

<div class="header">
    <h2>Laporan Manajemen Stok {{ $jenis === 'atk' ? 'ATK' : 'Material Promosi' }}</h2>
    <p>{{ config('app.name') }}</p>
</div>

<div class="meta">
    <span><strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->format('d F Y, H:i') }}</span>
    @if($filterKategori)
        <span><strong>Kategori:</strong> {{ $filterKategori->nama_kategori }}</span>
    @endif
    <span><strong>Total Data:</strong> {{ $barangs->count() }} barang</span>
</div>

<table>
    <thead>
        <tr>
            <th style="width:40px;">No</th>
            <th style="width:95px;">Kode</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th style="width:65px;">Satuan</th>
            <th style="width:70px;">Stok</th>
            <th style="width:85px;">Min. Stok</th>
            <th style="width:85px;">Status</th>
            <th style="width:110px;">Lokasi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($barangs as $i => $barang)
            @php $isLow = $barang->stok <= $barang->minimal_stok; @endphp
            <tr>
                <td class="center">{{ $i + 1 }}</td>
                <td><strong>{{ $barang->kode_barang }}</strong></td>
                <td>{{ $barang->nama_barang }}</td>
                <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                <td class="center">{{ $barang->satuan->nama_satuan ?? '-' }}</td>
                <td class="center {{ $isLow ? 'low' : 'ok' }}">{{ number_format($barang->stok) }}</td>
                <td class="center">{{ number_format($barang->minimal_stok) }}</td>
                <td class="center {{ $isLow ? 'low' : 'ok' }}">{{ $isLow ? 'Rendah' : 'Normal' }}</td>
                <td>{{ $barang->lokasi_gudang ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="center">Tidak ada data stok.</td>
            </tr>
        @endforelse
    </tbody>
</table>
</body>
</html>