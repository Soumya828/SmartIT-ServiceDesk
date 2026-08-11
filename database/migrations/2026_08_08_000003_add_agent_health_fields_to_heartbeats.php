<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agent_heartbeats', function (Blueprint $table) {
            $table->decimal('memory_usage', 5, 2)->nullable()->after('cpu_usage');
            $table->decimal('disk_free_percent', 5, 2)->nullable()->after('disk_free_mb');
            $table->string('antivirus_status')->nullable()->after('disk_free_percent');
        });
    }

    public function down(): void
    {
        Schema::table('agent_heartbeats', function (Blueprint $table) {
            $table->dropColumn(['memory_usage', 'disk_free_percent', 'antivirus_status']);
        });
    }
};
