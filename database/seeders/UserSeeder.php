<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'username' => 'superadmin',
                'email' => 'superadmin@ocms.com',
                'password' => Hash::make('password'),
                'name' => 'Super Administrator',
                'phone' => '081234567890',
                'cabang_id' => null,
                'role' => 'super_admin',
            ],
            [
                'username' => 'manager',
                'email' => 'manager@ocms.com',
                'password' => Hash::make('password'),
                'name' => 'Manager Operational',
                'phone' => '081234567891',
                'cabang_id' => null,
                'role' => 'manager',
            ],
            [
                'username' => 'ra',
                'email' => 'ra@ocms.com',
                'password' => Hash::make('password'),
                'name' => 'SPV Report Analyst',
                'phone' => '081234567897',
                'cabang_id' => null,
                'role' => 'kepala_report_analyst',
            ],
            [
                'username' => 'kepala_cabang_jktpusat',
                'email' => 'kepala.cabang.jktpusat@ocms.com',
                'password' => Hash::make('password'),
                'name' => 'Kepala Cabang Jakarta Pusat',
                'phone' => '081234567898',
                'cabang_id' => 1,
                'role' => 'kepala_cabang',
            ],
            [
                'username' => 'staffoc',
                'email' => 'staff.oc@ocms.com',
                'password' => Hash::make('password'),
                'name' => 'Staff OC',
                'phone' => '081234567893',
                'cabang_id' => null,
                'role' => 'staff_oc',
            ],
            [
                'username' => 'cabang_jktpusat',
                'email' => 'cabang.jktpusat@ocms.com',
                'password' => Hash::make('password'),
                'name' => 'User Cabang Jakarta Pusat',
                'phone' => '081234567894',
                'cabang_id' => 1,
                'role' => 'cabang',
            ],
        ];

        foreach ($users as $userData) {
            $role = $userData['role'];
            unset($userData['role']);

            $user = User::where('username', $userData['username'])->first();

            if (!$user) {
                $user = User::where('email', $userData['email'])->first();
            }

            if ($user) {
                $user->fill($userData);
                $user->save();
            } else {
                $user = User::create($userData);
            }

            $roleModel = Role::where('name', $role)->first();
            if ($roleModel) {
                $user->roles()->sync([$roleModel->id]);
            }
        }
    }
}
