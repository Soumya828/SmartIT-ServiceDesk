<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('network_scans', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('range');
            $table->foreignId('performed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->unsignedInteger('results_count')->default(0);
            $table->timestamps();
        });

        Schema::create('discovered_devices', function (Blueprint $table) {
            $table->id();
            $table->string('ip')->index();
            $table->string('mac')->nullable()->index();
            $table->string('hostname')->nullable();
            $table->string('os')->nullable();
            $table->foreignId('asset_id')->nullable()->constrained('assets')->nullOnDelete();
            $table->foreignId('network_scan_id')->nullable()->constrained('network_scans')->nullOnDelete();
            $table->timestamp('discovered_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->unique(['ip']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discovered_devices');
        Schema::dropIfExists('network_scans');
    }
};
