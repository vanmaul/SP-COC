<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('surat_permintaans', function (Blueprint $table) {
            // Add current approval level (uuid already exists in create migration)
            $table->integer('current_approval_level')->after('status')->nullable();
        });

        Schema::table('surat_pembelians', function (Blueprint $table) {
            // Add current approval level (uuid already exists in create migration)
            $table->integer('current_approval_level')->after('status')->nullable();
        });

        Schema::table('surat_jalans', function (Blueprint $table) {
            // Add current approval level (uuid already exists in create migration)
            $table->integer('current_approval_level')->after('status')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat_permintaans', function (Blueprint $table) {
            $table->dropColumn('current_approval_level');
        });

        Schema::table('surat_pembelians', function (Blueprint $table) {
            $table->dropColumn('current_approval_level');
        });

        Schema::table('surat_jalans', function (Blueprint $table) {
            $table->dropColumn('current_approval_level');
        });
    }
};
