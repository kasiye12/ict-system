<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Location;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Adds clearly-labelled, repeatable demonstration records for the PM dashboard.
 * Existing company records are not updated or deleted.
 */
class SamplePreventiveMaintenanceSeeder extends Seeder
{
    public function run(): void
    {
        $department = Department::firstOrCreate(
            ['code' => 'DEMO-ICT'],
            ['name' => 'DEMO - ICT Operations']
        );

        $branch = Branch::firstOrCreate(
            ['code' => 'DEMO-HQ'],
            ['name' => 'DEMO - Head Office']
        );

        $location = Location::firstOrCreate(
            ['branch_id' => $branch->id, 'name' => 'DEMO - ICT Server Room']
        );

        $project = Project::firstOrCreate(
            ['code' => 'DEMO-ICT-001'],
            ['name' => 'DEMO - Head Office ICT Infrastructure', 'site_location' => 'Addis Ababa - Head Office']
        );

        $technician = User::firstOrCreate(
            ['email' => 'demo.technician@example.test'],
            [
                'name' => 'DEMO - ICT Technician',
                'password' => Hash::make(Str::random(48)),
                'department_id' => $department->id,
                'branch_id' => $branch->id,
                'is_active' => true,
            ]
        );

        if (\Spatie\Permission\Models\Role::where('name', 'ICT Technician')->where('guard_name', 'web')->exists()
            && !$technician->hasRole('ICT Technician')) {
            $technician->assignRole('ICT Technician');
        }

        $categoryData = [
            ['code' => 'DEMO-PC', 'name' => 'DEMO - Computers'],
            ['code' => 'DEMO-NW', 'name' => 'DEMO - Network Equipment'],
            ['code' => 'DEMO-SV', 'name' => 'DEMO - Servers'],
        ];

        $categories = [];
        foreach ($categoryData as $data) {
            $categories[$data['code']] = AssetCategory::firstOrCreate(['code' => $data['code']], ['name' => $data['name']]);
        }

        $samples = [
            ['code' => 'DEMO-PM-001', 'name' => 'DEMO - ICT Office Workstation 01', 'category' => 'DEMO-PC', 'brand' => 'Dell', 'model' => 'OptiPlex 7010', 'interval' => 90, 'last' => now()->subDays(112)],
            ['code' => 'DEMO-PM-002', 'name' => 'DEMO - Core Network Switch', 'category' => 'DEMO-NW', 'brand' => 'Cisco', 'model' => 'Catalyst 9200', 'interval' => 180, 'last' => now()->subDays(195)],
            ['code' => 'DEMO-PM-003', 'name' => 'DEMO - Virtualization Host Server', 'category' => 'DEMO-SV', 'brand' => 'Dell', 'model' => 'PowerEdge R750', 'interval' => 90, 'last' => now()->subDays(45)],
            ['code' => 'DEMO-PM-004', 'name' => 'DEMO - Network Operations Workstation', 'category' => 'DEMO-PC', 'brand' => 'HP', 'model' => 'ProDesk 600', 'interval' => 90, 'last' => now()->subDays(88)],
        ];

        foreach ($samples as $sample) {
            Asset::firstOrCreate(
                ['asset_code' => $sample['code']],
                [
                    'name' => $sample['name'],
                    'asset_category_id' => $categories[$sample['category']]->id,
                    'brand' => $sample['brand'],
                    'model' => $sample['model'],
                    'serial_no' => $sample['code'],
                    'specifications' => 'Demonstration record only. Safe to remove after evaluation.',
                    'purchase_date' => now()->subYears(2)->toDateString(),
                    'purchase_cost' => 0,
                    'custodian_id' => $technician->id,
                    'department_id' => $department->id,
                    'location_id' => $location->id,
                    'condition' => 'good',
                    'status' => 'in_service',
                    'installation_date' => now()->subYears(2)->toDateString(),
                    'last_maintenance_date' => $sample['last']->toDateString(),
                    'maintenance_interval_days' => $sample['interval'],
                ]
            );
        }

        $this->command?->info('Preventive maintenance demo data is ready (DEMO-* records only).');
    }
}
