<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('automation_key')->nullable()->index()->after('ticket_number');
        });

        $now = now();
        $rules = [
            ['name' => 'Low disk space', 'event' => 'low_disk', 'description' => 'Create a hardware ticket when an endpoint has less than 10% free disk space.', 'priority' => 'High', 'category' => 'Hardware', 'subject' => 'Low Disk Space Detected on {hostname}'],
            ['name' => 'Antivirus disabled', 'event' => 'security', 'description' => 'Create a security ticket when endpoint antivirus protection is disabled.', 'priority' => 'Urgent', 'category' => 'Security', 'subject' => 'Antivirus Disabled on {hostname}'],
            ['name' => 'Agent offline', 'event' => 'agent_offline', 'description' => 'Create an endpoint support ticket after 24 hours without a heartbeat.', 'priority' => 'High', 'category' => 'Hardware', 'subject' => 'Agent Offline for More Than 24 Hours: {hostname}'],
            ['name' => 'Unauthorized software', 'event' => 'unauthorized_software', 'description' => 'Create a compliance ticket when unauthorized software is detected.', 'priority' => 'High', 'category' => 'Security', 'subject' => 'Unauthorized Software Detected on {hostname}'],
            ['name' => 'Warranty expiring', 'event' => 'warranty_expiring', 'description' => 'Create an asset lifecycle ticket when warranty expires within 30 days.', 'priority' => 'Medium', 'category' => 'Hardware', 'subject' => 'Warranty Expiring Soon for {hostname}'],
        ];

        foreach ($rules as $rule) {
            $ruleId = DB::table('automation_rules')->insertGetId([
                'name' => $rule['name'],
                'description' => $rule['description'],
                'event' => $rule['event'],
                'conditions' => json_encode(['event' => $rule['event']]),
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('automation_actions')->insert([
                'automation_rule_id' => $ruleId,
                'action_type' => 'create_ticket',
                'configuration' => json_encode(['priority' => $rule['priority'], 'category' => $rule['category'], 'subject' => $rule['subject']]),
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn('automation_key');
        });
    }
};
