<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Jalan - {{ $suratJalan->nomor_sj }}</title>
    <style>
        @@page {
            size: A4 landscape;
            margin: 12mm 15mm;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 10.5pt;
            color: #000;
        }

        /* ─── HEADER ─── */
        .hdr {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4mm;
        }
        .hdr-left  { width: 52%; vertical-align: top; }
        .hdr-right { width: 48%; vertical-align: top; }

        .tanggal-line { text-align: right; margin-bottom: 4mm; }
        .kepada-bold  { font-weight: bold; margin-bottom: 1mm; }

        .yth-tbl { width: 100%; border-collapse: collapse; margin-bottom: 0; }
        .yth-tbl td { padding: 0; vertical-align: bottom; }
        .yth-lbl  { width: 42px; white-space: nowrap; padding-right: 8px; }
        .yth-name { border-bottom: 1px solid #000; }

        .uline { border-bottom: 1px solid #000; height: 5mm; margin-top: 1.5mm; }

        /* ─── NOMOR ─── */
        .nomor-wrap { margin-bottom: 2mm; }

        /* ─── ITEMS TABLE ─── */
        .tbl-items {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #000;
        }
        .tbl-items th {
            border: 1px solid #000;
            padding: 1.5mm 2mm;
            text-align: center;
            font-weight: bold;
            font-family: 'Courier New', Courier, monospace;
            font-size: 10.5pt;
        }
        .tbl-items td {
            border: 1px solid #000;
            padding: 1.5mm 2mm;
            font-family: 'Courier New', Courier, monospace;
            font-size: 10.5pt;
        }
        .c-qty  { width:  6%; text-align: right; }
        .c-sat  { width:  5%; text-align: left; }
        .c-nama { width: 27%; text-align: left; }
        .c-iqty { width:  6%; text-align: right; }
        .c-isat { width:  5%; text-align: left; }
        .c-ket  { width: 51%; text-align: left; }
        .r-empty td { height: 7mm; }

        /* ─── SIGNATURE ─── */
        .tbl-sig {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4mm;
        }
        .tbl-sig td {
            width: 33.33%;
            vertical-align: top;
            padding: 0 4mm 0 0;
        }
        .sig-lbl   { margin-bottom: 2mm; }
        .sig-brk   { text-align: left; white-space: nowrap; }
        .sig-inner {
            display: inline-block;
            border-bottom: 1px solid #000;
            width: 110px;
            vertical-align: bottom;
        }

        /* QR signature block */
        .sig-qr-name {
            font-size: 9pt;
            text-decoration: underline;
        }
        .sig-qr-role {
            font-size: 8.5pt;
        }
        .sig-qr-date {
            font-size: 8pt;
            color: #444;
        }
        .qr-wrap {
            display: inline-block;
            padding: 2px;
            background: #fff;
            border: 1px solid #000;
        }
        .qr-img {
            width: 72px;
            height: 72px;
            image-rendering: pixelated;
            display: block;
        }

        /* ─── NOTE ─── */
        .note { margin-top: 3mm; font-size: 9pt; }

        @@media print {
            body { -webkit-print-color-adjust: exact; }
            @@page { size: A4 landscape; margin: 12mm 15mm; }
        }
    </style>
</head>
<body>

    @php
        $tgl = $suratJalan->tanggal ? \Carbon\Carbon::parse($suratJalan->tanggal) : null;
        $tglFormatted = $tgl ? $tgl->locale('id')->isoFormat('D MMMM YYYY') : '-';
        $spNomor = $suratJalan->suratPermintaan->nomor_sp ?? '-';
        $sjNomor = $suratJalan->nomor_sj ?? '-';
        $tujuan  = $suratJalan->penerima_nama
                    ?? $suratJalan->alamat_tujuan
                    ?? ($suratJalan->cabang->nama_cabang ?? '-');
        $minRows = 10;
        $emptyRows = max(0, $minRows - $suratJalan->details->count());

        // Find Staff OC signature (submitted to manager)
        $sigOC = isset($signatures) ? $signatures->firstWhere('role_name', 'staff_oc') : null;
        if (!$sigOC) {
            $sigOC = isset($signatures) ? $signatures->first() : null;
        }
        // Find Manager signature (approved by manager)
        $sigManager  = isset($signatures) ? $signatures->firstWhere('role_name', 'manager') : null;
        // Find Penerima signature (received)
        $sigPenerima = isset($signatures) ? $signatures->firstWhere('role_name', 'penerima') : null;
    @endphp

    {{-- ══ HEADER ══ --}}
    <table class="hdr">
        <tr>
            <td class="hdr-left"></td>
            <td class="hdr-right">
                <div class="tanggal-line">TANGGAL : {{ $tglFormatted }}</div>
                <div class="kepada-bold">KEPADA</div>
                <table class="yth-tbl">
                    <tr>
                        <td class="yth-lbl">YTH.</td>
                        <td class="yth-name">{{ strtoupper($tujuan) }}</td>
                    </tr>
                </table>
                <div class="uline"></div>
                <div class="uline"></div>
            </td>
        </tr>
    </table>

    {{-- ══ NOMOR ══ --}}
    <div class="nomor-wrap">
        <div>NOMOR&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;SON. - / SJN. {{ $sjNomor }}</div>
        <div>Harap diterima dengan baik barang &ndash; barang tersebut dibawah ini :</div>
    </div>

    {{-- ══ ITEMS TABLE ══ --}}
    <table class="tbl-items">
        <thead>
            <tr>
                <th colspan="2" style="width:11%;">JUMLAH</th>
                <th class="c-nama">NAMA BARANG</th>
                <th colspan="2" style="width:11%;">ISI</th>
                <th class="c-ket">KETERANGAN</th>
            </tr>
        </thead>
        <tbody>
            @foreach($suratJalan->details as $detail)
            <tr>
                <td class="c-qty">{{ $detail->qty }}</td>
                <td class="c-sat">{{ strtoupper($detail->barang->satuan->nama_satuan ?? $detail->barang->satuan->kode_satuan ?? 'PCS') }}</td>
                <td class="c-nama">{{ strtoupper($detail->barang->nama_barang ?? '-') }}</td>
                <td class="c-iqty">{{ $detail->qty }}</td>
                <td class="c-isat">{{ strtoupper($detail->barang->satuan->nama_satuan ?? $detail->barang->satuan->kode_satuan ?? 'PCS') }}</td>
                <td class="c-ket">{{ $detail->keterangan ?? '' }}</td>
            </tr>
            @endforeach
            @for($i = 0; $i < $emptyRows; $i++)
            <tr class="r-empty">
                <td></td><td></td><td></td><td></td><td></td><td></td>
            </tr>
            @endfor
        </tbody>
    </table>

    {{-- ══ SIGNATURE ══ --}}
    <table class="tbl-sig">
        <tr>
            <td>
                <div class="sig-lbl">Penerima :</div>
                @if($sigPenerima)
                    {!! QrCode::size(72)->margin(1)->errorCorrection('H')->generate($sigPenerima->verify_url) !!}
                    <div class="sig-qr-name">{{ $sigPenerima->user->name ?? '-' }}</div>
                    <div class="sig-qr-role">{{ $sigPenerima->role_display }}</div>
                    <div class="sig-qr-date">{{ $sigPenerima->signed_at ? \Carbon\Carbon::parse($sigPenerima->signed_at)->format('d/m/Y H:i') : '' }}</div>
                @else
                    <div class="sig-brk">(<span class="sig-inner">&nbsp;</span>)</div>
                @endif
            </td>
            <td>
                {{-- Pengirim: Staff OC with QR digital signature --}}
                <div class="sig-lbl">Pengirim :</div>
                @if($sigOC)
                    {!! QrCode::size(72)->margin(1)->errorCorrection('H')->generate($sigOC->verify_url) !!}
                    <div class="sig-qr-name">{{ $sigOC->user->name ?? '-' }}</div>
                    <div class="sig-qr-role">{{ $sigOC->role_display }}</div>
                    <div class="sig-qr-date">{{ $sigOC->signed_at ? \Carbon\Carbon::parse($sigOC->signed_at)->format('d/m/Y H:i') : '' }}</div>
                @else
                    <div class="sig-brk">(<span class="sig-inner">&nbsp;</span>)</div>
                @endif
            </td>
            <td>
                <div class="sig-lbl">Mengetahui :</div>
                @if($sigManager)
                    {!! QrCode::size(72)->margin(1)->errorCorrection('H')->generate($sigManager->verify_url) !!}
                    <div class="sig-qr-name">{{ $sigManager->user->name ?? '-' }}</div>
                    <div class="sig-qr-role">{{ $sigManager->role_display }}</div>
                    <div class="sig-qr-date">{{ $sigManager->signed_at ? \Carbon\Carbon::parse($sigManager->signed_at)->format('d/m/Y H:i') : '' }}</div>
                @else
                    <div class="sig-brk">(<span class="sig-inner">&nbsp;</span>)</div>
                @endif
            </td>
        </tr>
    </table>

    {{-- ══ NOTE ══ --}}
    <div class="note">Note : Harap mencantumkan Nama Terang</div>

</body>
</html>
