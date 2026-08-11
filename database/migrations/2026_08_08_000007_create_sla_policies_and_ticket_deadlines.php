<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sla_policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('priority_id')->unique()->constrained('ticket_priorities')->cascadeOnDelete();
            $table->unsignedInteger('response_time_minutes');
            $table->unsignedInteger('resolution_time_minutes');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->timestamp('response_due_at')->nullable()->after('due_at')->index();
            $table->timestamp('resolution_due_at')->nullable()->after('response_due_at')->index();
            $table->timestamp('sla_breached_at')->nullable()->after('resolution_due_at')->index();
        });

        $now = now();
        $priorities = DB::table('ticket_priorities')->get();
        foreach ($priorities as $priority) {
            DB::table('sla_policies')->insertOrIgnore([
                'priority_id' => $priority->id,
                'response_time_minutes' => $priority->response_time_minutes ?? 240,
                'resolution_time_minutes' => $priority->resolution_time_minutes ?? 1440,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['response_due_at', 'resolution_due_at', 'sla_breached_at']);
        });
        Schema::dropIfExists('sla_policies');
    }
};
