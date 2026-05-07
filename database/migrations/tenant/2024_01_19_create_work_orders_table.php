<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('tenant_id');
            $table->uuid('maintenance_request_id');
            $table->uuid('vendor_id')->nullable();
            $table->string('status')->default('pending'); // pending|in_progress|completed|cancelled
            $table->unsignedBigInteger('cost_cents')->default(0);
            $table->text('notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->foreign('maintenance_request_id')->references('id')->on('maintenance_requests')->cascadeOnDelete();
            $table->foreign('vendor_id')->references('id')->on('vendors')->nullOnDelete();
            $table->index('tenant_id');
        });
    }

    public function down(): void { Schema::dropIfExists('work_orders'); }
};
