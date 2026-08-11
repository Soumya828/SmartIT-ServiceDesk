<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('os_name')->nullable()->after('model');
            $table->string('os_version')->nullable()->after('os_name');
            $table->foreignId('assigned_user_id')->nullable()->after('assigned_to')->constrained('users')->nullOnDelete();
            $table->date('purchase_date')->nullable()->after('purchased_at');
            $table->date('warranty_expiry_date')->nullable()->after('purchase_date')->index();
            $table->timestamp('last_seen_at')->nullable()->after('warranty_expiry_date')->index();
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropForeign(['assigned_user_id']);
            $table->dropColumn(['os_name', 'os_version', 'assigned_user_id', 'purchase_date', 'warranty_expiry_date', 'last_seen_at']);
        });
    }
};
