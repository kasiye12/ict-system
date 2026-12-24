<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Older versions of the first migration created the singular table name.
        // Rename it for installations where that migration has already run.
        if (Schema::hasTable('outsourced_maintenance') && ! Schema::hasTable('outsourced_maintenances')) {
            Schema::rename('outsourced_maintenance', 'outsourced_maintenances');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('outsourced_maintenances') && ! Schema::hasTable('outsourced_maintenance')) {
            Schema::rename('outsourced_maintenances', 'outsourced_maintenance');
        }
    }
};
