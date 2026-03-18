<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cabang;

class CabangSeeder extends Seeder
{
    public function run(): void
    {
        $cabangs = [
            [
                'kode_cabang' => 'KDS',
                'nama_cabang' => 'PT. SSA Cabang Kudus',
                'alamat' => 'Jl. Bae-Besito No.11, Besito Wetan, Besito, Kec. Gebog, Kabupaten Kudus',
                'kota' => 'Kudus',
                'provinsi' => 'Jawa Tengah',
                'kode_pos' => '59354',
                'telepon' => '0291-123456',
                'email' => 'kudus@ocms.com',
                'pic_name' => 'PIC Kudus',
                'pic_phone' => '081200000001',
                'latitude' => -6.7653208,
                'longitude' => 110.8401844,
            ],
            [
                'kode_cabang' => 'SMG',
                'nama_cabang' => 'PT. SSA Cabang Semarang',
                'alamat' => 'Jl. Pemuda, Semarang',
                'kota' => 'Semarang',
                'provinsi' => 'Jawa Tengah',
                'kode_pos' => '50132',
                'telepon' => '024-1234567',
                'email' => 'semarang@ocms.com',
                'pic_name' => 'PIC Semarang',
                'pic_phone' => '081200000002',
                'latitude' => -6.9666670,
                'longitude' => 110.4166640,
            ],
            [
                'kode_cabang' => 'YK-DC12',
                'nama_cabang' => 'PT. SSA Cabang Yogyakarta DC 12',
                'alamat' => 'Jl. Ring Road Utara, Sleman',
                'kota' => 'Yogyakarta',
                'provinsi' => 'DI Yogyakarta',
                'kode_pos' => '55281',
                'telepon' => '0274-123456',
                'email' => 'ykdc12@ocms.com',
                'pic_name' => 'PIC YK DC12',
                'pic_phone' => '081200000003',
                'latitude' => -7.7828890,
                'longitude' => 110.3670830,
            ],
            [
                'kode_cabang' => 'YK-DC3',
                'nama_cabang' => 'PT. SSA Cabang Yogyakarta DC 3',
                'alamat' => 'Jl. Ring Road Selatan, Bantul',
                'kota' => 'Yogyakarta',
                'provinsi' => 'DI Yogyakarta',
                'kode_pos' => '55191',
                'telepon' => '0274-123457',
                'email' => 'ykdc3@ocms.com',
                'pic_name' => 'PIC YK DC3',
                'pic_phone' => '081200000004',
                'latitude' => -7.8213920,
                'longitude' => 110.3542510,
            ],
            [
                'kode_cabang' => 'JKT-01',
                'nama_cabang' => 'Cabang Jakarta Pusat',
                'alamat' => 'Jl. Sudirman No. 123',
                'kota' => 'Jakarta Pusat',
                'provinsi' => 'DKI Jakarta',
                'kode_pos' => '10110',
                'telepon' => '021-12345678',
                'email' => 'jktpusat@ocms.com',
                'pic_name' => 'Budi Santoso',
                'pic_phone' => '081234567890',
                'latitude' => -6.2087634,
                'longitude' => 106.8455990,
            ],
            [
                'kode_cabang' => 'JKT-02',
                'nama_cabang' => 'Cabang Jakarta Selatan',
                'alamat' => 'Jl. TB Simatupang No. 45',
                'kota' => 'Jakarta Selatan',
                'provinsi' => 'DKI Jakarta',
                'kode_pos' => '12430',
                'telepon' => '021-87654321',
                'email' => 'jktselatan@ocms.com',
                'pic_name' => 'Siti Nurhaliza',
                'pic_phone' => '081298765432',
                'latitude' => -6.2897000,
                'longitude' => 106.8317000,
            ],
            [
                'kode_cabang' => 'SBY-01',
                'nama_cabang' => 'Cabang Surabaya',
                'alamat' => 'Jl. Basuki Rahmat No. 67',
                'kota' => 'Surabaya',
                'provinsi' => 'Jawa Timur',
                'kode_pos' => '60271',
                'telepon' => '031-12345678',
                'email' => 'surabaya@ocms.com',
                'pic_name' => 'Ahmad Yani',
                'pic_phone' => '081345678901',
                'latitude' => -7.2574720,
                'longitude' => 112.7520880,
            ],
            [
                'kode_cabang' => 'BDG-01',
                'nama_cabang' => 'Cabang Bandung',
                'alamat' => 'Jl. Asia Afrika No. 89',
                'kota' => 'Bandung',
                'provinsi' => 'Jawa Barat',
                'kode_pos' => '40111',
                'telepon' => '022-12345678',
                'email' => 'bandung@ocms.com',
                'pic_name' => 'Dewi Lestari',
                'pic_phone' => '081456789012',
                'latitude' => -6.9174640,
                'longitude' => 107.6191230,
            ],
        ];

        foreach ($cabangs as $cabang) {
            Cabang::updateOrCreate(
                ['kode_cabang' => $cabang['kode_cabang']],
                [
                    'nama_cabang' => $cabang['nama_cabang'],
                    'alamat' => $cabang['alamat'],
                    'kota' => $cabang['kota'],
                    'provinsi' => $cabang['provinsi'],
                    'kode_pos' => $cabang['kode_pos'],
                    'telepon' => $cabang['telepon'],
                    'email' => $cabang['email'],
                    'pic_name' => $cabang['pic_name'],
                    'pic_phone' => $cabang['pic_phone'],
                    'latitude' => $cabang['latitude'],
                    'longitude' => $cabang['longitude'],
                ]
            );
        }
    }
}
