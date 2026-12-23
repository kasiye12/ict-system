<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            if (!Schema::hasColumn('assets', 'last_maintenance_date')) {
                $table->date('last_maintenance_date')->nullable()->after('status');
            }
            if (!Schema::hasColumn('assets', 'maintenance_interval_days')) {
                $table->integer('maintenance_interval_days')->default(180)->after('last_maintenance_date');
            }
        });
    }
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn(['last_maintenance_date', 'maintenance_interval_days']);
        });
    }
};
