<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$sj = App\Models\SuratJalan::with(['details.barang.satuan'])->latest()->first();

if ($sj) {
    echo "Surat Jalan ID: " . $sj->id . PHP_EOL;
    echo "Nomor SJ: " . $sj->nomor_sj . PHP_EOL;
    echo PHP_EOL . "Detail Barang:" . PHP_EOL;
    
    foreach ($sj->details as $index => $detail) {
        echo "Detail #" . ($index + 1) . PHP_EOL;
        echo "  - Detail ID: " . $detail->id . PHP_EOL;
        echo "  - Barang ID: " . $detail->barang_id . PHP_EOL;
        echo "  - Qty: " . $detail->qty . PHP_EOL;
        
        if ($detail->barang) {
            echo "  - Barang Nama: " . $detail->barang->nama . PHP_EOL;
            echo "  - Barang Kode: " . $detail->barang->kode . PHP_EOL;
            
            if ($detail->barang->satuan) {
                echo "  - Satuan: " . $detail->barang->satuan->nama . PHP_EOL;
            } else {
                echo "  - Satuan: NULL (satuan_id: " . $detail->barang->satuan_id . ")" . PHP_EOL;
            }
        } else {
            echo "  - Barang: NULL" . PHP_EOL;
        }
        echo PHP_EOL;
    }
} else {
    echo "No Surat Jalan found" . PHP_EOL;
}
