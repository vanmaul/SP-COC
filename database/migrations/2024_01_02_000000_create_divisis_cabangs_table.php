<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('divisis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_divisi')->unique();
            $table->string('nama_divisi');
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('cabangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_cabang')->unique();
            $table->string('nama_cabang');
            $table->foreignId('divisi_id')->constrained('divisis')->onDelete('restrict');
            $table->text('alamat');
            $table->string('kota');
            $table->string('provinsi');
            $table->string('kode_pos')->nullable();
            $table->string('telepon')->nullable();
            $table->string('email')->nullable();
            $table->string('pic_name')->nullable();
            $table->string('pic_phone')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('divisi_id');
        });

        // Add cabang_id to users table
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('cabang_id')->nullable()->after('name')->constrained('cabangs')->onDelete('set null');
            $table->foreignId('divisi_id')->nullable()->after('cabang_id')->constrained('divisis')->onDelete('set null');
            
            $table->index('cabang_id');
            $table->index('divisi_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['cabang_id']);
            $table->dropForeign(['divisi_id']);
            $table->dropColumn(['cabang_id', 'divisi_id']);
        });
        
        Schema::dropIfExists('cabangs');
        Schema::dropIfExists('divisis');
    }
};
