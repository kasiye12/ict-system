<?php
namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class TntDepartmentsSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['code' => 'DEP001', 'name' => 'General Manager Office (ዋና ሥራ አስኪያጅ ቢሮ)'],
            ['code' => 'DEP002', 'name' => 'Engineering Department (የምህንድስና መምሪያ)'],
            ['code' => 'DEP003', 'name' => 'Contract Administration Department (የኮንትራት አስተዳደር መምሪያ)'],
            ['code' => 'DEP004', 'name' => 'Technical Audit and Supervision Department (የቴክኒክ ኦዲት እና ቁጥጥር መምሪያ)'],
            ['code' => 'DEP005', 'name' => 'Equipment Administration and Maintenance Department (የመሳሪያዎች አስተዳደር እና ጥገና መምሪያ)'],
            ['code' => 'DEP006', 'name' => 'Human Resource Development and Administration Department (የሰው ሀብት ልማትና አስተዳደር መምሪያ)'],
            ['code' => 'DEP007', 'name' => 'Finance Department (የፋይናንስ መምሪያ)'],
            ['code' => 'DEP008', 'name' => 'Procurement Department (የግዥ መምሪያ)'],
            ['code' => 'DEP009', 'name' => 'Supply & Property Administration Department (አቅርቦት እና ንብረት አስተዳደር መምሪያ)'],
            ['code' => 'DEP010', 'name' => 'Import and Export Department (አስመጪ እና ላኪ መምሪያ)'],
            ['code' => 'DEP011', 'name' => 'Legal Service Department (የህግ አገልግሎት መምሪያ)'],
            ['code' => 'DEP012', 'name' => 'Information Technology Department (ኢንፎርሜሽን ቴክኖሎጅ መምሪያ)'],
            ['code' => 'DEP013', 'name' => 'Mining and Industrial Sector Department (የማዕድን እና የኢንዱስትሪ ዘርፍ መምሪያ)'],
            ['code' => 'DEP015', 'name' => 'Internal Audit Department Manager (የውስጥ ኦዲት መምሪያ ሥራ አስኪያጅ)'],
            ['code' => 'DEP016', 'name' => 'Foreign Purchaser Department Manager (የውጭ ግዥ መምሪያ ሥራ አስኪያጅ)'],
        ];

        $count = 0;
        foreach ($departments as $dept) {
            Department::updateOrCreate(
                ['code' => $dept['code']],
                ['name' => $dept['name']]
            );
            $count++;
        }

        $this->command->info("Successfully imported {$count} TNT Departments!");
    }
}
