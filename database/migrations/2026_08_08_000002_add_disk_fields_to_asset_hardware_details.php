<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_hardware_details', function (Blueprint $table) {
            $table->unsignedInteger('disk_total_gb')->nullable()->after('storage_gb');
            $table->unsignedInteger('disk_free_gb')->nullable()->after('disk_total_gb');
        });
    }

    public function down(): void
    {
        Schema::table('asset_hardware_details', function (Blueprint $table) {
            $table->dropColumn(['disk_total_gb', 'disk_free_gb']);
        });
    }
};
