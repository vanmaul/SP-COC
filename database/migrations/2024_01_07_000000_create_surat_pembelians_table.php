<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_pembelians', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('nomor_spb')->unique();
            $table->date('tanggal');
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->enum('status', ['draft', 'diajukan', 'disetujui', 'ditolak', 'selesai'])->default('draft');
            
            // Supplier Info
            $table->string('supplier_nama')->nullable();
            $table->text('supplier_alamat')->nullable();
            $table->string('supplier_telepon')->nullable();
            
            $table->text('keperluan')->nullable();
            $table->date('tanggal_dibutuhkan')->nullable();
            $table->decimal('total_estimasi', 15, 2)->default(0);
            
            // Approval
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->text('catatan_approval')->nullable();
            
            // Rejection
            $table->foreignId('rejected_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('rejected_at')->nullable();
            $table->text('alasan_penolakan')->nullable();
            
            // Purchase Order Info
            $table->string('no_po')->nullable();
            $table->date('tanggal_po')->nullable();
            
            // Penerimaan Barang
            $table->foreignId('received_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('received_at')->nullable();
            $table->text('catatan_penerimaan')->nullable();
            
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('nomor_spb');
            $table->index('created_by');
            $table->index('status');
            $table->index('tanggal');
        });

        Schema::create('surat_pembelian_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_pembelian_id')->constrained('surat_pembelians')->onDelete('cascade');
            $table->foreignId('barang_id')->constrained('barangs')->onDelete('restrict');
            $table->integer('qty');
            $table->decimal('harga_estimasi', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->integer('qty_diterima')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            $table->index('surat_pembelian_id');
            $table->index('barang_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_pembelian_details');
        Schema::dropIfExists('surat_pembelians');
    }
};
