<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->uuid('agent_uuid')->unique();
            $table->foreignId('asset_id')->nullable()->constrained()->nullOnDelete();
            $table->string('hostname')->index();
            $table->string('version')->nullable();
            $table->string('platform')->nullable();
            $table->string('status')->default('offline')->index();
            $table->timestamp('last_seen_at')->nullable()->index();
            $table->string('api_token_hash')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('agent_heartbeats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained()->cascadeOnDelete();
            $table->timestamp('recorded_at')->index();
            $table->string('ip_address', 45)->nullable();
            $table->decimal('cpu_usage', 5, 2)->nullable();
            $table->unsignedInteger('memory_used_mb')->nullable();
            $table->unsignedInteger('disk_free_mb')->nullable();
            $table->timestamps();
        });

        Schema::create('agent_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained()->cascadeOnDelete();
            $table->string('type')->index();
            $table->string('severity')->default('warning')->index();
            $table->string('title');
            $table->text('message')->nullable();
            $table->timestamp('occurred_at')->index();
            $table->timestamp('resolved_at')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_alerts');
        Schema::dropIfExists('agent_heartbeats');
        Schema::dropIfExists('agents');
    }
};
