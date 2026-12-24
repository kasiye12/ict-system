<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('outsourced_maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->string('vendor_name');
            $table->string('vendor_contact')->nullable();
            $table->string('contract_reference')->nullable();
            $table->text('work_scope');
            $table->date('requested_at');
            $table->date('scheduled_start')->nullable();
            $table->date('scheduled_end')->nullable();
            $table->string('status')->default('requested');
            $table->decimal('quotation_amount', 14, 2)->default(0);
            $table->decimal('approved_amount', 14, 2)->default(0);
            $table->decimal('actual_cost', 14, 2)->default(0);
            $table->string('invoice_number')->nullable();
            $table->string('payment_status')->default('unpaid');
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['status', 'requested_at']);
            $table->index('payment_status');
        });
    }

    public function down(): void { Schema::dropIfExists('outsourced_maintenances'); }
};
