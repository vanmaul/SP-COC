<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$barangs = App\Models\Barang::with('satuan')->get();

echo "Total Barang: " . $barangs->count() . PHP_EOL . PHP_EOL;

foreach ($barangs as $barang) {
    echo "Barang ID: " . $barang->id . PHP_EOL;
    echo "  - Kode: " . ($barang->kode ?? 'NULL') . PHP_EOL;
    echo "  - Nama: " . ($barang->nama ?? 'NULL') . PHP_EOL;
    echo "  - Satuan ID: " . ($barang->satuan_id ?? 'NULL') . PHP_EOL;
    if ($barang->satuan) {
        echo "  - Satuan Nama: " . $barang->satuan->nama . PHP_EOL;
    } else {
        echo "  - Satuan: NULL" . PHP_EOL;
    }
    echo "  - Is Active: " . ($barang->is_active ? 'Yes' : 'No') . PHP_EOL;
    echo PHP_EOL;
}
