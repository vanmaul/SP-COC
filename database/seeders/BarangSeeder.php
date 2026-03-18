<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $barangs = [
            [
                'kode_barang' => 'BRG-001',
                'nama_barang' => 'Pulpen Hitam',
                'kategori_id' => 1,
                'satuan_id' => 1,
                'deskripsi' => 'Pulpen warna hitam standar',
                'harga_beli' => 2000,
                'harga_jual' => 2500,
                'stok' => 500,
                'minimal_stok' => 100,
                'lokasi_gudang' => 'Rak A1',
            ],
            [
                'kode_barang' => 'BRG-002',
                'nama_barang' => 'Kertas A4',
                'kategori_id' => 1,
                'satuan_id' => 5,
                'deskripsi' => 'Kertas A4 80gsm',
                'harga_beli' => 35000,
                'harga_jual' => 40000,
                'stok' => 200,
                'minimal_stok' => 50,
                'lokasi_gudang' => 'Rak A2',
            ],
            [
                'kode_barang' => 'BRG-003',
                'nama_barang' => 'Stapler Besar',
                'kategori_id' => 1,
                'satuan_id' => 1,
                'deskripsi' => 'Stapler ukuran besar',
                'harga_beli' => 25000,
                'harga_jual' => 30000,
                'stok' => 80,
                'minimal_stok' => 20,
                'lokasi_gudang' => 'Rak A3',
            ],
            [
                'kode_barang' => 'BRG-004',
                'nama_barang' => 'Kabel HDMI',
                'kategori_id' => 2,
                'satuan_id' => 1,
                'deskripsi' => 'Kabel HDMI 2 meter',
                'harga_beli' => 50000,
                'harga_jual' => 65000,
                'stok' => 30,
                'minimal_stok' => 10,
                'lokasi_gudang' => 'Rak B1',
            ],
            [
                'kode_barang' => 'BRG-005',
                'nama_barang' => 'Kursi Kantor',
                'kategori_id' => 3,
                'satuan_id' => 4,
                'deskripsi' => 'Kursi kantor putar dengan sandaran',
                'harga_beli' => 500000,
                'harga_jual' => 650000,
                'stok' => 25,
                'minimal_stok' => 5,
                'lokasi_gudang' => 'Gudang C',
            ],
            [
                'kode_barang' => 'BRG-006',
                'nama_barang' => 'Sapu Lantai',
                'kategori_id' => 4,
                'satuan_id' => 1,
                'deskripsi' => 'Sapu ijuk untuk lantai',
                'harga_beli' => 15000,
                'harga_jual' => 20000,
                'stok' => 40,
                'minimal_stok' => 15,
                'lokasi_gudang' => 'Rak D1',
            ],
            [
                'kode_barang' => 'BRG-007',
                'nama_barang' => 'Kopi Instant',
                'kategori_id' => 5,
                'satuan_id' => 2,
                'deskripsi' => 'Kopi instant box 20 sachet',
                'harga_beli' => 25000,
                'harga_jual' => 30000,
                'stok' => 100,
                'minimal_stok' => 30,
                'lokasi_gudang' => 'Rak E1',
            ],
        ];

        foreach ($barangs as $barang) {
            Barang::updateOrCreate(
                ['kode_barang' => $barang['kode_barang']],
                [
                    'nama_barang' => $barang['nama_barang'],
                    'kategori_id' => $barang['kategori_id'],
                    'satuan_id' => $barang['satuan_id'],
                    'deskripsi' => $barang['deskripsi'],
                    'harga_beli' => $barang['harga_beli'],
                    'harga_jual' => $barang['harga_jual'],
                    'stok' => $barang['stok'],
                    'minimal_stok' => $barang['minimal_stok'],
                    'lokasi_gudang' => $barang['lokasi_gudang'],
                ]
            );
        }
    }
}
