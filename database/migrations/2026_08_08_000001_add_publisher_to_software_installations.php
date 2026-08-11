<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('software_installations', 'publisher')) {
            Schema::table('software_installations', function (Blueprint $table) {
                $table->string('publisher')->nullable()->after('software_name')->index();
            });

            // Backfill publisher from software_licenses when available
            DB::table('software_installations')
                ->leftJoin('software_licenses', 'software_installations.software_license_id', '=', 'software_licenses.id')
                ->whereNull('software_installations.publisher')
                ->update(['software_installations.publisher' => DB::raw('software_licenses.publisher')]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('software_installations', 'publisher')) {
            Schema::table('software_installations', function (Blueprint $table) {
                $table->dropIndex(['publisher']);
                $table->dropColumn('publisher');
            });
        }
    }
};
