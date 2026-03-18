<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Permintaan - {{ $suratPermintaan->nomor_sp }}</title>
    <style>
        @page {
            size: 215mm 330mm; /* F4/Folio */
            margin: 2cm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 18pt;
        }
        .header p {
            margin: 3px 0;
            font-size: 10pt;
        }
        .info-section {
            margin: 20px 0;
        }
        .info-row {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }
        .info-label {
            display: table-cell;
            width: 150px;
            font-weight: bold;
        }
        .info-value {
            display: table-cell;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .signature-section {
            margin-top: 50px;
        }
        .signature-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
        }
        .signature-row-4 {
            gap: 10px;
        }
        .signature-row-4 .signature-box {
            width: 24%;
        }
        .signature-box p {
            margin: 0;
        }
        .signature-row-right {
            justify-content: flex-end;
        }
        .signature-box {
            display: block;
            width: 45%;
            text-align: center;
            vertical-align: top;
        }
        .signature-box.right {
            float: none;
        }
        .signature-space {
            height: 110px;
            margin: 8px 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .sig-role {
            font-weight: bold;
            min-height: 22px;
            margin-bottom: 6px;
        }
        .sig-unit {
            min-height: 18px;
            margin-bottom: 4px;
        }
        .sig-name {
            min-height: 20px;
            margin-top: 4px;
            text-decoration: underline;
        }
        .sig-date {
            min-height: 18px;
            margin-top: 2px;
        }
        .footer {
            margin-top: 30px;
            font-size: 9pt;
            color: #666;
            text-align: center;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            background-color: #28a745;
            color: white;
            border-radius: 3px;
            font-weight: bold;
        }
        .qr-wrap {
            display: inline-block;
            padding: 4px;
            background: #fff;
            border: 1px solid #000;
        }
        .qr-img {
            width: 96px;
            height: 96px;
            image-rendering: pixelated;
            display: block;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h2>SURAT PERMINTAAN BARANG</h2>
        <p>{{ config('app.name') }}</p>
        <p>Nomor: <strong>{{ $suratPermintaan->nomor_sp }}</strong></p>
    </div>

    <!-- Info Section -->
    <div class="info-section">
        <div class="info-row">
            <div class="info-label">Tanggal</div>
            <div class="info-value">: {{ $suratPermintaan->tanggal?->format('d F Y') ?? '-' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Cabang</div>
            <div class="info-value">: {{ $suratPermintaan->cabang?->nama_cabang ?? '-' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Pemohon</div>
            <div class="info-value">: {{ $suratPermintaan->user?->name ?? '-' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Keperluan</div>
            <div class="info-value">: {{ $suratPermintaan->keperluan ?? '-' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Tanggal Dibutuhkan</div>
            <div class="info-value">: {{ $suratPermintaan->tanggal_dibutuhkan ? $suratPermintaan->tanggal_dibutuhkan->format('d F Y') : '-' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Status</div>
            <div class="info-value">: <span class="status-badge">{{ $suratPermintaan->status_text }}</span></div>
        </div>
    </div>

    <!-- Items Table -->
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Kode Barang</th>
                <th width="40%">Nama Barang</th>
                <th width="10%">Satuan</th>
                <th width="15%">Qty Diminta</th>
                <th width="15%">Qty Disetujui</th>
            </tr>
        </thead>
        <tbody>
            @foreach($suratPermintaan->details as $index => $detail)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $detail->barang?->kode_barang ?? '-' }}</td>
                <td>{{ $detail->barang?->nama_barang ?? '-' }}</td>
                <td>{{ $detail->barang?->satuan?->nama_satuan ?? '-' }}</td>
                <td style="text-align: center;">{{ $detail->qty_diminta }}</td>
                <td style="text-align: center;">{{ $detail->qty_disetujui ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" style="text-align: right;">Total:</th>
                <th style="text-align: center;">{{ $suratPermintaan->details->sum('qty_diminta') }}</th>
                <th style="text-align: center;">{{ $suratPermintaan->details->sum('qty_disetujui') ?? '-' }}</th>
            </tr>
        </tfoot>
    </table>

    @if($suratPermintaan->catatan)
    <div class="info-section">
        <div class="info-label">Catatan:</div>
        <p>{{ $suratPermintaan->catatan }}</p>
    </div>
    @endif

    <!-- Signature Section -->
    @php
        $sigByRole = $signatures->keyBy('role_name');
        $creatorSig = $signatures
            ->where('user_id', $suratPermintaan->user_id)
            ->where('action', 'signed')
            ->sortBy('signed_at')
            ->first();
    @endphp
    <div class="signature-section">
        <div class="signature-row signature-row-4">
        <div class="signature-box">
            <p class="sig-role">Dibuat Oleh</p>
            <p class="sig-unit">{{ $suratPermintaan->cabang?->nama_cabang ?? '-' }}</p>
            <div class="signature-space" style="height:auto; padding:6px 0;">
                @if($creatorSig)
                    {!! QrCode::size(100)->margin(1)->errorCorrection('H')->generate($creatorSig->verify_url) !!}
                @endif
            </div>
            <p class="sig-name">{{ $suratPermintaan->user?->name ?? '-' }}</p>
            <p class="sig-date">{{ $suratPermintaan->tanggal?->format('d F Y') ?? '-' }}</p>
        </div>

        @if($sigByRole->has('kepala_cabang'))
        @php $sig = $sigByRole->get('kepala_cabang'); @endphp
        <div class="signature-box right">
            <p class="sig-role">Kepala Cabang</p>
            <p class="sig-unit">{{ $suratPermintaan->cabang?->nama_cabang ?? '-' }}</p>
            <div class="signature-space" style="height:auto; padding:6px 0;">
                {!! QrCode::size(100)->margin(1)->errorCorrection('H')->generate($sig->verify_url) !!}
            </div>
            <p class="sig-name">{{ $sig->user?->name ?? '-' }}</p>
            <p class="sig-date">{{ $sig->signed_at?->format('d F Y') ?? '-' }}</p>
        </div>
        @else
        <div class="signature-box right">
            <p class="sig-role">Kepala Cabang</p>
            <p class="sig-unit">{{ $suratPermintaan->cabang?->nama_cabang ?? '-' }}</p>
            <div class="signature-space"></div>
            <p class="sig-name">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</p>
            <p class="sig-date">Tanggal: _____________</p>
        </div>
        @endif

        @if($sigByRole->has('kepala_report_analyst'))
        @php $sig = $sigByRole->get('kepala_report_analyst'); @endphp
        <div class="signature-box">
            <p class="sig-role">SPV Report Analyst</p>
            <p class="sig-unit">&nbsp;</p>
            <div class="signature-space" style="height:auto; padding:6px 0;">
                {!! QrCode::size(100)->margin(1)->errorCorrection('H')->generate($sig->verify_url) !!}
            </div>
            <p class="sig-name">{{ $sig->user?->name ?? '-' }}</p>
            <p class="sig-date">{{ $sig->signed_at?->format('d F Y') ?? '-' }}</p>
        </div>
        @else
        <div class="signature-box">
            <p class="sig-role">SPV Report Analyst</p>
            <p class="sig-unit">&nbsp;</p>
            <div class="signature-space"></div>
            <p class="sig-name">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</p>
            <p class="sig-date">Tanggal: _____________</p>
        </div>
        @endif

        @if($sigByRole->has('manager'))
        @php $sig = $sigByRole->get('manager'); @endphp
        <div class="signature-box right">
            <p class="sig-role">Manager Operational</p>
            <p class="sig-unit">&nbsp;</p>
            <div class="signature-space" style="height:auto; padding:6px 0;">
                {!! QrCode::size(100)->margin(1)->errorCorrection('H')->generate($sig->verify_url) !!}
            </div>
            <p class="sig-name">{{ $sig->user?->name ?? '-' }}</p>
            <p class="sig-date">{{ $sig->signed_at?->format('d F Y') ?? '-' }}</p>
        </div>
        @elseif($suratPermintaan->approved_by_manager)
        <div class="signature-box right">
            <p class="sig-role">Manager Operational</p>
            <p class="sig-unit">&nbsp;</p>
            <div class="signature-space"></div>
            <p class="sig-name">{{ $suratPermintaan->approvedByManager?->name ?? '-' }}</p>
            <p class="sig-date">{{ $suratPermintaan->approved_at_manager?->format('d F Y') ?? '-' }}</p>
        </div>
        @else
        <div class="signature-box right">
            <p class="sig-role">Manager Operational</p>
            <p class="sig-unit">&nbsp;</p>
            <div class="signature-space"></div>
            <p class="sig-name">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</p>
            <p class="sig-date">Tanggal: _____________</p>
        </div>
        @endif
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini dicetak pada {{ now()->format('d F Y H:i') }}</p>
        <p>{{ config('app.name') }} - Operational Commercial Management System</p>
    </div>
</body>
</html>
