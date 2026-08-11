<?php

namespace Database\Seeders;

use App\Models\AutomationAction;
use App\Models\AutomationRule;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DemoAutomationSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $creator = User::first();

        $rules = [
            [
                'name' => 'Assign incident tickets to support engineers',
                'description' => 'Automatically assign new incident tickets to the support queue.',
                'event' => 'ticket.created',
                'conditions' => ['category' => 'Incident'],
                'is_active' => true,
                'actions' => [
                    ['action_type' => 'assign_ticket', 'configuration' => ['assignee_role' => 'IT Support Engineer'], 'sort_order' => 1],
                ],
            ],
            [
                'name' => 'High priority response escalation',
                'description' => 'Notify support and manager teams when a critical ticket is created.',
                'event' => 'ticket.created',
                'conditions' => ['priority' => 'Critical'],
                'is_active' => true,
                'actions' => [
                    ['action_type' => 'notify_team', 'configuration' => ['recipients' => ['IT Manager', 'IT Support Engineer'], 'message' => 'A critical ticket needs attention.'], 'sort_order' => 1],
                ],
            ],
            [
                'name' => 'Stale resolved ticket closure reminder',
                'description' => 'Add a follow-up note when a resolved ticket remains idle for several days.',
                'event' => 'ticket.updated',
                'conditions' => ['status' => 'Resolved', 'days_since_update' => 5],
                'is_active' => true,
                'actions' => [
                    ['action_type' => 'add_internal_note', 'configuration' => ['note' => 'This ticket has been in Resolved status for more than five days. Please verify before closing.'], 'sort_order' => 1],
                ],
            ],
        ];

        foreach ($rules as $rule) {
            $automationRule = AutomationRule::updateOrCreate(
                ['name' => $rule['name']],
                [
                    'description' => $rule['description'],
                    'event' => $rule['event'],
                    'conditions' => $rule['conditions'],
                    'is_active' => $rule['is_active'],
                    'created_by' => $creator?->id,
                    'updated_by' => $creator?->id,
                ]
            );

            foreach ($rule['actions'] as $action) {
                AutomationAction::updateOrCreate(
                    ['automation_rule_id' => $automationRule->id, 'action_type' => $action['action_type']],
                    [
                        'configuration' => $action['configuration'],
                        'sort_order' => $action['sort_order'],
                    ]
                );
            }
        }
    }
}
