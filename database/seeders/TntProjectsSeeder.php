<?php
namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class TntProjectsSeeder extends Seeder
{
    public function run(): void
    {
        $file = database_path('seeders/data/projects.csv');
        
        if (!file_exists($file)) {
            $this->command->error('CSV file not found at: ' . $file);
            return;
        }

        $handle = fopen($file, 'r');
        $header = fgetcsv($handle); // Skip header

        $count = 0;
        while (($row = fgetcsv($handle)) !== false) {
            // Ensure we have enough columns
            if (count($row) < 3) continue;

            $code = trim($row[0]);
            $name = trim($row[1]);
            $customerName = trim($row[3]);
            $status = trim($row[7]);

            // Skip empty rows
            if (empty($code) || empty($name)) continue;

            Project::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'site_location' => $customerName ?: 'Addis Ababa',
                    // 'status' => $status // Uncomment if you add a status column to projects
                ]
            );

            $count++;
        }

        fclose($handle);
        $this->command->info("Successfully imported {$count} TNT Projects!");
    }
}
