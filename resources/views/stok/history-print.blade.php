<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Stok - {{ $barang->kode_barang }}</title>
    <style>
        :root {
            --ink: #0f172a;
            --muted: #64748b;
            --line: #cbd5e1;
            --line-strong: #94a3b8;
            --surface: #f8fafc;
        }

        * {
            box-sizing: border-box;
        }

        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        body {
            margin: 0;
            color: var(--ink);
            font: 12px/1.4 "Segoe UI", Tahoma, Arial, sans-serif;
            background: #fff;
        }

        .print-actions {
            text-align: center;
            margin: 14px 0 10px;
        }

        .btn {
            display: inline-block;
            border: 1px solid var(--line-strong);
            background: #fff;
            color: var(--ink);
            padding: 7px 14px;
            margin: 0 4px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }

        .sheet {
            border: 1.4px solid var(--line-strong);
            padding: 14px;
        }

        .doc-header {
            border-bottom: 2px solid var(--ink);
            padding-bottom: 8px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: flex-end;
        }

        .doc-title {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 0.03em;
        }

        .doc-subtitle {
            margin: 2px 0 0;
            color: var(--muted);
            font-size: 11px;
        }

        .doc-meta {
            text-align: right;
            font-size: 11px;
            color: var(--muted);
            min-width: 180px;
        }

        .info-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .info-grid td {
            border: 1px solid var(--line);
            padding: 7px 8px;
            vertical-align: top;
        }

        .label {
            display: block;
            font-size: 10px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 1px;
            font-weight: 700;
        }

        .value {
            display: block;
            font-size: 12px;
            font-weight: 700;
        }

        .mutasi-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        .mutasi-table th,
        .mutasi-table td {
            border: 1px solid var(--line);
            padding: 6px 7px;
            vertical-align: middle;
        }

        .mutasi-table th {
            background: var(--surface);
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            text-align: left;
        }

        .mutasi-table td.center {
            text-align: center;
        }

        .mutasi-table td.right {
            text-align: right;
        }

        .qty-in {
            color: #166534;
            font-weight: 700;
        }

        .qty-out {
            color: #b91c1c;
            font-weight: 700;
        }

        .footer-sign {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .sign-box {
            width: 220px;
            text-align: center;
            font-size: 11px;
            color: var(--muted);
        }

        .sign-space {
            height: 56px;
            border-bottom: 1px solid var(--line-strong);
            margin-bottom: 6px;
        }

        .no-data {
            text-align: center;
            color: var(--muted);
            padding: 14px 8px;
        }

        @media print {
            .print-actions {
                display: none !important;
            }

            .sheet {
                border: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="print-actions">
        <button class="btn" type="button" onclick="window.print()">Print Kartu Stok</button>
        <button class="btn" type="button" onclick="window.close()">Tutup</button>
    </div>

    <div class="sheet">
        <div class="doc-header">
            <div>
                <h1 class="doc-title">KARTU STOK</h1>
                <p class="doc-subtitle">{{ config('app.name', 'COCMS') }} - Creative & Operational Commercial Management System</p>
            </div>
            <div class="doc-meta">
                <div>Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</div>
                <div>Dicetak Oleh: {{ auth()->user()->name ?? 'System' }}</div>
            </div>
        </div>

        <table class="info-grid">
            <tr>
                <td>
                    <span class="label">Kode Barang</span>
                    <span class="value">{{ $barang->kode_barang }}</span>
                </td>
                <td>
                    <span class="label">Nama Barang</span>
                    <span class="value">{{ $barang->nama_barang }}</span>
                </td>
                <td>
                    <span class="label">Kategori</span>
                    <span class="value">{{ $barang->kategori->nama_kategori ?? '-' }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="label">Satuan</span>
                    <span class="value">{{ $barang->satuan->nama_satuan ?? '-' }}</span>
                </td>
                <td>
                    <span class="label">Stok Saat Ini</span>
                    <span class="value">{{ number_format($barang->stok) }}</span>
                </td>
                <td>
                    <span class="label">Minimal Stok</span>
                    <span class="value">{{ number_format($barang->minimal_stok) }}</span>
                </td>
            </tr>
        </table>

        <table class="mutasi-table">
            <thead>
                <tr>
                    <th style="width: 36px;">No</th>
                    <th style="width: 120px;">Tanggal</th>
                    <th style="width: 82px;">Tipe</th>
                    <th style="width: 78px;">Perubahan</th>
                    <th style="width: 78px;">Sebelum</th>
                    <th style="width: 78px;">Sesudah</th>
                    <th style="width: 120px;">User</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $index => $log)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ ucfirst($log->tipe) }}</td>
                        <td class="right {{ $log->qty_change >= 0 ? 'qty-in' : 'qty-out' }}">
                            {{ $log->qty_change >= 0 ? '+' : '' }}{{ number_format($log->qty_change) }}
                        </td>
                        <td class="center">{{ number_format($log->qty_before) }}</td>
                        <td class="center"><strong>{{ number_format($log->qty_after) }}</strong></td>
                        <td>{{ $log->user->name ?? 'System' }}</td>
                        <td>{{ $log->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="no-data">Belum ada mutasi stok untuk barang ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer-sign">
            <div class="sign-box">
                <div>{{ now()->translatedFormat('d F Y') }}</div>
                <div class="sign-space"></div>
                <div><strong>Petugas Gudang</strong></div>
            </div>
        </div>
    </div>
</body>
</html>
