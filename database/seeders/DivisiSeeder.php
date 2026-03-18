<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Divisi;

class DivisiSeeder extends Seeder
{
    public function run(): void
    {
        $divisis = [
            ['kode_divisi' => 'DIV-01', 'nama_divisi' => 'Divisi Jakarta', 'deskripsi' => 'Divisi wilayah Jakarta dan sekitarnya'],
            ['kode_divisi' => 'DIV-02', 'nama_divisi' => 'Divisi Surabaya', 'deskripsi' => 'Divisi wilayah Jawa Timur'],
            ['kode_divisi' => 'DIV-03', 'nama_divisi' => 'Divisi Bandung', 'deskripsi' => 'Divisi wilayah Jawa Barat'],
        ];

        foreach ($divisis as $divisi) {
            Divisi::create($divisi);
        }
    }
}
