<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('daily_ict_logs', function (Blueprint $table) {
            $table->id();
            $table->date('report_date')->index();
            $table->string('ethiopian_date')->nullable();
            $table->string('site_department')->default('Head Office (Addis Ababa)');
            $table->string('category');
            $table->string('task_title');
            $table->text('work_description');
            $table->enum('status', ['Completed', 'In Progress', 'Pending', 'Escalated'])->default('Pending');
            $table->enum('priority', ['Low', 'Medium', 'High', 'Urgent'])->default('Medium');
            $table->decimal('hours', 8, 2)->default(0);
            $table->foreignId('it_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('it_officer_name')->nullable();
            $table->string('requested_by')->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->index(['report_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_ict_logs');
    }
};
