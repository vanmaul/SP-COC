<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Barang - {{ $jenis === 'atk' ? 'ATK' : 'Material Promosi' }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 1.5cm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 10pt;
            line-height: 1.4;
            color: #000;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 4px 0;
            font-size: 16pt;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0;
            font-size: 9pt;
        }
        .meta {
            margin-bottom: 15px;
            font-size: 9pt;
        }
        .meta .filter-info {
            display: inline-block;
            margin-right: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th, table td {
            border: 1px solid #555;
            padding: 6px 8px;
            text-align: left;
        }
        table th {
            background-color: #e8e8e8;
            font-weight: bold;
            text-align: center;
        }
        table td.center {
            text-align: center;
        }
        table td.right {
            text-align: right;
        }
        .stok-low {
            color: #c0392b;
            font-weight: bold;
        }
        .summary {
            margin-top: 15px;
            font-size: 9pt;
        }
        .footer {
            margin-top: 30px;
            font-size: 8pt;
            color: #666;
            display: flex;
            justify-content: space-between;
        }
        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="padding:8px 20px;font-size:11pt;cursor:pointer;margin-right:10px;">
            🖨️ Cetak
        </button>
        <button onclick="window.close()" style="padding:8px 20px;font-size:11pt;cursor:pointer;">
            ✕ Tutup
        </button>
    </div>

    <!-- Header -->
    <div class="header">
        <h2>Daftar Barang {{ $jenis === 'atk' ? 'ATK (Alat Tulis Kantor)' : 'Material Promosi' }}</h2>
        <p>{{ config('app.name') }}</p>
    </div>

    <!-- Meta info -->
    <div class="meta">
        <span class="filter-info"><strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->format('d F Y, H:i') }}</span>
        @if($filterKategori)
            <span class="filter-info"><strong>Kategori:</strong> {{ $filterKategori->nama_kategori }}</span>
        @endif
        <span class="filter-info"><strong>Total Data:</strong> {{ $barangs->count() }} barang</span>
    </div>

    <!-- Table -->
    <table>
        <thead>
            <tr>
                <th style="width:40px;">No</th>
                <th style="width:90px;">Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th style="width:60px;">Satuan</th>
                <th style="width:60px;">Stok</th>
                <th style="width:70px;">Min. Stok</th>
                <th style="width:80px;">Merk</th>
                <th style="width:100px;">Lokasi Gudang</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangs as $no => $barang)
            <tr>
                <td class="center">{{ $no + 1 }}</td>
                <td><strong>{{ $barang->kode_barang }}</strong></td>
                <td>{{ $barang->nama_barang }}</td>
                <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                <td class="center">{{ $barang->satuan->nama_satuan ?? '-' }}</td>
                <td class="center {{ $barang->stok <= $barang->minimal_stok ? 'stok-low' : '' }}">
                    {{ $barang->stok }}
                    @if($barang->stok <= $barang->minimal_stok)
                        ⚠
                    @endif
                </td>
                <td class="center">{{ $barang->minimal_stok }}</td>
                <td>{{ $barang->merk ?? '-' }}</td>
                <td>{{ $barang->lokasi_gudang ?? '-' }}</td>
                <td>{{ $barang->deskripsi ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="10" style="text-align:center;padding:20px;">Tidak ada data barang.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Summary -->
    <div class="summary">
        @php
            $lowStock = $barangs->filter(fn($b) => $b->stok <= $b->minimal_stok)->count();
        @endphp
        @if($lowStock > 0)
            <p>⚠ <strong>{{ $lowStock }} barang</strong> memiliki stok di bawah atau sama dengan stok minimum.</p>
        @endif
    </div>

    <!-- Footer -->
    <div class="footer">
        <span>{{ config('app.name') }} &mdash; Dicetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</span>
        <span>Halaman <span class="page-num"></span></span>
    </div>

    <script>
        // Auto print on load (optional - uncomment if you want auto-print)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
