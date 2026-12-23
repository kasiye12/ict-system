<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('printers', function (Blueprint $table) {
            if (!Schema::hasColumn('printers', 'device_type')) {
                $table->enum('device_type', ['printer', 'copier', 'scanner', 'multifunction'])->default('printer')->after('asset_id');
            }
        });
    }
    public function down(): void
    {
        Schema::table('printers', function (Blueprint $table) {
            $table->dropColumn('device_type');
        });
    }
};
