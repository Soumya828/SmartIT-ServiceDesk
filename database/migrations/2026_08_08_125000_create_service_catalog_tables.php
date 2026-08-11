<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_catalog_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique();
            $table->string('service_type');
            $table->string('subject');
            $table->longText('description')->nullable();
            $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('priority_id')->nullable()->constrained('ticket_priorities')->nullOnDelete();
            $table->string('status', 64)->default('Pending Approval');
            $table->string('approval_status', 64)->default('Pending');
            $table->string('fulfillment_status', 64)->default('Pending');
            $table->timestamp('response_due_at')->nullable();
            $table->timestamp('resolution_due_at')->nullable();
            $table->timestamp('sla_breached_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('fulfilled_at')->nullable();
            $table->foreignId('fulfilled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('approval_notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['service_type', 'status', 'approval_status', 'fulfillment_status'], 'svc_cat_req_status_idx');
        });

        Schema::create('service_catalog_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('service_catalog_requests')->cascadeOnDelete();
            $table->foreignId('approver_id')->constrained('users')->cascadeOnDelete();
            $table->string('status')->default('Pending');
            $table->text('notes')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_catalog_approvals');
        Schema::dropIfExists('service_catalog_requests');
    }
};
