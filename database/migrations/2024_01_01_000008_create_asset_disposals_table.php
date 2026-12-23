<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('asset_disposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->date('disposal_date');
            $table->enum('method', ['sold', 'scrapped', 'donated', 'stolen', 'returned']);
            $table->decimal('residual_value', 14, 2)->default(0);
            $table->text('reason');
            $table->foreignId('approved_by')->constrained('users');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('asset_disposals');
    }
};
