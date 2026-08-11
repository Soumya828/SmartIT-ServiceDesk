<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\Asset;
use App\Models\AssetSoftwareDetail;
use App\Models\Department;
use App\Models\Location;
use App\Models\SoftwareInstallation;
use App\Models\SoftwareLicense;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\TicketCategory;
use App\Models\TicketPriority;
use App\Models\TicketStatus;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoSampleDataSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $departments = Department::pluck('id', 'code');
        $locations = Location::pluck('id', 'code');

        $admin = User::firstWhere('email', 'admin@example.com');
        if ($admin) {
            $admin->update(['department_id' => $departments['ITOPS'] ?? null, 'location_id' => $locations['HQ'] ?? null]);
            $admin->assignRole('Super Admin');
        }

        $users = collect([
            ['name' => 'Rita Patel', 'email' => 'itmanager@example.com', 'role' => 'IT Manager', 'employee_number' => 'ITM-001', 'department_code' => 'ITOPS', 'location_code' => 'HQ'],
            ['name' => 'Samir Khan', 'email' => 'support1@example.com', 'role' => 'IT Support Engineer', 'employee_number' => 'ITS-101', 'department_code' => 'DTECH', 'location_code' => 'REMOTE'],
            ['name' => 'Janelle Park', 'email' => 'support2@example.com', 'role' => 'IT Support Engineer', 'employee_number' => 'ITS-102', 'department_code' => 'DTECH', 'location_code' => 'HQ'],
            ['name' => 'Marcus Lee', 'email' => 'assetmanager@example.com', 'role' => 'Asset Manager', 'employee_number' => 'ASM-001', 'department_code' => 'INFRA', 'location_code' => 'DC01'],
            ['name' => 'Erin Brooks', 'email' => 'employee1@example.com', 'role' => 'End User', 'employee_number' => 'EMP-210', 'department_code' => 'FIN', 'location_code' => 'HQ'],
            ['name' => 'Noah Simmons', 'email' => 'employee2@example.com', 'role' => 'End User', 'employee_number' => 'EMP-211', 'department_code' => 'SEC', 'location_code' => 'REMOTE'],
            ['name' => 'Lena Morris', 'email' => 'employee3@example.com', 'role' => 'End User', 'employee_number' => 'EMP-212', 'department_code' => 'HR', 'location_code' => 'WH01'],
        ])->map(function (array $userData) use ($departments, $locations) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => bcrypt('password'),
                    'department_id' => $departments[$userData['department_code']] ?? null,
                    'location_id' => $locations[$userData['location_code']] ?? null,
                    'employee_number' => $userData['employee_number'],
                    'phone' => '555-' . rand(100, 999) . rand(1000, 9999),
                ]
            );

            $user->assignRole($userData['role']);
            return $user;
        });

        $supportEngineers = $users->where('email', 'support1@example.com')->merge($users->where('email', 'support2@example.com'));
        $endUsers = $users->whereIn('email', ['employee1@example.com', 'employee2@example.com', 'employee3@example.com']);
        $managers = $users->where('email', 'itmanager@example.com');

        $assetPayloads = [
            ['asset_tag' => 'IT-1001', 'name' => 'Executive Laptop', 'asset_type' => 'Laptop', 'serial_number' => 'LTP-8201', 'hostname' => 'hq-lap-01', 'status' => 'assigned', 'manufacturer' => 'Dell', 'model' => 'Latitude 7440', 'department_code' => 'DTECH', 'location_code' => 'HQ', 'assigned_to_email' => 'employee1@example.com', 'purchased_at' => now()->subYears(1), 'warranty_expiry_date' => now()->addMonths(12)],
            ['asset_tag' => 'IT-1002', 'name' => 'Desktop Workstation', 'asset_type' => 'Desktop', 'serial_number' => 'DST-5567', 'hostname' => 'hq-desk-04', 'status' => 'in_stock', 'manufacturer' => 'HP', 'model' => 'EliteDesk 800', 'department_code' => 'ITOPS', 'location_code' => 'HQ', 'assigned_to_email' => null, 'purchased_at' => now()->subYears(2), 'warranty_expiry_date' => now()->subMonths(2)],
            ['asset_tag' => 'IT-1003', 'name' => 'File Server', 'asset_type' => 'Server', 'serial_number' => 'SRV-9102', 'hostname' => 'dc-file-01', 'status' => 'in_service', 'manufacturer' => 'Lenovo', 'model' => 'ThinkSystem SR650', 'department_code' => 'INFRA', 'location_code' => 'DC01', 'assigned_to_email' => 'assetmanager@example.com', 'purchased_at' => now()->subYears(3), 'warranty_expiry_date' => now()->addMonths(18)],
            ['asset_tag' => 'IT-1004', 'name' => 'Network Switch', 'asset_type' => 'Network Gear', 'serial_number' => 'NET-3003', 'hostname' => 'dc-switch-01', 'status' => 'in_service', 'manufacturer' => 'Cisco', 'model' => 'Catalyst 9300', 'department_code' => 'INFRA', 'location_code' => 'DC01', 'assigned_to_email' => null, 'purchased_at' => now()->subYears(2), 'warranty_expiry_date' => now()->addMonths(24)],
            ['asset_tag' => 'IT-1005', 'name' => 'Mobile Phone', 'asset_type' => 'Mobile Device', 'serial_number' => 'MOB-1224', 'hostname' => 'mb-employee1', 'status' => 'assigned', 'manufacturer' => 'Apple', 'model' => 'iPhone 15', 'department_code' => 'FIN', 'location_code' => 'HQ', 'assigned_to_email' => 'employee2@example.com', 'purchased_at' => now()->subMonths(4), 'warranty_expiry_date' => now()->addMonths(20)],
            ['asset_tag' => 'IT-1006', 'name' => 'Laser Printer', 'asset_type' => 'Printer', 'serial_number' => 'PRT-7723', 'hostname' => 'hq-prn-02', 'status' => 'in_service', 'manufacturer' => 'Brother', 'model' => 'HL-L8360CDW', 'department_code' => 'ITOPS', 'location_code' => 'HQ', 'assigned_to_email' => null, 'purchased_at' => now()->subYears(1), 'warranty_expiry_date' => now()->addMonths(11)],
            ['asset_tag' => 'IT-1007', 'name' => 'Meeting Room PC', 'asset_type' => 'Desktop', 'serial_number' => 'DST-8099', 'hostname' => 'hq-meet-01', 'status' => 'assigned', 'manufacturer' => 'Dell', 'model' => 'OptiPlex 7080', 'department_code' => 'SEC', 'location_code' => 'REMOTE', 'assigned_to_email' => 'employee3@example.com', 'purchased_at' => now()->subYears(2), 'warranty_expiry_date' => now()->addMonths(6)],
            ['asset_tag' => 'IT-1008', 'name' => 'Backup Appliance', 'asset_type' => 'Server', 'serial_number' => 'SRV-4211', 'hostname' => 'dc-bkup-01', 'status' => 'in_service', 'manufacturer' => 'HPE', 'model' => 'ProLiant DL380', 'department_code' => 'INFRA', 'location_code' => 'DC01', 'assigned_to_email' => null, 'purchased_at' => now()->subYears(4), 'warranty_expiry_date' => now()->subMonths(3)],
            ['asset_tag' => 'IT-1009', 'name' => 'Barcode Scanner', 'asset_type' => 'Scanner', 'serial_number' => 'SCN-6580', 'hostname' => 'wh-scan-01', 'status' => 'assigned', 'manufacturer' => 'Zebra', 'model' => 'DS2208', 'department_code' => 'HR', 'location_code' => 'WH01', 'assigned_to_email' => null, 'purchased_at' => now()->subMonths(18), 'warranty_expiry_date' => now()->addMonths(6)],
            ['asset_tag' => 'IT-1010', 'name' => 'Virtual Workstation', 'asset_type' => 'Virtual Machine', 'serial_number' => 'VM-0031', 'hostname' => 'vm-support-01', 'status' => 'in_service', 'manufacturer' => 'VMware', 'model' => 'VMware Workstation', 'department_code' => 'DTECH', 'location_code' => 'DC01', 'assigned_to_email' => 'support1@example.com', 'purchased_at' => now()->subYears(1), 'warranty_expiry_date' => now()->addMonths(12)],
        ];

        $assets = collect($assetPayloads)->map(function (array $payload) use ($departments, $locations, $users, $admin) {
            $assignedTo = $payload['assigned_to_email'] ? User::firstWhere('email', $payload['assigned_to_email']) : null;

            $asset = Asset::updateOrCreate([
                'asset_tag' => $payload['asset_tag'],
            ], [
                'name' => $payload['name'],
                'asset_type' => $payload['asset_type'],
                'serial_number' => $payload['serial_number'],
                'hostname' => $payload['hostname'],
                'status' => $payload['status'],
                'manufacturer' => $payload['manufacturer'],
                'model' => $payload['model'],
                'department_id' => $departments[$payload['department_code']] ?? null,
                'location_id' => $locations[$payload['location_code']] ?? null,
                'assigned_to' => $assignedTo?->id,
                'purchased_at' => $payload['purchased_at'],
                'warranty_expiry_date' => $payload['warranty_expiry_date'],
                'notes' => 'Created for demo seed data.',
                'created_by' => $admin?->id,
                'updated_by' => $admin?->id,
            ]);

            $asset->hardwareDetail()->updateOrCreate(['asset_id' => $asset->id], [
                'cpu' => match ($payload['asset_type']) {
                    'Laptop' => 'Intel Core i7-1265U',
                    'Desktop' => 'Intel Core i5-11400',
                    'Server' => 'Intel Xeon Silver 4310',
                    'Network Gear' => 'ARM Cortex-A72',
                    'Printer' => 'Embedded Controller',
                    'Mobile Device' => 'Apple A16 Bionic',
                    'Scanner' => 'Embedded Controller',
                    'Virtual Machine' => 'Intel Xeon E-2288G',
                    default => 'Intel Core i5',
                },
                'ram_mb' => match ($payload['asset_type']) {
                    'Laptop' => 16384,
                    'Desktop' => 16384,
                    'Server' => 65536,
                    'Network Gear' => 2048,
                    'Printer' => 512,
                    'Mobile Device' => 8192,
                    'Scanner' => 1024,
                    'Virtual Machine' => 16384,
                    default => 8192,
                },
                'storage_gb' => match ($payload['asset_type']) {
                    'Laptop', 'Desktop' => 512,
                    'Server' => 2048,
                    'Network Gear' => 32,
                    'Printer' => 8,
                    'Mobile Device' => 256,
                    'Scanner' => 16,
                    'Virtual Machine' => 512,
                    default => 256,
                },
                'operating_system' => match ($payload['asset_type']) {
                    'Laptop', 'Desktop', 'Virtual Machine' => 'Windows 11 Pro',
                    'Server' => 'Ubuntu Server 24.04',
                    'Network Gear' => 'Cisco IOS XE',
                    'Printer' => 'Brother Embedded OS',
                    'Mobile Device' => 'iOS 18',
                    'Scanner' => 'Embedded Linux',
                    default => 'Windows 11 Pro',
                },
                'bios_version' => '1.0.0',
                'specifications' => ['asset_type' => $payload['asset_type']],
            ]);

            $asset->networkDetails()->updateOrCreate([
                'asset_id' => $asset->id,
                'network_name' => 'CorpNet',
            ], [
                'mac_address' => strtoupper(Str::random(2)) . ':' . strtoupper(Str::random(2)) . ':' . strtoupper(Str::random(2)) . ':00:11:22',
                'ip_address' => '10.0.' . rand(0, 255) . '.' . rand(10, 250),
                'network_name' => 'CorpNet',
                'subnet' => '255.255.255.0',
                'gateway' => '10.0.0.1',
            ]);

            $asset->warrantyRecords()->updateOrCreate([
                'asset_id' => $asset->id,
                'provider' => 'Manufacturer Warranty',
            ], [
                'provider' => 'Manufacturer Warranty',
                'warranty_number' => strtoupper(Str::random(10)),
                'starts_at' => now()->subYears(1)->toDateString(),
                'ends_at' => $payload['warranty_expiry_date']->toDateString(),
                'coverage_details' => 'Standard hardware warranty coverage.',
            ]);

            $asset->softwareDetails()->updateOrCreate(['software_name' => 'Microsoft 365'], [
                'version' => '2024',
                'publisher' => 'Microsoft',
                'installed_at' => now()->subMonths(5),
            ]);

            return $asset;
        });

        $agentAssets = $assets->take(5);
        foreach ($agentAssets as $index => $asset) {
            Agent::updateOrCreate(
                ['hostname' => sprintf('agent-%02d', $index + 1)],
                [
                    'agent_uuid' => Str::uuid(),
                    'asset_id' => $asset->id,
                    'hostname' => sprintf('agent-%02d', $index + 1),
                    'version' => '3.1.0',
                    'platform' => match ($asset->asset_type) {
                        'Mobile Device' => 'iOS',
                        'Server', 'Virtual Machine' => 'Linux',
                        default => 'Windows',
                    },
                    'status' => $index < 4 ? 'online' : 'offline',
                    'last_seen_at' => now()->subHours($index * 6),
                    'metadata' => ['deployed_by' => 'demo-seeder'],
                ]
            );
        }

        $categories = TicketCategory::all();
        $priorities = TicketPriority::all();
        $statuses = TicketStatus::all();

        $ticketPayloads = [
            ['subject' => 'Unable to connect to corporate VPN', 'description' => 'VPN client fails to establish a tunnel from remote office.', 'requester_email' => 'employee1@example.com', 'assigned_email' => 'support1@example.com', 'category' => 'Access Request', 'priority' => 'High', 'status' => 'In Progress', 'asset_tag' => 'IT-1005', 'department_code' => 'FIN', 'created_by' => $admin?->id],
            ['subject' => 'Primary file server disk warning', 'description' => 'Server is reporting degraded RAID health on the primary share.', 'requester_email' => 'assetmanager@example.com', 'assigned_email' => 'support2@example.com', 'category' => 'Hardware Failure', 'priority' => 'Critical', 'status' => 'New', 'asset_tag' => 'IT-1003', 'department_code' => 'INFRA', 'created_by' => $admin?->id],
            ['subject' => 'Software license renewal reminder', 'description' => 'Adobe Creative Cloud license expires soon and needs renewal.', 'requester_email' => 'itmanager@example.com', 'assigned_email' => 'support1@example.com', 'category' => 'Service Request', 'priority' => 'Medium', 'status' => 'In Progress', 'asset_tag' => 'IT-1002', 'department_code' => 'ITOPS', 'created_by' => $admin?->id],
            ['subject' => 'Printer not responding in Boardroom', 'description' => 'The boardroom printer refuses new jobs and shows offline.', 'requester_email' => 'employee3@example.com', 'assigned_email' => 'support2@example.com', 'category' => 'Hardware Failure', 'priority' => 'Medium', 'status' => 'In Progress', 'asset_tag' => 'IT-1006', 'department_code' => 'SEC', 'created_by' => $admin?->id],
            ['subject' => 'New user account request', 'description' => 'Please provision a new account for the new contractor in Finance.', 'requester_email' => 'employee2@example.com', 'assigned_email' => 'itmanager@example.com', 'category' => 'Access Request', 'priority' => 'Low', 'status' => 'New', 'asset_tag' => null, 'department_code' => 'FIN', 'created_by' => $admin?->id],
            ['subject' => 'Slow performance on support workstation', 'description' => 'Workstation is sluggish when opening help desk applications.', 'requester_email' => 'support1@example.com', 'assigned_email' => 'support2@example.com', 'category' => 'Incident', 'priority' => 'High', 'status' => 'Resolved', 'asset_tag' => 'IT-1010', 'department_code' => 'DTECH', 'created_by' => $admin?->id],
            ['subject' => 'Email attachments blocked by policies', 'description' => 'Users cannot send attachments larger than 5MB from their Outlook clients.', 'requester_email' => 'employee1@example.com', 'assigned_email' => 'support1@example.com', 'category' => 'Software Issue', 'priority' => 'Medium', 'status' => 'In Progress', 'asset_tag' => 'IT-1002', 'department_code' => 'FIN', 'created_by' => $admin?->id],
            ['subject' => 'Mobile device registration issue', 'description' => 'New company mobile phone will not enroll in MDM.', 'requester_email' => 'employee2@example.com', 'assigned_email' => 'support2@example.com', 'category' => 'Service Request', 'priority' => 'High', 'status' => 'New', 'asset_tag' => 'IT-1005', 'department_code' => 'SEC', 'created_by' => $admin?->id],
            ['subject' => 'Unable to print from finance laptop', 'description' => 'Finance team cannot print from the new laptop.', 'requester_email' => 'employee3@example.com', 'assigned_email' => 'support1@example.com', 'category' => 'Incident', 'priority' => 'Medium', 'status' => 'Resolved', 'asset_tag' => 'IT-1001', 'department_code' => 'FIN', 'created_by' => $admin?->id],
            ['subject' => 'Backup backup appliance disk replacement', 'description' => 'The backup appliance requires replacement of the failing drive.', 'requester_email' => 'assetmanager@example.com', 'assigned_email' => 'support2@example.com', 'category' => 'Hardware Failure', 'priority' => 'Critical', 'status' => 'Closed', 'asset_tag' => 'IT-1008', 'department_code' => 'INFRA', 'created_by' => $admin?->id],
        ];

        foreach ($ticketPayloads as $index => $payload) {
            $requester = User::firstWhere('email', $payload['requester_email']);
            $assigned = User::firstWhere('email', $payload['assigned_email']);
            $asset = $payload['asset_tag'] ? Asset::firstWhere('asset_tag', $payload['asset_tag']) : null;
            $category = $categories->firstWhere('name', $payload['category']);
            $priority = $priorities->firstWhere('name', $payload['priority']);
            $status = $statuses->firstWhere('name', $payload['status']);
            $createdBy = $payload['created_by'] ?? $admin?->id;
            $dueAt = now()->addDays(rand(3, 10));
            $responseDueAt = $priority?->response_time_minutes ? now()->addMinutes($priority->response_time_minutes) : now()->addHours(4);
            $resolutionDueAt = $priority?->resolution_time_minutes ? now()->addMinutes($priority->resolution_time_minutes) : now()->addHours(24);

            $ticket = Ticket::updateOrCreate(
                ['ticket_number' => 'TCK-' . str_pad((string) ($index + 1001), 4, '0', STR_PAD_LEFT)],
                [
                    'subject' => $payload['subject'],
                    'description' => $payload['description'],
                    'requester_id' => $requester?->id,
                    'assigned_to' => $assigned?->id,
                    'asset_id' => $asset?->id,
                    'category_id' => $category?->id,
                    'priority_id' => $priority?->id,
                    'status_id' => $status?->id,
                    'department_id' => $departments[$payload['department_code']] ?? null,
                    'created_by' => $createdBy,
                    'updated_by' => $createdBy,
                    'due_at' => $dueAt,
                    'response_due_at' => $responseDueAt,
                    'resolution_due_at' => $resolutionDueAt,
                    'first_response_at' => $status && in_array($status->name, ['In Progress', 'Resolved', 'Closed']) ? now()->subHours(2) : null,
                    'resolved_at' => $status && in_array($status->name, ['Resolved', 'Closed']) ? now()->subDays(1) : null,
                    'closed_at' => $status && $status->is_closed ? now()->subHours(4) : null,
                ]
            );

            TicketComment::updateOrCreate(
                ['ticket_id' => $ticket->id, 'user_id' => $assigned?->id, 'body' => 'Initial investigation started.'],
                ['is_internal' => true]
            );

            TicketComment::updateOrCreate(
                ['ticket_id' => $ticket->id, 'user_id' => $requester?->id, 'body' => 'Following up on the current status.'],
                ['is_internal' => false]
            );
        }

        $licenses = SoftwareLicense::all();
        $softwareNames = ['Microsoft Teams', 'Outlook', 'Google Chrome', 'Zoom', 'Adobe Acrobat Reader', 'Dropbox', 'Slack', 'Cisco AnyConnect', 'Bitdefender Endpoint Security', 'Intune Company Portal'];

        foreach ($assets as $asset) {
            foreach (array_slice($softwareNames, 0, 2) as $softwareName) {
                AssetSoftwareDetail::updateOrCreate(
                    ['asset_id' => $asset->id, 'software_name' => $softwareName],
                    [
                        'version' => 'latest',
                        'publisher' => str_contains($softwareName, 'Microsoft') ? 'Microsoft' : (str_contains($softwareName, 'Adobe') ? 'Adobe' : $softwareName),
                        'installed_at' => now()->subDays(rand(10, 180)),
                    ]
                );
            }
        }

        for ($index = 1; $index <= 20; $index++) {
            $license = $licenses->random();
            $asset = $assets->random();
            SoftwareInstallation::updateOrCreate(
                ['software_license_id' => $license->id, 'asset_id' => $asset->id, 'software_name' => $license->software_name],
                [
                    'version' => 'v' . rand(1, 10) . '.' . rand(0, 9),
                    'publisher' => $license->publisher ?? null,
                    'installed_at' => now()->subDays(rand(5, 120)),
                    'uninstalled_at' => null,
                ]
            );

            $license->increment('seats_used');
        }
    }
}
