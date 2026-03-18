<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_jalans', function (Blueprint $table) {
            // Drop FK constraint first, then re-add as nullable
            $table->dropForeign(['surat_permintaan_id']);
            $table->foreignId('surat_permintaan_id')
                  ->nullable()
                  ->change();
            $table->foreign('surat_permintaan_id')
                  ->references('id')
                  ->on('surat_permintaans')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('surat_jalans', function (Blueprint $table) {
            $table->dropForeign(['surat_permintaan_id']);
            $table->foreignId('surat_permintaan_id')
                  ->nullable(false)
                  ->change();
            $table->foreign('surat_permintaan_id')
                  ->references('id')
                  ->on('surat_permintaans')
                  ->onDelete('restrict');
        });
    }
};
