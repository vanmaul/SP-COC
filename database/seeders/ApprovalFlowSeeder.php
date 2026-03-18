<?php

namespace Database\Seeders;

use App\Models\ApprovalFlow;
use App\Models\Role;
use Illuminate\Database\Seeder;

class ApprovalFlowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $roles = [
            'kepala_cabang' => Role::where('name', 'kepala_cabang')->first(),
            'kepala_report_analyst' => Role::where('name', 'kepala_report_analyst')->first(),
            'manager' => Role::where('name', 'manager')->first(),
            'staff_oc' => Role::where('name', 'staff_oc')->first(),
        ];

        // Approval Flow untuk Surat Permintaan
        // Flow: Kepala Cabang → RA → Staff OC → Manager → Staff OC (Buat SJ)
        $spFlows = [
            [
                'module_name' => 'surat_permintaan',
                'module_label' => 'Surat Permintaan',
                'level_order' => 1,
                'role_id' => $roles['kepala_cabang']->id,
                'is_active' => true,
                'is_optional' => false,
                'sla_hours' => 24, // 1 hari
                'description' => 'Approval oleh Kepala Cabang untuk validasi kebutuhan cabang',
            ],
            [
                'module_name' => 'surat_permintaan',
                'module_label' => 'Surat Permintaan',
                'level_order' => 2,
                'role_id' => $roles['kepala_report_analyst']->id,
                'is_active' => true,
                'is_optional' => false,
                'sla_hours' => 24, // 1 hari
                'description' => 'Approval oleh SPV Report Analyst untuk analisis dan validasi data',
            ],
            [
                'module_name' => 'surat_permintaan',
                'module_label' => 'Surat Permintaan',
                'level_order' => 3,
                'role_id' => $roles['staff_oc']->id,
                'is_active' => true,
                'is_optional' => false,
                'sla_hours' => 24, // 1 hari
                'description' => 'Proses oleh Staff OC untuk cek stok dan teruskan ke Manager',
            ],
            [
                'module_name' => 'surat_permintaan',
                'module_label' => 'Surat Permintaan',
                'level_order' => 4,
                'role_id' => $roles['manager']->id,
                'is_active' => true,
                'is_optional' => false,
                'sla_hours' => 48, // 2 hari
                'description' => 'Approval oleh Manager untuk otorisasi final',
            ],
        ];

        foreach ($spFlows as $flow) {
            ApprovalFlow::updateOrCreate(
                [
                    'module_name' => $flow['module_name'],
                    'level_order' => $flow['level_order'],
                ],
                [
                    'module_label' => $flow['module_label'],
                    'role_id' => $flow['role_id'],
                    'is_active' => $flow['is_active'],
                    'is_optional' => $flow['is_optional'],
                    'sla_hours' => $flow['sla_hours'],
                    'description' => $flow['description'],
                ]
            );
        }

        // Approval Flow untuk Surat Pembelian
        // Flow: Manager → Staff OC
        $pembelianFlows = [
            [
                'module_name' => 'surat_pembelian',
                'module_label' => 'Surat Pembelian',
                'level_order' => 1,
                'role_id' => $roles['manager']->id,
                'is_active' => true,
                'is_optional' => false,
                'sla_hours' => 48, // 2 hari
                'description' => 'Approval oleh Manager untuk otorisasi pembelian',
            ],
            [
                'module_name' => 'surat_pembelian',
                'module_label' => 'Surat Pembelian',
                'level_order' => 2,
                'role_id' => $roles['staff_oc']->id,
                'is_active' => true,
                'is_optional' => false,
                'sla_hours' => 24, // 1 hari
                'description' => 'Diproses oleh Staff OC untuk eksekusi pembelian',
            ],
        ];

        foreach ($pembelianFlows as $flow) {
            ApprovalFlow::updateOrCreate(
                [
                    'module_name' => $flow['module_name'],
                    'level_order' => $flow['level_order'],
                ],
                [
                    'module_label' => $flow['module_label'],
                    'role_id' => $flow['role_id'],
                    'is_active' => $flow['is_active'],
                    'is_optional' => $flow['is_optional'],
                    'sla_hours' => $flow['sla_hours'],
                    'description' => $flow['description'],
                ]
            );
        }

        // Approval Flow untuk Surat Jalan
        // Flow: Manager → Staff OC (kirim barang)
        $sjFlows = [
            [
                'module_name' => 'surat_jalan',
                'module_label' => 'Surat Jalan',
                'level_order' => 1,
                'role_id' => $roles['manager']->id,
                'is_active' => true,
                'is_optional' => false,
                'sla_hours' => 24, // 1 hari
                'description' => 'Approval oleh Manager sebelum pengiriman barang',
            ],
        ];

        foreach ($sjFlows as $flow) {
            ApprovalFlow::updateOrCreate(
                [
                    'module_name' => $flow['module_name'],
                    'level_order' => $flow['level_order'],
                ],
                [
                    'module_label' => $flow['module_label'],
                    'role_id' => $flow['role_id'],
                    'is_active' => $flow['is_active'],
                    'is_optional' => $flow['is_optional'],
                    'sla_hours' => $flow['sla_hours'],
                    'description' => $flow['description'],
                ]
            );
        }

        $this->command->info('✅ Approval flows seeded successfully!');
        $this->command->info('   - Surat Permintaan: 4 levels (Kepala Cabang → RA → Staff OC → Manager)');
        $this->command->info('   - Surat Pembelian: 2 levels (Manager → Staff OC)');
        $this->command->info('   - Surat Jalan: 1 level (Manager)');
    }
}
