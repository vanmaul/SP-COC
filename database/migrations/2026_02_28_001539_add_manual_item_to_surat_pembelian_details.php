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
        Schema::table('surat_pembelian_details', function (Blueprint $table) {
            // Drop FK constraint so we can make barang_id nullable
            $table->dropForeign(['barang_id']);
            $table->unsignedBigInteger('barang_id')->nullable()->change();
            $table->foreign('barang_id')->references('id')->on('barangs')->onDelete('set null');

            // Manual input columns
            $table->string('kode_barang')->nullable()->after('barang_id');
            $table->string('nama_barang')->nullable()->after('kode_barang');
            $table->string('satuan')->nullable()->after('nama_barang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat_pembelian_details', function (Blueprint $table) {
            $table->dropColumn(['kode_barang', 'nama_barang', 'satuan']);
            $table->dropForeign(['barang_id']);
            $table->unsignedBigInteger('barang_id')->nullable(false)->change();
            $table->foreign('barang_id')->references('id')->on('barangs')->onDelete('restrict');
        });
    }
};
