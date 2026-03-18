<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_jalans', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('nomor_sj')->unique();
            $table->date('tanggal');
            $table->foreignId('surat_permintaan_id')->constrained('surat_permintaans')->onDelete('restrict');
            $table->foreignId('cabang_id')->constrained('cabangs')->onDelete('restrict');
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            
            // Informasi Pengiriman
            $table->string('pengirim_nama');
            $table->string('pengirim_jabatan')->nullable();
            $table->string('penerima_nama');
            $table->string('penerima_jabatan')->nullable();
            $table->text('alamat_tujuan');
            $table->string('kendaraan')->nullable();
            $table->string('no_polisi')->nullable();
            $table->string('supir')->nullable();
            
            // QR Code untuk validasi
            $table->string('qr_code')->unique();
            
            // Tanda Tangan Digital
            $table->foreignId('signed_by_oc')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('signed_at_oc')->nullable();
            
            $table->foreignId('signed_by_manager')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('signed_at_manager')->nullable();
            
            $table->foreignId('signed_by_penerima')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('signed_at_penerima')->nullable();
            $table->text('catatan_penerima')->nullable();
            
            $table->enum('status', ['draft', 'dikirim', 'diterima', 'selesai'])->default('draft');
            $table->text('catatan')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('nomor_sj');
            $table->index('surat_permintaan_id');
            $table->index('cabang_id');
            $table->index('qr_code');
            $table->index('status');
        });

        Schema::create('surat_jalan_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_jalan_id')->constrained('surat_jalans')->onDelete('cascade');
            $table->foreignId('barang_id')->constrained('barangs')->onDelete('restrict');
            $table->integer('qty');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            $table->index('surat_jalan_id');
            $table->index('barang_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_jalan_details');
        Schema::dropIfExists('surat_jalans');
    }
};
