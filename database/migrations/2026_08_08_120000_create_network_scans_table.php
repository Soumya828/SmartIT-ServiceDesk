<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::hasTable('network_scans')) {
            Schema::create('network_scans', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('range');
                $table->unsignedBigInteger('performed_by')->nullable();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('finished_at')->nullable();
                $table->integer('results_count')->default(0);
                $table->timestamps();

                $table->foreign('performed_by')->references('id')->on('users')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('network_scans');
    }
};
