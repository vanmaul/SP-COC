<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['kode_kategori' => 'KAT-001', 'nama_kategori' => 'Alat Tulis Kantor', 'deskripsi' => 'ATK dan perlengkapan tulis'],
            ['kode_kategori' => 'KAT-002', 'nama_kategori' => 'Elektronik', 'deskripsi' => 'Peralatan elektronik kantor'],
            ['kode_kategori' => 'KAT-003', 'nama_kategori' => 'Furniture', 'deskripsi' => 'Mebel dan furniture kantor'],
            ['kode_kategori' => 'KAT-004', 'nama_kategori' => 'Perlengkapan Kebersihan', 'deskripsi' => 'Alat kebersihan'],
            ['kode_kategori' => 'KAT-005', 'nama_kategori' => 'Konsumsi', 'deskripsi' => 'Konsumsi dan minuman'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::updateOrCreate(
                ['kode_kategori' => $kategori['kode_kategori']],
                [
                    'nama_kategori' => $kategori['nama_kategori'],
                    'deskripsi' => $kategori['deskripsi'],
                ]
            );
        }
    }
}
