<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Checking satuans table structure..." . PHP_EOL;
$columns = DB::select("SHOW COLUMNS FROM satuans");
foreach ($columns as $col) {
    echo "  - {$col->Field} ({$col->Type})" . PHP_EOL;
}

echo PHP_EOL . "Raw data from satuans:" . PHP_EOL;
$satuans = DB::table('satuans')->get();
foreach ($satuans as $s) {
    print_r($s);
}
