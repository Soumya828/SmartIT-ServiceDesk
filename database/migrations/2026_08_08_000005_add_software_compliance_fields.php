<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('software_licenses', function (Blueprint $table) {
            $table->unsignedInteger('total_licenses')->nullable()->after('seats_purchased');
            $table->date('expiry_date')->nullable()->after('expires_at')->index();
            $table->string('status')->default('active')->after('expiry_date')->index();
        });

        Schema::create('restricted_software', function (Blueprint $table) {
            $table->id();
            $table->string('software_name')->unique();
            $table->string('publisher')->nullable();
            $table->text('reason')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restricted_software');
        Schema::table('software_licenses', function (Blueprint $table) {
            $table->dropColumn(['total_licenses', 'expiry_date', 'status']);
        });
    }
};
