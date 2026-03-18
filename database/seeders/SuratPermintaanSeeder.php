<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Barang;

class SuratPermintaanSeeder extends Seeder
{
    public function run(): void
    {
        $cabangUser = User::where('email', 'cabang.jktpusat@ocms.com')->first();

        if (!$cabangUser) {
            $this->command->warn('User cabang tidak ditemukan, skip SuratPermintaanSeeder.');
            return;
        }

        $barangs = Barang::take(4)->get();
        if ($barangs->isEmpty()) {
            $this->command->warn('Barang tidak ditemukan, skip SuratPermintaanSeeder.');
            return;
        }

        $kepalaRaUser = User::where('email', 'ra@ocms.com')->first();

        $samples = [
            [
                'nomor_sp'   => 'SP/OC/2026/0001',
                'tanggal'    => '2026-02-20',
                'status'     => 'diajukan',
                'keperluan'  => 'Untuk Kebutuhan Sales SPM',
                'items'      => [
                    ['barang' => 0, 'qty' => 5],
                    ['barang' => 1, 'qty' => 10],
                ],
            ],
            [
                'nomor_sp'   => 'SP/OC/2026/0002',
                'tanggal'    => '2026-02-22',
                'status'     => 'draft',
                'keperluan'  => 'Perlengkapan Kantor Cabang',
                'items'      => [
                    ['barang' => 2, 'qty' => 3],
                ],
            ],
            [
                'nomor_sp'   => 'SP/OC/2026/0003',
                'tanggal'    => '2026-02-25',
                'status'     => 'disetujui_ra',
                'keperluan'  => 'Pembelian ATK Bulanan - Siap Diteruskan ke Manager',
                'approved_by_kepala_cabang' => true,
                'approved_by_ra'            => true,
                'items'      => [
                    ['barang' => 1, 'qty' => 20],
                    ['barang' => 3, 'qty' => 2],
                ],
            ],
            [
                'nomor_sp'   => 'SP/OC/2026/0004',
                'tanggal'    => '2026-02-26',
                'status'     => 'diajukan',
                'keperluan'  => 'Kebutuhan Operasional Maret 2026',
                'items'      => [
                    ['barang' => 0, 'qty' => 10],
                ],
            ],
        ];

        $kepalaCabangUser = User::where('email', 'kepala.cabang.jktpusat@ocms.com')->first();

        foreach ($samples as $s) {
            $data = [
                'uuid'       => Str::uuid(),
                'nomor_sp'   => $s['nomor_sp'],
                'tanggal'    => $s['tanggal'],
                'cabang_id'  => $cabangUser->cabang_id,
                'divisi_id'  => $cabangUser->divisi_id,
                'user_id'    => $cabangUser->id,
                'status'     => $s['status'],
                'keperluan'  => $s['keperluan'],
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Isi data approval jika sudah melewati tahap tertentu
            if (!empty($s['approved_by_kepala_cabang']) && $kepalaCabangUser) {
                $data['approved_by_kepala_cabang']  = $kepalaCabangUser->id;
                $data['approved_at_kepala_cabang']  = now()->subDays(2);
            }
            if (!empty($s['approved_by_ra']) && $kepalaRaUser) {
                $data['approved_by_ra']  = $kepalaRaUser->id;
                $data['approved_at_ra']  = now()->subDays(1);
            }

            DB::table('surat_permintaans')->updateOrInsert(
                ['nomor_sp' => $s['nomor_sp']],
                $data
            );

            $spId = DB::table('surat_permintaans')
                ->where('nomor_sp', $s['nomor_sp'])
                ->value('id');

            DB::table('surat_permintaan_details')
                ->where('surat_permintaan_id', $spId)
                ->delete();

            foreach ($s['items'] as $item) {
                $barang = $barangs->get($item['barang']);
                if ($barang) {
                    DB::table('surat_permintaan_details')->insert([
                        'surat_permintaan_id' => $spId,
                        'barang_id'           => $barang->id,
                        'qty_diminta'         => $item['qty'],
                        'created_at'          => now(),
                        'updated_at'          => now(),
                    ]);
                }
            }
        }

        $this->command->info('✅ 4 Surat Permintaan demo berhasil dibuat (termasuk 1 siap diproses Staff OC).');
    }
}
