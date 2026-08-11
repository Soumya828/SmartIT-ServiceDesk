<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('software_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('version')->nullable();
            $table->string('file_path')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('deployment_policies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('rules')->nullable();
            $table->boolean('require_approval')->default(true);
            $table->timestamps();
        });

        Schema::create('deployments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('software_package_id')->constrained('software_packages')->cascadeOnDelete();
            $table->foreignId('policy_id')->nullable()->constrained('deployment_policies')->nullOnDelete();
            $table->string('status')->default('scheduled');
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('deployment_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deployment_id')->constrained('deployments')->cascadeOnDelete();
            $table->string('target_type')->default('agent'); // agent, group, tag
            $table->unsignedBigInteger('target_id')->nullable();
            $table->string('status')->default('pending');
            $table->text('last_message')->nullable();
            $table->timestamps();
        });

        Schema::create('deployment_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deployment_target_id')->constrained('deployment_targets')->cascadeOnDelete();
            $table->string('status');
            $table->text('message')->nullable();
            $table->timestamp('reported_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deployment_statuses');
        Schema::dropIfExists('deployment_targets');
        Schema::dropIfExists('deployments');
        Schema::dropIfExists('deployment_policies');
        Schema::dropIfExists('software_packages');
    }
};
