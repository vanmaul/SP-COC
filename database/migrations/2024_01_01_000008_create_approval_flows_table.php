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
        Schema::create('approval_flows', function (Blueprint $table) {
            $table->id();
            $table->string('module_name', 50); // surat_permintaan, surat_pembelian, surat_jalan
            $table->string('module_label', 100); // Display name
            $table->integer('level_order'); // 1, 2, 3, dst
            $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_optional')->default(false); // Level approval opsional
            $table->integer('sla_hours')->nullable(); // Target waktu approval (jam)
            $table->text('description')->nullable();
            $table->timestamps();

            // Unique constraint: module + level_order harus unik jika active
            $table->unique(['module_name', 'level_order', 'is_active'], 'unique_active_flow');
            
            // Index untuk query performance
            $table->index(['module_name', 'is_active']);
            $table->index('level_order');
        });

        Schema::create('approval_histories', function (Blueprint $table) {
            $table->id();
            $table->uuid('transaction_uuid'); // UUID dari transaksi (SP, Surat Pembelian, dll)
            $table->string('module_name', 50); // surat_permintaan, surat_pembelian
            $table->foreignId('approval_flow_id')->constrained('approval_flows')->onDelete('cascade');
            $table->integer('level_order'); // Level approval saat ini
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
            $table->enum('status', ['pending', 'approved', 'rejected', 'revision'])->default('pending');
            $table->text('note')->nullable(); // Catatan approval/rejection
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamps();

            // Index
            $table->index(['transaction_uuid', 'module_name']);
            $table->index(['status', 'level_order']);
            $table->index('approved_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_histories');
        Schema::dropIfExists('approval_flows');
    }
};
