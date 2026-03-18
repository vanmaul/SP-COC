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
        Schema::create('digital_signatures', function (Blueprint $table) {
            $table->id();
            // Polymorphic: signable_type = model class, signable_id = model id
            $table->morphs('signable');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role_name', 50);    // e.g. kepala_divisi, kepala_cabang, ra, manager, staff_oc
            $table->string('role_display', 100); // e.g. "Kepala Divisi" (human-readable)
            $table->string('action', 30)->default('approved'); // approved | signed
            $table->string('token', 64)->unique();
            $table->timestamp('signed_at');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('digital_signatures');
    }
};
