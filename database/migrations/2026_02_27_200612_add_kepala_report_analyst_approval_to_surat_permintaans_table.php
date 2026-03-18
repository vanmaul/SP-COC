<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('surat_permintaans', function (Blueprint $table) {
            // Add new status for Report Analyst approval
            $table->foreignId('approved_by_ra')->nullable()->after('catatan_kadiv')->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at_ra')->nullable()->after('approved_by_ra');
            $table->text('catatan_ra')->nullable()->after('approved_at_ra');
        });

        // MySQL-only enum alteration (SQLite in tests does not support MODIFY COLUMN)
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE surat_permintaans MODIFY COLUMN status ENUM('draft','diajukan','revisi','disetujui_kepala_cabang','disetujui_ra','disetujui_manager','diproses_oc','selesai','ditolak','dibatalkan') DEFAULT 'draft'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat_permintaans', function (Blueprint $table) {
            $table->dropForeign(['approved_by_ra']);
            $table->dropColumn(['approved_by_ra', 'approved_at_ra', 'catatan_ra']);
        });

        // Revert enum status (MySQL only)
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE surat_permintaans MODIFY COLUMN status ENUM('draft','diajukan','revisi','disetujui_kepala_cabang','disetujui_manager','diproses_oc','selesai','ditolak','dibatalkan') DEFAULT 'draft'");
        }
    }
};
