<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->enum('jenis', ['atk', 'material_promosi'])
                  ->default('atk')
                  ->after('kode_barang')
                  ->comment('ATK = Alat Tulis Kantor, material_promosi = Material Promosi');
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn('jenis');
        });
    }
};
