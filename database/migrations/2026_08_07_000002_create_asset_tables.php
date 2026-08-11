<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('asset_tag')->unique();
            $table->string('name');
            $table->string('asset_type')->index();
            $table->string('serial_number')->nullable()->unique();
            $table->string('hostname')->nullable()->index();
            $table->string('status')->default('in_stock')->index();
            $table->string('manufacturer')->nullable();
            $table->string('model')->nullable();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->date('purchased_at')->nullable();
            $table->date('retired_at')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('asset_hardware_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('cpu')->nullable();
            $table->unsignedInteger('ram_mb')->nullable();
            $table->unsignedInteger('storage_gb')->nullable();
            $table->string('operating_system')->nullable();
            $table->string('bios_version')->nullable();
            $table->json('specifications')->nullable();
            $table->timestamps();
        });

        Schema::create('asset_software_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->string('software_name');
            $table->string('version')->nullable();
            $table->string('publisher')->nullable();
            $table->dateTime('installed_at')->nullable();
            $table->timestamps();
            $table->index(['asset_id', 'software_name']);
        });

        Schema::create('asset_network_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->string('mac_address')->nullable()->index();
            $table->string('ip_address')->nullable()->index();
            $table->string('network_name')->nullable();
            $table->string('subnet')->nullable();
            $table->string('gateway')->nullable();
            $table->timestamps();
        });

        Schema::create('asset_assignment_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('assigned_at');
            $table->timestamp('returned_at')->nullable();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('asset_change_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('field');
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->timestamps();
        });

        Schema::create('warranty_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->string('provider')->nullable();
            $table->string('warranty_number')->nullable();
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable()->index();
            $table->text('coverage_details')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warranty_records');
        Schema::dropIfExists('asset_change_logs');
        Schema::dropIfExists('asset_assignment_histories');
        Schema::dropIfExists('asset_network_details');
        Schema::dropIfExists('asset_software_details');
        Schema::dropIfExists('asset_hardware_details');
        Schema::dropIfExists('assets');
    }
};
