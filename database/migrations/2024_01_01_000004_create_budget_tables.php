<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $t) {
            $t->id();
            $t->year('fiscal_year');
            $t->string('category');
            $t->decimal('allocated_amount', 14, 2)->default(0);
            $t->text('description')->nullable();
            $t->timestamps();
            $t->unique(['fiscal_year', 'category']);
        });

        Schema::create('expenditures', function (Blueprint $t) {
            $t->id();
            $t->foreignId('budget_id')->constrained()->cascadeOnDelete();
            $t->string('category');
            $t->decimal('amount', 14, 2);
            $t->date('expense_date');
            $t->text('description')->nullable();
            $t->string('reference_type')->nullable();
            $t->unsignedBigInteger('reference_id')->nullable();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('expenditures');
        Schema::dropIfExists('budgets');
    }
};
