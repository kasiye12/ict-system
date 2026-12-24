<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('work_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('work_orders', 'is_outsourced')) $table->boolean('is_outsourced')->default(false)->after('service_cost');
            if (!Schema::hasColumn('work_orders', 'supplier_id')) $table->foreignId('supplier_id')->nullable()->after('is_outsourced')->constrained('suppliers')->nullOnDelete();
            if (!Schema::hasColumn('work_orders', 'vendor_reference')) $table->string('vendor_reference')->nullable()->after('supplier_id');
            if (!Schema::hasColumn('work_orders', 'contract_reference')) $table->string('contract_reference')->nullable()->after('vendor_reference');
        });
    }
    public function down(): void
    {
        Schema::table('work_orders', function (Blueprint $table) {
            if (Schema::hasColumn('work_orders', 'supplier_id')) $table->dropConstrainedForeignId('supplier_id');
            foreach (['is_outsourced','vendor_reference','contract_reference'] as $column) if (Schema::hasColumn('work_orders', $column)) $table->dropColumn($column);
        });
    }
};
