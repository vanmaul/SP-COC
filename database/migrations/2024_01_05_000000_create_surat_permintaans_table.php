<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_permintaans', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('nomor_sp')->unique();
            $table->date('tanggal');
            $table->foreignId('cabang_id')->constrained('cabangs')->onDelete('restrict');
            $table->foreignId('divisi_id')->constrained('divisis')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict'); // Pembuat
            $table->enum('status', [
                'draft',
                'diajukan',
                'revisi',
                'disetujui_kepala_cabang',
                'disetujui_ra',
                'disetujui_manager',
                'diproses_oc',
                'selesai',
                'ditolak',
                'dibatalkan'
            ])->default('draft');
            $table->text('keperluan')->nullable();
            $table->text('catatan')->nullable();
            $table->date('tanggal_dibutuhkan')->nullable();
            
            // Approval workflow
            $table->foreignId('approved_by_kadiv')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at_kadiv')->nullable();
            $table->text('catatan_kadiv')->nullable();
            
            $table->foreignId('approved_by_manager')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at_manager')->nullable();
            $table->text('catatan_manager')->nullable();
            
            $table->foreignId('processed_by_oc')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('processed_at_oc')->nullable();
            
            // Revisi tracking
            $table->foreignId('revised_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('revised_at')->nullable();
            $table->text('catatan_revisi')->nullable();
            
            // Rejection
            $table->foreignId('rejected_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('rejected_at')->nullable();
            $table->text('alasan_penolakan')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('nomor_sp');
            $table->index('cabang_id');
            $table->index('divisi_id');
            $table->index('user_id');
            $table->index('status');
            $table->index('tanggal');
        });

        Schema::create('surat_permintaan_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_permintaan_id')->constrained('surat_permintaans')->onDelete('cascade');
            $table->foreignId('barang_id')->constrained('barangs')->onDelete('restrict');
            $table->integer('qty_diminta');
            $table->integer('qty_disetujui')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            $table->index('surat_permintaan_id');
            $table->index('barang_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_permintaan_details');
        Schema::dropIfExists('surat_permintaans');
    }
};
