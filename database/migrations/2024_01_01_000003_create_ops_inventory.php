<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('work_orders', function (Blueprint $t) {
            $t->id(); $t->string('wo_number')->unique(); $t->foreignId('asset_id')->constrained();
            $t->enum('type', ['preventive','corrective','inspection'])->default('corrective');
            $t->text('problem')->nullable(); $t->text('diagnosis')->nullable();
            $t->dateTime('reported_at'); $t->dateTime('scheduled_at')->nullable();
            $t->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $t->text('work_performed')->nullable();
            $t->decimal('labor_cost', 14, 2)->default(0);
            $t->decimal('parts_cost', 14, 2)->default(0);
            $t->decimal('service_cost', 14, 2)->default(0);
            $t->unsignedInteger('downtime_minutes')->default(0);
            $t->enum('status', ['requested','scheduled','assigned','in_progress','waiting_parts','completed','verified','cancelled'])->default('requested');
            $t->dateTime('completed_at')->nullable(); $t->dateTime('verified_at')->nullable();
            $t->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $t->date('next_schedule')->nullable(); $t->timestamps();
            $t->index(['status','scheduled_at']);
        });
        Schema::create('ticket_categories', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->timestamps();
        });
        Schema::create('tickets', function (Blueprint $t) {
            $t->id(); $t->string('ticket_no')->unique();
            $t->foreignId('requester_id')->constrained('users');
            $t->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('ticket_category_id')->constrained();
            $t->text('description');
            $t->enum('priority', ['low','medium','high','urgent'])->default('medium');
            $t->enum('impact', ['low','medium','high','critical'])->default('medium');
            $t->dateTime('reported_at');
            $t->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('responded_at')->nullable(); $t->dateTime('resolved_at')->nullable();
            $t->enum('status', ['open','assigned','in_progress','pending_user','resolved','closed','escalated'])->default('open');
            $t->text('root_cause')->nullable(); $t->text('resolution')->nullable();
            $t->dateTime('user_confirmed_at')->nullable(); $t->dateTime('closed_at')->nullable();
            $t->timestamps(); $t->index(['status','reported_at']);
        });
        Schema::create('ticket_history', function (Blueprint $t) {
            $t->id(); $t->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $t->string('action'); $t->string('from_status')->nullable(); $t->string('to_status')->nullable();
            $t->text('notes')->nullable(); $t->foreignId('user_id')->constrained(); $t->timestamps();
        });
        Schema::create('inventory_categories', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->timestamps();
        });
        Schema::create('inventory_items', function (Blueprint $t) {
            $t->id(); $t->string('item_code')->unique(); $t->string('name');
            $t->foreignId('inventory_category_id')->constrained();
            $t->string('brand')->nullable(); $t->string('model')->nullable();
            $t->string('specifications')->nullable(); $t->string('unit', 20)->default('pcs');
            $t->integer('qty_on_hand')->default(0); $t->integer('min_stock')->default(0);
            $t->decimal('unit_cost', 14, 2)->default(0);
            $t->string('storage_location')->nullable();
            $t->foreignId('default_supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $t->timestamps(); $t->index('qty_on_hand');
        });
        Schema::create('stock_transactions', function (Blueprint $t) {
            $t->id(); $t->string('txn_no')->unique(); $t->foreignId('inventory_item_id')->constrained();
            $t->enum('type', ['opening','receipt','issue','return_in','return_out','transfer','adjustment','loss'])->index();
            $t->enum('direction', ['in','out']); $t->integer('quantity');
            $t->decimal('unit_cost', 14, 2)->default(0); $t->integer('balance_after');
            $t->string('reference_type')->nullable(); $t->unsignedBigInteger('reference_id')->nullable();
            $t->string('destination')->nullable(); $t->string('reason')->nullable();
            $t->foreignId('user_id')->constrained(); $t->timestamps();
            $t->index(['inventory_item_id','created_at']);
            $t->index(['reference_type','reference_id']);
        });
        Schema::create('purchase_requests', function (Blueprint $t) {
            $t->id(); $t->string('pr_no')->unique(); $t->foreignId('requester_id')->constrained('users');
            $t->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $t->string('budget_category')->nullable();
            $t->enum('status', ['draft','submitted','approved','rejected','cancelled'])->default('draft');
            $t->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('approved_at')->nullable(); $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('purchase_request_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('purchase_request_id')->constrained()->cascadeOnDelete();
            $t->string('item_code')->nullable(); $t->string('description');
            $t->integer('quantity'); $t->decimal('unit_price', 14, 2)->default(0); $t->timestamps();
        });
        Schema::create('purchase_orders', function (Blueprint $t) {
            $t->id(); $t->string('po_no')->unique();
            $t->foreignId('purchase_request_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('supplier_id')->constrained(); $t->date('order_date');
            $t->decimal('tax', 14, 2)->default(0); $t->decimal('discount', 14, 2)->default(0);
            $t->decimal('total_cost', 14, 2)->default(0);
            $t->enum('status', ['draft','ordered','partially_received','fully_received','cancelled'])->default('draft');
            $t->timestamps();
        });
        Schema::create('goods_receipts', function (Blueprint $t) {
            $t->id(); $t->string('grn_no')->unique(); $t->foreignId('purchase_order_id')->constrained();
            $t->date('received_date'); $t->foreignId('received_by')->constrained('users');
            $t->string('invoice_ref')->nullable(); $t->timestamps();
        });
        Schema::create('goods_receipt_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('goods_receipt_id')->constrained()->cascadeOnDelete();
            $t->foreignId('inventory_item_id')->nullable()->constrained()->nullOnDelete();
            $t->string('description'); $t->integer('qty_ordered'); $t->integer('qty_received');
            $t->decimal('unit_cost', 14, 2)->default(0);
            $t->enum('disposition', ['inventory','asset']);
            $t->foreignId('asset_id')->nullable()->constrained()->nullOnDelete(); $t->timestamps();
        });
        Schema::create('work_order_parts', function (Blueprint $t) {
            $t->id(); $t->foreignId('work_order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('inventory_item_id')->constrained(); $t->integer('quantity');
            $t->decimal('unit_cost', 14, 2);
            $t->foreignId('stock_transaction_id')->nullable()->constrained()->nullOnDelete(); $t->timestamps();
        });
        Schema::create('reports', function (Blueprint $t) {
            $t->id(); $t->string('report_no')->unique();
            $t->enum('type', ['weekly','monthly','quarterly','yearly']);
            $t->date('period_start'); $t->date('period_end');
            $t->enum('status', ['draft','submitted','under_review','returned','approved','archived'])->default('draft');
            $t->foreignId('generated_by')->constrained('users');
            $t->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('approved_at')->nullable(); $t->unsignedInteger('version')->default(1);
            $t->json('snapshot_json')->nullable(); $t->timestamps();
        });
        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('action'); $t->string('auditable_type'); $t->unsignedBigInteger('auditable_id');
            $t->json('old_values')->nullable(); $t->json('new_values')->nullable();
            $t->string('reason')->nullable(); $t->string('ip', 45)->nullable(); $t->timestamps();
            $t->index(['auditable_type','auditable_id']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('audit_logs'); Schema::dropIfExists('reports');
        Schema::dropIfExists('work_order_parts'); Schema::dropIfExists('goods_receipt_items');
        Schema::dropIfExists('goods_receipts'); Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('purchase_request_items'); Schema::dropIfExists('purchase_requests');
        Schema::dropIfExists('stock_transactions'); Schema::dropIfExists('inventory_items');
        Schema::dropIfExists('inventory_categories'); Schema::dropIfExists('ticket_history');
        Schema::dropIfExists('tickets'); Schema::dropIfExists('ticket_categories');
        Schema::dropIfExists('work_orders');
    }
};
