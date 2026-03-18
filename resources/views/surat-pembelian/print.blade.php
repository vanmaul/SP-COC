<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SPB - {{ $suratPembelian->nomor_spb }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #000; padding: 20px; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 15px; }
        .header h1 { font-size: 18px; letter-spacing: 2px; margin-bottom: 4px; }
        .header h2 { font-size: 14px; font-weight: normal; }
        .nomor { text-align: center; margin-bottom: 15px; }
        .nomor strong { font-size: 14px; border: 2px solid #000; padding: 4px 20px; display: inline-block; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px; }
        .info-box { border: 1px solid #ccc; padding: 8px 12px; }
        .info-box .label { color: #555; font-size: 10px; text-transform: uppercase; margin-bottom: 2px; }
        .info-box .value { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table th { background: #f0f0f0; font-size: 11px; text-transform: uppercase; padding: 6px 8px; border: 1px solid #999; text-align: left; }
        table td { padding: 6px 8px; border: 1px solid #ccc; vertical-align: top; }
        table tfoot td { font-weight: bold; background: #f0f0f0; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .catatan-box { border: 1px solid #ccc; padding: 8px 12px; margin-bottom: 20px; }
        .signature { margin-top: 30px; }
        .signature-row { display: flex; justify-content: space-between; }
        .sig-box { text-align: center; width: 30%; }
        .sig-box .sig-title { margin-bottom: 60px; }
        .sig-box .sig-line { border-top: 1px solid #000; padding-top: 5px; }
        .badge-approved { display: inline-block; border: 2px solid green; color: green; padding: 2px 12px; font-size: 11px; font-weight: bold; border-radius: 4px; letter-spacing: 1px; }
        .qr-wrap { display:inline-block; padding:3px; background:#fff; border:1px solid #000; }
        .qr-img { width:80px; height:80px; image-rendering: pixelated; display:block; }
        @media print {
            body { padding: 10px; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

{{-- Print button (hidden when printing) --}}
<div class="no-print" style="margin-bottom: 15px;">
    <button onclick="window.print()" style="padding: 6px 20px; background: #0d6efd; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 13px;">
        🖨️ Cetak
    </button>
    <a href="{{ route('surat-pembelian.show', $suratPembelian) }}" style="margin-left: 10px; padding: 6px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px; font-size: 13px;">
        ← Kembali
    </a>
</div>

{{-- Header --}}
<div class="header">
    <h1>SURAT PEMBELIAN BARANG</h1>
    <h2>Operational Commercial Management System</h2>
</div>

<div class="nomor">
    <strong>{{ $suratPembelian->nomor_spb }}</strong>
    &nbsp;&nbsp;
    <span class="badge-approved">DISETUJUI</span>
</div>

{{-- Info Grid --}}
<div class="info-grid">
    <div class="info-box">
        <div class="label">Tanggal</div>
        <div class="value">{{ \Carbon\Carbon::parse($suratPembelian->tanggal)->isoFormat('D MMMM Y') }}</div>
    </div>
    <div class="info-box">
        <div class="label">Tanggal Dibutuhkan</div>
        <div class="value">{{ $suratPembelian->tanggal_dibutuhkan ? \Carbon\Carbon::parse($suratPembelian->tanggal_dibutuhkan)->isoFormat('D MMMM Y') : '-' }}</div>
    </div>
    <div class="info-box">
        <div class="label">Keperluan</div>
        <div class="value">{{ $suratPembelian->keperluan ?: '-' }}</div>
    </div>
    <div class="info-box">
        <div class="label">Dibuat Oleh</div>
        <div class="value">{{ $suratPembelian->createdBy->name ?? '-' }}</div>
    </div>
</div>

{{-- Supplier --}}
<div style="border: 1px solid #ccc; padding: 8px 12px; margin-bottom: 15px;">
    <div class="label" style="color:#555; font-size:10px; text-transform:uppercase; margin-bottom:4px;">Data Supplier</div>
    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px;">
        <div><span style="color:#555;">Nama:</span> <strong>{{ $suratPembelian->supplier_nama }}</strong></div>
        <div><span style="color:#555;">Telepon:</span> {{ $suratPembelian->supplier_telepon ?: '-' }}</div>
        <div><span style="color:#555;">Alamat:</span> {{ $suratPembelian->supplier_alamat ?: '-' }}</div>
    </div>
</div>

{{-- Daftar Barang --}}
<table>
    <thead>
        <tr>
            <th style="width:30px;">#</th>
            <th>Nama Barang</th>
            <th style="width:70px;" class="text-center">Satuan</th>
            <th style="width:60px;" class="text-center">Qty</th>
            <th style="width:130px;" class="text-right">Harga Estimasi</th>
            <th style="width:130px;" class="text-right">Subtotal</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($suratPembelian->details as $i => $detail)
        <tr>
            <td class="text-center">{{ $i + 1 }}</td>
            <td>{{ $detail->nama_barang ?: ($detail->barang->nama_barang ?? '-') }}</td>
            <td class="text-center">{{ $detail->satuan ?: ($detail->barang->satuan->nama_satuan ?? '-') }}</td>
            <td class="text-center">{{ $detail->qty }}</td>
            <td class="text-right">Rp {{ number_format($detail->harga_estimasi, 0, ',', '.') }}</td>
            <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            <td>{{ $detail->keterangan ?: '-' }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="5" class="text-right">Total Estimasi:</td>
            <td class="text-right">Rp {{ number_format($suratPembelian->total_estimasi, 0, ',', '.') }}</td>
            <td></td>
        </tr>
    </tfoot>
</table>

@if($suratPembelian->catatan)
<div class="catatan-box">
    <strong>Catatan:</strong> {{ $suratPembelian->catatan }}
</div>
@endif

{{-- Info approval --}}
@php
    $managerSigForPrint = $signatures
        ->where('role_name', 'manager')
        ->where('action', 'approved')
        ->when($suratPembelian->approved_by, fn ($c) => $c->where('user_id', $suratPembelian->approved_by))
        ->whereNotNull('ip_address')
        ->sortByDesc('signed_at')
        ->first();
@endphp
@if($suratPembelian->approvedBy && $managerSigForPrint)
<div style="font-size:11px; color:#555; margin-bottom:20px;">
    Disetujui oleh <strong>{{ $suratPembelian->approvedBy->name }}</strong>
    pada {{ \Carbon\Carbon::parse($suratPembelian->approved_at)->isoFormat('D MMMM Y, HH:mm') }}
    @if($suratPembelian->catatan_approval)
    &nbsp;—&nbsp; <em>{{ $suratPembelian->catatan_approval }}</em>
    @endif
</div>
@endif

{{-- Tanda Tangan --}}
<div class="signature">
    @php
        $creatorSig = $signatures
            ->where('user_id', $suratPembelian->created_by)
            ->where('action', 'signed')
            ->sortBy('signed_at')
            ->first();
        $managerSig = $managerSigForPrint;
        $canShowManagerSig = in_array($suratPembelian->status, ['disetujui', 'selesai']) && !is_null($suratPembelian->approved_by) && !is_null($suratPembelian->approved_at);
    @endphp
    <div class="signature-row">
        <div class="sig-box">
            <div class="sig-title">Dibuat oleh,</div>
            @if($creatorSig)
            <div style="margin-bottom:6px;">
                {!! QrCode::size(80)->margin(1)->errorCorrection('H')->generate($creatorSig->verify_url) !!}
            </div>
            @endif
            <div class="sig-line">( {{ $suratPembelian->createdBy->name ?? '_______________' }} )</div>
            @if($creatorSig)
            <div style="font-size:10px; color:#555; margin-top:4px;">{{ $creatorSig->signed_at->isoFormat('D MMMM Y, HH:mm') }}</div>
            @endif
        </div>
        <div class="sig-box">
            <div class="sig-title">Disetujui oleh,</div>
            @if($canShowManagerSig && $managerSig)
            <div style="margin-bottom:6px;">
                {!! QrCode::size(80)->margin(1)->errorCorrection('H')->generate($managerSig->verify_url) !!}
            </div>
            <div class="sig-line">( {{ $managerSig->user->name }} )</div>
            <div style="font-size:10px; color:#555; margin-top:4px;">{{ $managerSig->signed_at->isoFormat('D MMMM Y, HH:mm') }}</div>
            @else
            <div class="sig-line">( _______________ )</div>
            @endif
        </div>
        <div class="sig-box">
            <div class="sig-title">Penerima Barang,</div>
            <div class="sig-line">( _______________ )</div>
        </div>
    </div>
</div>

</body>
</html>
