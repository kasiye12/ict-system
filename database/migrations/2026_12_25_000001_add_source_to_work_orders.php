<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasColumn('work_orders', 'source')) {
            Schema::table('work_orders', function (Blueprint $table) {
                $table->string('source', 40)->default('maintenance')->after('type')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('work_orders', 'source')) {
            Schema::table('work_orders', function (Blueprint $table) {
                $table->dropIndex(['source']);
                $table->dropColumn('source');
            });
        }
    }
};
