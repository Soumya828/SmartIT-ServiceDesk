<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cis', function (Blueprint $table) {
            $table->id();
            $table->string('ci_tag')->unique();
            $table->string('name');
            $table->string('ci_type')->nullable();
            $table->foreignId('asset_id')->nullable()->constrained('assets')->nullOnDelete();
            $table->text('description')->nullable();
            $table->json('attributes')->nullable();
            $table->timestamps();
        });

        Schema::create('ci_relationships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ci_id')->constrained('cis')->cascadeOnDelete();
            $table->foreignId('related_ci_id')->constrained('cis')->cascadeOnDelete();
            $table->string('relationship_type')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['ci_id', 'related_ci_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ci_relationships');
        Schema::dropIfExists('cis');
    }
};
