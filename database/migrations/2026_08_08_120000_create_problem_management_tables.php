<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('problems', function (Blueprint $table) {
            $table->id();
            $table->string('problem_number')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('impact')->nullable();
            $table->string('status')->default('open');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('detected_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->text('resolution_summary')->nullable();
            $table->timestamps();
        });

        Schema::create('root_causes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('problem_id')->constrained('problems')->cascadeOnDelete();
            $table->string('cause')->nullable();
            $table->text('analysis')->nullable();
            $table->timestamps();
        });

        Schema::create('known_errors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('problem_id')->nullable()->constrained('problems')->nullOnDelete();
            $table->string('error_code')->nullable();
            $table->text('description')->nullable();
            $table->text('workaround')->nullable();
            $table->timestamps();
        });

        Schema::create('problem_incident', function (Blueprint $table) {
            $table->id();
            $table->foreignId('problem_id')->constrained('problems')->cascadeOnDelete();
            $table->unsignedBigInteger('incident_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('problem_incident');
        Schema::dropIfExists('known_errors');
        Schema::dropIfExists('root_causes');
        Schema::dropIfExists('problems');
    }
};
