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
        Schema::table('surat_jalans', function (Blueprint $table) {
            // Update status enum untuk include status approval
            if (Schema::getConnection()->getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE surat_jalans MODIFY COLUMN status ENUM('draft', 'menunggu_approval', 'disetujui_manager', 'dikirim', 'diterima', 'selesai', 'ditolak') DEFAULT 'draft'");
            }
            
            // Add approval fields
            $table->foreignId('approved_by_manager')->nullable()->after('signed_at_penerima')->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at_manager')->nullable()->after('approved_by_manager');
            $table->text('catatan_approval_manager')->nullable()->after('approved_at_manager');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat_jalans', function (Blueprint $table) {
            $table->dropForeign(['approved_by_manager']);
            $table->dropColumn(['approved_by_manager', 'approved_at_manager', 'catatan_approval_manager']);
            
            if (Schema::getConnection()->getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE surat_jalans MODIFY COLUMN status ENUM('draft', 'dikirim', 'diterima', 'selesai') DEFAULT 'draft'");
            }
        });
    }
};
