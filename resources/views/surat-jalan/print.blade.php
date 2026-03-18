<!DOCTYPE html>
<html>
<head>
    <title>Print Surat Jalan - {{ $suratJalan->nomor_sj }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .info { margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: left; }
        .signature { margin-top: 50px; }
        .signature-box { display: inline-block; width: 45%; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>SURAT JALAN</h2>
        <p><strong>{{ $suratJalan->nomor_sj }}</strong></p>
    </div>

    <div class="info">
        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($suratJalan->tanggal)->format('d F Y') }}</p>
        <p><strong>Dari:</strong> {{ $suratJalan->pengirim_nama }}<br>
        {{ $suratJalan->pengirim_alamat }}</p>
        <p><strong>Kepada:</strong> {{ $suratJalan->penerima_nama }}<br>
        {{ $suratJalan->penerima_alamat }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Satuan</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($suratJalan->details as $index => $detail)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                <td>{{ number_format($detail->qty, 0, ',', '.') }}</td>
                <td>{{ $detail->barang->satuan->nama_satuan ?? '-' }}</td>
                <td>{{ $detail->keterangan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($suratJalan->catatan)
    <p style="margin-top: 15px;"><strong>Catatan:</strong> {{ $suratJalan->catatan }}</p>
    @endif

    @php $sigByRole = $signatures->keyBy('role_name'); @endphp
    <div class="signature">
        <div class="signature-box">
            <p>Pengirim (Staff OC),</p>
            @if($sigByRole->has('staff_oc'))
            @php $sig = $sigByRole->get('staff_oc'); @endphp
            {!! QrCode::size(70)->generate($sig->verify_url) !!}
            <p><u>{{ $sig->user->name }}</u></p>
            <p style="font-size:10px;">{{ $sig->signed_at->format('d/m/Y H:i') }}</p>
            @else
            <br><br><br>
            <p>(__________________)</p>
            @endif
        </div>
        <div class="signature-box" style="float: right;">
            <p>Manager,</p>
            @if($sigByRole->has('manager'))
            @php $sig = $sigByRole->get('manager'); @endphp
            {!! QrCode::size(70)->generate($sig->verify_url) !!}
            <p><u>{{ $sig->user->name }}</u></p>
            <p style="font-size:10px;">{{ $sig->signed_at->format('d/m/Y H:i') }}</p>
            @else
            <br><br><br>
            <p>(__________________)</p>
            @endif
        </div>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>
