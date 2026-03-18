<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Company Settings
            ['key' => 'company_name', 'value' => 'PT Operational Commercial Management System', 'type' => 'string', 'group' => 'company', 'label' => 'Nama Perusahaan'],
            ['key' => 'company_address', 'value' => 'Jakarta, Indonesia', 'type' => 'string', 'group' => 'company', 'label' => 'Alamat'],
            ['key' => 'company_phone', 'value' => '021-12345678', 'type' => 'string', 'group' => 'company', 'label' => 'Telepon'],
            ['key' => 'company_email', 'value' => 'info@ocms.com', 'type' => 'string', 'group' => 'company', 'label' => 'Email'],
            
            // Email Settings
            ['key' => 'mail_driver', 'value' => 'smtp', 'type' => 'string', 'group' => 'email', 'label' => 'Mail Driver'],
            ['key' => 'mail_host', 'value' => 'smtp.gmail.com', 'type' => 'string', 'group' => 'email', 'label' => 'SMTP Host'],
            ['key' => 'mail_port', 'value' => '587', 'type' => 'integer', 'group' => 'email', 'label' => 'SMTP Port'],
            ['key' => 'mail_username', 'value' => '', 'type' => 'string', 'group' => 'email', 'label' => 'SMTP Username'],
            ['key' => 'mail_from_name', 'value' => 'OCMS System', 'type' => 'string', 'group' => 'email', 'label' => 'From Name'],
            
            // Notification Settings
            ['key' => 'enable_email_notifications', 'value' => '1', 'type' => 'boolean', 'group' => 'notification', 'label' => 'Enable Email Notifications'],
            ['key' => 'notification_approval_email', 'value' => '1', 'type' => 'boolean', 'group' => 'notification', 'label' => 'Approval Email Notifications'],
            ['key' => 'notification_reminder_days', 'value' => '3', 'type' => 'integer', 'group' => 'notification', 'label' => 'Reminder Days Before Due'],
            
            // System Settings
            ['key' => 'items_per_page', 'value' => '20', 'type' => 'integer', 'group' => 'system', 'label' => 'Items Per Page'],
            ['key' => 'enable_2fa', 'value' => '0', 'type' => 'boolean', 'group' => 'system', 'label' => 'Enable Two-Factor Authentication'],
            ['key' => 'password_min_length', 'value' => '8', 'type' => 'integer', 'group' => 'system', 'label' => 'Minimum Password Length'],
            ['key' => 'session_timeout', 'value' => '120', 'type' => 'integer', 'group' => 'system', 'label' => 'Session Timeout (minutes)'],
            ['key' => 'auto_backup_enabled', 'value' => '1', 'type' => 'boolean', 'group' => 'system', 'label' => 'Enable Auto Backup'],
            ['key' => 'backup_retention_days', 'value' => '30', 'type' => 'integer', 'group' => 'system', 'label' => 'Backup Retention Days'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
