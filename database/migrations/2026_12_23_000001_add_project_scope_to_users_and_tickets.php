<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'project_id')) {
                $table->foreignId('project_id')->nullable()->after('branch_id')->constrained('projects')->nullOnDelete();
            }
        });
        Schema::table('tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('tickets', 'project_id')) {
                $table->foreignId('project_id')->nullable()->after('location_id')->constrained('projects')->nullOnDelete();
            }
        });
    }
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) { if (Schema::hasColumn('tickets', 'project_id')) $table->dropConstrainedForeignId('project_id'); });
        Schema::table('users', function (Blueprint $table) { if (Schema::hasColumn('users', 'project_id')) $table->dropConstrainedForeignId('project_id'); });
    }
};
