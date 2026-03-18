<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('roles')
            ->where('name', 'kepala_report_analyst')
            ->update([
                'display_name' => 'SPV Report Analyst',
                'updated_at' => now(),
            ]);

        if (Schema::hasTable('digital_signatures')) {
            DB::table('digital_signatures')
                ->where('role_name', 'kepala_report_analyst')
                ->update([
                    'role_display' => 'SPV Report Analyst',
                    'updated_at' => now(),
                ]);
        }

        if (Schema::hasTable('signature_requests')) {
            DB::table('signature_requests')
                ->where('role_name', 'kepala_report_analyst')
                ->update([
                    'role_display' => 'SPV Report Analyst',
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('roles')
            ->where('name', 'kepala_report_analyst')
            ->update([
                'display_name' => 'Kepala Report Analyst',
                'updated_at' => now(),
            ]);

        if (Schema::hasTable('digital_signatures')) {
            DB::table('digital_signatures')
                ->where('role_name', 'kepala_report_analyst')
                ->update([
                    'role_display' => 'Kepala Report Analyst',
                    'updated_at' => now(),
                ]);
        }

        if (Schema::hasTable('signature_requests')) {
            DB::table('signature_requests')
                ->where('role_name', 'kepala_report_analyst')
                ->update([
                    'role_display' => 'Kepala Report Analyst',
                    'updated_at' => now(),
                ]);
        }
    }
};
