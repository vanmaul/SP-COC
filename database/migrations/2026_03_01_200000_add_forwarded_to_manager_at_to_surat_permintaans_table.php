<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_permintaans', function (Blueprint $table) {
            $table->timestamp('forwarded_to_manager_at')->nullable()->after('approved_at_ra');
        });
    }

    public function down(): void
    {
        Schema::table('surat_permintaans', function (Blueprint $table) {
            $table->dropColumn('forwarded_to_manager_at');
        });
    }
};
