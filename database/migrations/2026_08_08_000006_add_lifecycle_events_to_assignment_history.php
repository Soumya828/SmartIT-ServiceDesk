<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_assignment_histories', function (Blueprint $table) {
            $table->string('event_type')->default('assigned')->after('asset_id');
            $table->foreignId('transferred_to')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('asset_assignment_histories', function (Blueprint $table) {
            $table->dropForeign(['transferred_to']);
            $table->dropColumn(['event_type', 'transferred_to']);
        });
    }
};
