<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Check barangs table columns
echo "Checking barangs table structure..." . PHP_EOL;
$columns = DB::select("SHOW COLUMNS FROM barangs");
echo "Columns in barangs table:" . PHP_EOL;
foreach ($columns as $col) {
    echo "  - {$col->Field} ({$col->Type})" . PHP_EOL;
}

echo PHP_EOL;

// Raw query to check data
echo "Raw data from barangs:" . PHP_EOL;
$barangs = DB::table('barangs')->select('id', 'kode', 'nama', 'satuan_id')->get();
foreach ($barangs as $b) {
    echo "ID: {$b->id}, Kode: {$b->kode}, Nama: {$b->nama}, Satuan ID: {$b->satuan_id}" . PHP_EOL;
}

echo PHP_EOL;

// Check using Model
echo "Data from Barang Model:" . PHP_EOL;
$barangs = App\Models\Barang::all();
foreach ($barangs as $b) {
    echo "ID: {$b->id}, Kode: {$b->kode}, Nama: {$b->nama}" . PHP_EOL;
}
