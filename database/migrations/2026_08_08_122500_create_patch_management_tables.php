<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patches', function (Blueprint $table) {
            $table->id();
            $table->string('patch_id')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('severity')->default('normal');
            $table->string('product')->nullable();
            $table->string('version')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamps();
        });

        Schema::create('patch_device', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patch_id')->constrained('patches')->cascadeOnDelete();
            $table->unsignedBigInteger('device_id');
            $table->string('status')->default('missing'); // missing, applied, pending
            $table->timestamp('detected_at')->nullable();
            $table->timestamp('applied_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('patch_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patch_id')->constrained('patches')->cascadeOnDelete();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->text('notes')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
        });

        Schema::create('patch_deployments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patch_id')->constrained('patches')->cascadeOnDelete();
            $table->string('status')->default('scheduled');
            $table->timestamp('scheduled_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('patch_deployment_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patch_deployment_id')->constrained('patch_deployments')->cascadeOnDelete();
            $table->unsignedBigInteger('device_id');
            $table->string('status')->default('pending');
            $table->text('last_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patch_deployment_targets');
        Schema::dropIfExists('patch_deployments');
        Schema::dropIfExists('patch_approvals');
        Schema::dropIfExists('patch_device');
        Schema::dropIfExists('patches');
    }
};
