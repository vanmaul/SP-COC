<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Satuan;

class SatuanSeeder extends Seeder
{
    public function run(): void
    {
        $satuans = [
            ['kode_satuan' => 'PCS', 'nama_satuan' => 'Pieces', 'deskripsi' => 'Per piece/buah'],
            ['kode_satuan' => 'BOX', 'nama_satuan' => 'Box', 'deskripsi' => 'Per kotak'],
            ['kode_satuan' => 'PACK', 'nama_satuan' => 'Pack', 'deskripsi' => 'Per pack'],
            ['kode_satuan' => 'UNIT', 'nama_satuan' => 'Unit', 'deskripsi' => 'Per unit'],
            ['kode_satuan' => 'RIM', 'nama_satuan' => 'Rim', 'deskripsi' => 'Per rim'],
            ['kode_satuan' => 'LITER', 'nama_satuan' => 'Liter', 'deskripsi' => 'Per liter'],
            ['kode_satuan' => 'KG', 'nama_satuan' => 'Kilogram', 'deskripsi' => 'Per kilogram'],
        ];

        foreach ($satuans as $satuan) {
            Satuan::updateOrCreate(
                ['kode_satuan' => $satuan['kode_satuan']],
                [
                    'nama_satuan' => $satuan['nama_satuan'],
                    'deskripsi' => $satuan['deskripsi'],
                ]
            );
        }
    }
}
