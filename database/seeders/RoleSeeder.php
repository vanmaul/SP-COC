<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'super_admin',
                'display_name' => 'Super Admin',
                'description' => 'Full akses seluruh sistem',
            ],
            [
                'name' => 'manager',
                'display_name' => 'Manager',
                'description' => 'Approval SP dan SPB level akhir',
            ],
            [
                'name' => 'kepala_report_analyst',
                'display_name' => 'SPV Report Analyst',
                'description' => 'Approval SP setelah Kepala Cabang',
            ],
            [
                'name' => 'kepala_cabang',
                'display_name' => 'Kepala Cabang',
                'description' => 'Approval SP dari cabang level pertama',
            ],
            [
                'name' => 'kepala_divisi',
                'display_name' => 'Kepala Divisi',
                'description' => 'Kepala Divisi regional',
            ],
            [
                'name' => 'staff_oc',
                'display_name' => 'Staff OC',
                'description' => 'Proses distribusi dan manajemen stok',
            ],
            [
                'name' => 'cabang',
                'display_name' => 'Cabang',
                'description' => 'Buat dan kelola surat permintaan',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                [
                    'display_name' => $role['display_name'],
                    'description' => $role['description'],
                ]
            );
        }
    }
}
