<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('surat_permintaans', function (Blueprint $table) {
            $table->foreignId('approved_by_kepala_cabang')->nullable()->after('catatan_kadiv')->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at_kepala_cabang')->nullable()->after('approved_by_kepala_cabang');
            $table->text('catatan_kepala_cabang')->nullable()->after('approved_at_kepala_cabang');
        });

        // Add disetujui_kadiv to ENUM so Kepala Divisi approval has its own status (MySQL only)
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE surat_permintaans MODIFY COLUMN status ENUM('draft','diajukan','revisi','disetujui_kadiv','disetujui_kepala_cabang','disetujui_ra','disetujui_manager','diproses_oc','selesai','ditolak','dibatalkan') DEFAULT 'draft'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat_permintaans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('approved_by_kepala_cabang');
            $table->dropColumn(['approved_at_kepala_cabang', 'catatan_kepala_cabang']);
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE surat_permintaans MODIFY COLUMN status ENUM('draft','diajukan','revisi','disetujui_kepala_cabang','disetujui_ra','disetujui_manager','diproses_oc','selesai','ditolak','dibatalkan') DEFAULT 'draft'");
        }
    }
};
