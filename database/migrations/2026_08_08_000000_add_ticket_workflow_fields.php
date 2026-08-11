<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('source')->default('portal')->after('description');
            $table->string('impact')->default('medium')->after('source');
            $table->string('urgency')->default('medium')->after('impact');
            $table->timestamp('due_at')->nullable()->after('urgency')->index();
            $table->text('resolution_note')->nullable()->after('closed_at');
        });

        $now = now();
        DB::table('ticket_statuses')->insertOrIgnore([
            ['name' => 'Open', 'color' => '#5d83c4', 'is_closed' => false, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'In Progress', 'color' => '#0f9f98', 'is_closed' => false, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Pending', 'color' => '#e8a23a', 'is_closed' => false, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Resolved', 'color' => '#6f9f78', 'is_closed' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Closed', 'color' => '#718096', 'is_closed' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
        DB::table('ticket_priorities')->insertOrIgnore([
            ['name' => 'Low', 'level' => 1, 'response_time_minutes' => 480, 'resolution_time_minutes' => 2880, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Medium', 'level' => 2, 'response_time_minutes' => 240, 'resolution_time_minutes' => 1440, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'High', 'level' => 3, 'response_time_minutes' => 60, 'resolution_time_minutes' => 480, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Urgent', 'level' => 4, 'response_time_minutes' => 15, 'resolution_time_minutes' => 120, 'created_at' => $now, 'updated_at' => $now],
        ]);
        DB::table('ticket_categories')->insertOrIgnore(collect(['Hardware', 'Software', 'Network', 'Email', 'Microsoft 365', 'Security', 'Access Request', 'Service Request'])->map(fn ($name) => ['name' => $name, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now])->all());
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['source', 'impact', 'urgency', 'due_at', 'resolution_note']);
        });
    }
};
