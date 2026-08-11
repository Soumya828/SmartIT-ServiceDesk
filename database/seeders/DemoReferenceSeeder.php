<?php

namespace Database\Seeders;

use App\Models\AssetType;
use App\Models\Department;
use App\Models\Location;
use App\Models\SlaPolicy;
use App\Models\SoftwareLicense;
use App\Models\TicketCategory;
use App\Models\TicketPriority;
use App\Models\TicketStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoReferenceSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $departments = [
            ['name' => 'IT Operations', 'code' => 'ITOPS'],
            ['name' => 'Desktop Support', 'code' => 'DTECH'],
            ['name' => 'Infrastructure', 'code' => 'INFRA'],
            ['name' => 'Security', 'code' => 'SEC'],
            ['name' => 'Finance', 'code' => 'FIN'],
            ['name' => 'Human Resources', 'code' => 'HR'],
        ];

        foreach ($departments as $department) {
            Department::firstOrCreate(['code' => $department['code']], $department);
        }

        $locations = [
            ['name' => 'Headquarters', 'code' => 'HQ', 'address_line_1' => '123 Main St', 'city' => 'Metropolis', 'state' => 'CA', 'postal_code' => '90001', 'country' => 'USA'],
            ['name' => 'Remote Office', 'code' => 'REMOTE', 'address_line_1' => '456 North Ave', 'city' => 'Springfield', 'state' => 'IL', 'postal_code' => '62701', 'country' => 'USA'],
            ['name' => 'Data Center', 'code' => 'DC01', 'address_line_1' => '789 Server Way', 'city' => 'Austin', 'state' => 'TX', 'postal_code' => '73301', 'country' => 'USA'],
            ['name' => 'Warehouse', 'code' => 'WH01', 'address_line_1' => '1010 Storage Blvd', 'city' => 'Dallas', 'state' => 'TX', 'postal_code' => '75201', 'country' => 'USA'],
        ];

        foreach ($locations as $location) {
            Location::firstOrCreate(['code' => $location['code']], $location);
        }

        $assetTypes = ['Laptop', 'Desktop', 'Server', 'Network Gear', 'Printer', 'Mobile Device', 'Scanner', 'Virtual Machine'];
        foreach ($assetTypes as $type) {
            AssetType::firstOrCreate(['code' => strtolower(str_replace(' ', '_', $type))], ['name' => $type, 'is_active' => true]);
        }

        $ticketCategories = [
            ['name' => 'Incident', 'description' => 'Unexpected disruption or degradation of service.'],
            ['name' => 'Service Request', 'description' => 'A standard request for software, hardware, or access.'],
            ['name' => 'Access Request', 'description' => 'Request for account or permission changes.'],
            ['name' => 'Software Issue', 'description' => 'Problems related to installed applications.'],
            ['name' => 'Hardware Failure', 'description' => 'Broken or malfunctioning equipment.'],
        ];
        foreach ($ticketCategories as $category) {
            TicketCategory::firstOrCreate(['name' => $category['name']], $category);
        }

        $ticketPriorities = [
            ['name' => 'Low', 'level' => 1, 'response_time_minutes' => 1440, 'resolution_time_minutes' => 10080],
            ['name' => 'Medium', 'level' => 2, 'response_time_minutes' => 720, 'resolution_time_minutes' => 4320],
            ['name' => 'High', 'level' => 3, 'response_time_minutes' => 240, 'resolution_time_minutes' => 1440],
            ['name' => 'Critical', 'level' => 4, 'response_time_minutes' => 60, 'resolution_time_minutes' => 240],
        ];

        foreach ($ticketPriorities as $priority) {
            $priorityModel = TicketPriority::firstOrCreate(['name' => $priority['name']], $priority);
            SlaPolicy::updateOrCreate(
                ['priority_id' => $priorityModel->id],
                [
                    'response_time_minutes' => $priorityModel->response_time_minutes,
                    'resolution_time_minutes' => $priorityModel->resolution_time_minutes,
                    'is_active' => true,
                ]
            );
        }

        $ticketStatuses = [
            ['name' => 'New', 'color' => 'blue', 'is_closed' => false],
            ['name' => 'In Progress', 'color' => 'orange', 'is_closed' => false],
            ['name' => 'On Hold', 'color' => 'purple', 'is_closed' => false],
            ['name' => 'Resolved', 'color' => 'green', 'is_closed' => false],
            ['name' => 'Closed', 'color' => 'gray', 'is_closed' => true],
        ];

        foreach ($ticketStatuses as $status) {
            TicketStatus::firstOrCreate(['name' => $status['name']], $status);
        }

        $softwareLicenses = [
            ['software_name' => 'Microsoft 365', 'publisher' => 'Microsoft', 'license_type' => 'Subscription', 'seats_purchased' => 120, 'seats_used' => 95, 'expires_at' => now()->addYear(), 'status' => 'active'],
            ['software_name' => 'Adobe Creative Cloud', 'publisher' => 'Adobe', 'license_type' => 'Subscription', 'seats_purchased' => 15, 'seats_used' => 12, 'expires_at' => now()->addMonths(6), 'status' => 'active'],
            ['software_name' => 'VMware vSphere', 'publisher' => 'VMware', 'license_type' => 'Perpetual', 'seats_purchased' => 10, 'seats_used' => 6, 'expires_at' => now()->addYears(3), 'status' => 'active'],
            ['software_name' => 'Slack', 'publisher' => 'Slack Technologies', 'license_type' => 'Subscription', 'seats_purchased' => 80, 'seats_used' => 68, 'expires_at' => now()->addMonths(8), 'status' => 'active'],
            ['software_name' => 'Zoom', 'publisher' => 'Zoom', 'license_type' => 'Subscription', 'seats_purchased' => 50, 'seats_used' => 40, 'expires_at' => now()->addMonths(9), 'status' => 'active'],
            ['software_name' => 'Jira Service Management', 'publisher' => 'Atlassian', 'license_type' => 'Subscription', 'seats_purchased' => 20, 'seats_used' => 15, 'expires_at' => now()->addYear(), 'status' => 'active'],
            ['software_name' => 'Nagios XI', 'publisher' => 'Nagios', 'license_type' => 'Perpetual', 'seats_purchased' => 5, 'seats_used' => 2, 'expires_at' => now()->addYears(2), 'status' => 'active'],
            ['software_name' => 'Microsoft SQL Server', 'publisher' => 'Microsoft', 'license_type' => 'Per Core', 'seats_purchased' => 16, 'seats_used' => 8, 'expires_at' => now()->addYears(2), 'status' => 'active'],
            ['software_name' => 'Cisco AnyConnect', 'publisher' => 'Cisco', 'license_type' => 'Subscription', 'seats_purchased' => 60, 'seats_used' => 45, 'expires_at' => now()->addMonths(10), 'status' => 'active'],
            ['software_name' => 'FortiClient VPN', 'publisher' => 'Fortinet', 'license_type' => 'Subscription', 'seats_purchased' => 30, 'seats_used' => 27, 'expires_at' => now()->addMonths(12), 'status' => 'active'],
            ['software_name' => 'Cisco IOS', 'publisher' => 'Cisco', 'license_type' => 'Perpetual', 'seats_purchased' => 12, 'seats_used' => 12, 'expires_at' => now()->addYears(5), 'status' => 'active'],
            ['software_name' => 'Microsoft Windows 11 Pro', 'publisher' => 'Microsoft', 'license_type' => 'Per Device', 'seats_purchased' => 100, 'seats_used' => 72, 'expires_at' => now()->addYears(4), 'status' => 'active'],
            ['software_name' => 'LibreOffice', 'publisher' => 'The Document Foundation', 'license_type' => 'Open Source', 'seats_purchased' => 0, 'seats_used' => 0, 'expires_at' => null, 'status' => 'active'],
            ['software_name' => 'Zoom Rooms', 'publisher' => 'Zoom Technologies', 'license_type' => 'Subscription', 'seats_purchased' => 8, 'seats_used' => 5, 'expires_at' => now()->addMonths(10), 'status' => 'active'],
            ['software_name' => 'Microsoft Exchange Server', 'publisher' => 'Microsoft', 'license_type' => 'Per Core', 'seats_purchased' => 20, 'seats_used' => 16, 'expires_at' => now()->addYears(3), 'status' => 'active'],
            ['software_name' => 'Bitdefender GravityZone', 'publisher' => 'Bitdefender', 'license_type' => 'Subscription', 'seats_purchased' => 100, 'seats_used' => 85, 'expires_at' => now()->addMonths(11), 'status' => 'active'],
            ['software_name' => 'SolarWinds Network Performance Monitor', 'publisher' => 'SolarWinds', 'license_type' => 'Perpetual', 'seats_purchased' => 2, 'seats_used' => 1, 'expires_at' => now()->addYears(3), 'status' => 'active'],
            ['software_name' => 'Dropbox Business', 'publisher' => 'Dropbox', 'license_type' => 'Subscription', 'seats_purchased' => 40, 'seats_used' => 37, 'expires_at' => now()->addMonths(7), 'status' => 'active'],
            ['software_name' => 'Google Workspace', 'publisher' => 'Google', 'license_type' => 'Subscription', 'seats_purchased' => 90, 'seats_used' => 78, 'expires_at' => now()->addMonths(12), 'status' => 'active'],
            ['software_name' => '1Password Business', 'publisher' => '1Password', 'license_type' => 'Subscription', 'seats_purchased' => 20, 'seats_used' => 18, 'expires_at' => now()->addMonths(8), 'status' => 'active'],
        ];

        foreach ($softwareLicenses as $license) {
            SoftwareLicense::updateOrCreate([
                'software_name' => $license['software_name'],
            ], array_merge($license, ['license_key' => strtoupper(Str::random(24))]));
        }
    }
}
