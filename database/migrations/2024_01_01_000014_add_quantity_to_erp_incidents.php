<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('erp_incidents', function (Blueprint $table) {
            if (!Schema::hasColumn('erp_incidents', 'quantity')) {
                // Default to 1, in case it's a software issue. Used mostly for Hardware/Equipment.
                $table->integer('quantity')->default(1)->after('module');
            }
        });
    }
    public function down(): void
    {
        Schema::table('erp_incidents', function (Blueprint $table) {
            $table->dropColumn('quantity');
        });
    }
};
