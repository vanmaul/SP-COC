<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Surat Permintaan
            ['name' => 'sp.view', 'display_name' => 'View Surat Permintaan', 'module' => 'surat_permintaan', 'action' => 'view'],
            ['name' => 'sp.create', 'display_name' => 'Create Surat Permintaan', 'module' => 'surat_permintaan', 'action' => 'create'],
            ['name' => 'sp.edit', 'display_name' => 'Edit Surat Permintaan', 'module' => 'surat_permintaan', 'action' => 'edit'],
            ['name' => 'sp.delete', 'display_name' => 'Delete Surat Permintaan', 'module' => 'surat_permintaan', 'action' => 'delete'],
            ['name' => 'sp.approve', 'display_name' => 'Approve Surat Permintaan', 'module' => 'surat_permintaan', 'action' => 'approve'],
            ['name' => 'sp.export', 'display_name' => 'Export Surat Permintaan', 'module' => 'surat_permintaan', 'action' => 'export'],

            // Surat Jalan
            ['name' => 'sj.view', 'display_name' => 'View Surat Jalan', 'module' => 'surat_jalan', 'action' => 'view'],
            ['name' => 'sj.create', 'display_name' => 'Create Surat Jalan', 'module' => 'surat_jalan', 'action' => 'create'],
            ['name' => 'sj.edit', 'display_name' => 'Edit Surat Jalan', 'module' => 'surat_jalan', 'action' => 'edit'],
            ['name' => 'sj.delete', 'display_name' => 'Delete Surat Jalan', 'module' => 'surat_jalan', 'action' => 'delete'],
            ['name' => 'sj.export', 'display_name' => 'Export Surat Jalan', 'module' => 'surat_jalan', 'action' => 'export'],

            // Barang
            ['name' => 'barang.view', 'display_name' => 'View Barang', 'module' => 'barang', 'action' => 'view'],
            ['name' => 'barang.create', 'display_name' => 'Create Barang', 'module' => 'barang', 'action' => 'create'],
            ['name' => 'barang.edit', 'display_name' => 'Edit Barang', 'module' => 'barang', 'action' => 'edit'],
            ['name' => 'barang.delete', 'display_name' => 'Delete Barang', 'module' => 'barang', 'action' => 'delete'],
            ['name' => 'barang.export', 'display_name' => 'Export Barang', 'module' => 'barang', 'action' => 'export'],

            // Users
            ['name' => 'users.view', 'display_name' => 'View Users', 'module' => 'users', 'action' => 'view'],
            ['name' => 'users.create', 'display_name' => 'Create Users', 'module' => 'users', 'action' => 'create'],
            ['name' => 'users.edit', 'display_name' => 'Edit Users', 'module' => 'users', 'action' => 'edit'],
            ['name' => 'users.delete', 'display_name' => 'Delete Users', 'module' => 'users', 'action' => 'delete'],

            // Reports
            ['name' => 'reports.view', 'display_name' => 'View Reports', 'module' => 'reports', 'action' => 'view'],
            ['name' => 'reports.export', 'display_name' => 'Export Reports', 'module' => 'reports', 'action' => 'export'],

            // Settings
            ['name' => 'settings.view', 'display_name' => 'View Settings', 'module' => 'settings', 'action' => 'view'],
            ['name' => 'settings.edit', 'display_name' => 'Edit Settings', 'module' => 'settings', 'action' => 'edit'],

            // Backup
            ['name' => 'backup.view', 'display_name' => 'View Backups', 'module' => 'backup', 'action' => 'view'],
            ['name' => 'backup.create', 'display_name' => 'Create Backup', 'module' => 'backup', 'action' => 'create'],
            ['name' => 'backup.delete', 'display_name' => 'Delete Backup', 'module' => 'backup', 'action' => 'delete'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission['name']],
                $permission
            );
        }

        $this->command->info('Permissions seeded successfully!');
    }
}
