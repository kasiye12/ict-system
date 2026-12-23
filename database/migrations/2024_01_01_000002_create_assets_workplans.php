<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('asset_categories', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->string('code')->unique(); $t->timestamps();
        });
        Schema::create('suppliers', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('contact_person')->nullable();
            $t->string('phone')->nullable(); $t->string('email')->nullable();
            $t->text('address')->nullable(); $t->timestamps();
        });
        Schema::create('assets', function (Blueprint $t) {
            $t->id(); $t->string('asset_code')->unique(); $t->string('name');
            $t->foreignId('asset_category_id')->constrained();
            $t->string('brand')->nullable(); $t->string('model')->nullable();
            $t->string('serial_no')->nullable()->unique(); $t->text('specifications')->nullable();
            $t->date('purchase_date')->nullable(); $t->decimal('purchase_cost', 14, 2)->default(0);
            $t->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $t->string('purchase_reference')->nullable(); $t->date('warranty_end')->nullable();
            $t->foreignId('custodian_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $t->enum('condition', ['new','good','fair','poor','damaged'])->default('good');
            $t->enum('status', ['in_service','under_maintenance','damaged','disposed'])->default('in_service');
            $t->date('installation_date')->nullable(); $t->date('disposal_date')->nullable();
            $t->timestamps(); $t->softDeletes(); $t->index(['status','department_id']);
        });
        Schema::create('asset_assignments', function (Blueprint $t) {
            $t->id(); $t->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained(); $t->date('from_date'); $t->date('to_date')->nullable();
            $t->text('reason')->nullable(); $t->timestamps();
        });
        Schema::create('work_plans', function (Blueprint $t) {
            $t->id(); $t->enum('period_type', ['weekly','monthly','quarterly','yearly']);
            $t->date('period_start'); $t->date('period_end'); $t->year('fiscal_year');
            $t->enum('status', ['draft','submitted','approved','archived'])->default('draft');
            $t->foreignId('created_by')->constrained('users'); $t->timestamps();
            $t->unique(['period_type','period_start','period_end']);
        });
        Schema::create('activity_categories', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->timestamps();
        });
        Schema::create('activities', function (Blueprint $t) {
            $t->id(); $t->string('reference_no')->unique();
            $t->foreignId('work_plan_id')->constrained()->cascadeOnDelete();
            $t->foreignId('activity_category_id')->constrained();
            $t->string('title'); $t->text('description')->nullable();
            $t->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $t->date('planned_start')->nullable(); $t->date('deadline')->nullable();
            $t->enum('priority', ['low','medium','high','urgent'])->default('medium');
            $t->text('expected_result')->nullable(); $t->text('actual_work')->nullable();
            $t->unsignedTinyInteger('progress_pct')->default(0);
            $t->date('actual_completion')->nullable();
            $t->enum('status', ['planned','in_progress','completed','delayed','cancelled','on_hold'])->default('planned');
            $t->text('challenges')->nullable(); $t->text('recommendations')->nullable();
            $t->timestamps(); $t->index(['status','deadline']);
        });
        Schema::create('activity_updates', function (Blueprint $t) {
            $t->id(); $t->foreignId('activity_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained(); $t->unsignedTinyInteger('progress_pct');
            $t->text('notes')->nullable(); $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('activity_updates');
        Schema::dropIfExists('activities');
        Schema::dropIfExists('activity_categories');
        Schema::dropIfExists('work_plans');
        Schema::dropIfExists('asset_assignments');
        Schema::dropIfExists('assets');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('asset_categories');
    }
};
