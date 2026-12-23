<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // CCTV Cameras
        Schema::create('cctv_cameras', function (Blueprint $t) {
            $t->id();
            $t->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $t->string('camera_code')->unique();
            $t->string('location');
            $t->string('ip_address')->nullable();
            $t->string('dvr_nvr')->nullable();
            $t->enum('status', ['operational', 'offline', 'faulty', 'maintenance'])->default('operational');
            $t->timestamps();
        });

        // ERP Incidents
        Schema::create('erp_incidents', function (Blueprint $t) {
            $t->id();
            $t->string('module');
            $t->text('description');
            $t->dateTime('reported_at');
            $t->dateTime('resolved_at')->nullable();
            $t->text('root_cause')->nullable();
            $t->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $t->enum('status', ['open', 'in_progress', 'resolved', 'closed'])->default('open');
            $t->timestamps();
        });

        // Printers (in case the earlier migration didn't run)
        if (!Schema::hasTable('printers')) {
            Schema::create('printers', function (Blueprint $t) {
                $t->id();
                $t->foreignId('asset_id')->constrained()->cascadeOnDelete();
                $t->string('brand');
                $t->string('model');
                $t->string('serial_no')->nullable();
                $t->json('compatible_toners')->nullable();
                $t->string('location')->nullable();
                $t->timestamps();
            });
        }

        if (!Schema::hasTable('printer_transactions')) {
            Schema::create('printer_transactions', function (Blueprint $t) {
                $t->id();
                $t->foreignId('printer_id')->constrained()->cascadeOnDelete();
                $t->enum('type', ['refill', 'replace', 'service']);
                $t->foreignId('inventory_item_id')->nullable()->constrained()->nullOnDelete();
                $t->integer('quantity')->default(1);
                $t->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
                $t->decimal('cost', 14, 2)->nullable();
                $t->integer('counter_reading')->nullable();
                $t->text('notes')->nullable();
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('printer_transactions');
        Schema::dropIfExists('printers');
        Schema::dropIfExists('erp_incidents');
        Schema::dropIfExists('cctv_cameras');
    }
};
