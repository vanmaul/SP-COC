<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Populating Satuan data..." . PHP_EOL;

$satuans = [
    ['id' => 1, 'nama_satuan' => 'Pieces', 'kode_satuan' => 'PCS'],
    ['id' => 2, 'nama_satuan' => 'Unit', 'kode_satuan' => 'UNIT-2'],
    ['id' => 3, 'nama_satuan' => 'Box', 'kode_satuan' => 'BOX'],
    ['id' => 4, 'nama_satuan' => 'Lusin', 'kode_satuan' => 'LUSIN'],
    ['id' => 5, 'nama_satuan' => 'Rim', 'kode_satuan' => 'RIM'],
];

foreach ($satuans as $data) {
    App\Models\Satuan::where('id', $data['id'])->update([
        'nama_satuan' => $data['nama_satuan'],
        'kode_satuan' => $data['kode_satuan'],
        'deskripsi' => 'Per ' . strtolower($data['nama_satuan'])
    ]);
    echo "✓ Satuan: {$data['nama_satuan']}" . PHP_EOL;
}

echo PHP_EOL . "Populating Barang data..." . PHP_EOL;

$barangs = [
    ['id' => 1, 'kode_barang' => 'BRG-001', 'nama_barang' => 'Laptop Dell Latitude 5420', 'satuan_id' => 1, 'kategori_id' => 1],
    ['id' => 2, 'kode_barang' => 'BRG-002', 'nama_barang' => 'Mouse Wireless Logitech', 'satuan_id' => 5, 'kategori_id' => 1],
    ['id' => 3, 'kode_barang' => 'BRG-003', 'nama_barang' => 'Keyboard Mechanical', 'satuan_id' => 1, 'kategori_id' => 1],
    ['id' => 4, 'kode_barang' => 'BRG-004', 'nama_barang' => 'Monitor LG 24 Inch', 'satuan_id' => 1, 'kategori_id' => 1],
    ['id' => 5, 'kode_barang' => 'BRG-005', 'nama_barang' => 'Printer Canon Pixma', 'satuan_id' => 4, 'kategori_id' => 2],
    ['id' => 6, 'kode_barang' => 'BRG-006', 'nama_barang' => 'Router WiFi TP-Link', 'satuan_id' => 1, 'kategori_id' => 1],
    ['id' => 7, 'kode_barang' => 'BRG-007', 'nama_barang' => 'Headset Bluetooth', 'satuan_id' => 2, 'kategori_id' => 1],
];

foreach ($barangs as $data) {
    App\Models\Barang::updateOrCreate(
        ['id' => $data['id']],
        [
            'kode_barang' => $data['kode_barang'],
            'nama_barang' => $data['nama_barang'],
            'satuan_id' => $data['satuan_id'],
            'kategori_id' => $data['kategori_id'],
            'deskripsi' => 'Barang ' . $data['nama_barang'],
            'is_active' => true
        ]
    );
    echo "✓ Barang: {$data['nama_barang']}" . PHP_EOL;
}

echo PHP_EOL . "✅ Data berhasil dipopulate!" . PHP_EOL;
