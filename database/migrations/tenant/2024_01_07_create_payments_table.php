<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('tenant_id');
            $table->uuid('lease_id');
            $table->uuid('invoice_id')->nullable();
            $table->uuid('renter_profile_id')->nullable();
            $table->unsignedBigInteger('amount_cents');
            $table->string('status')->default('pending');
            $table->string('gateway');
            $table->string('gateway_reference')->nullable();
            $table->string('phone')->nullable();
            $table->string('idempotency_key')->unique();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->foreign('lease_id')->references('id')->on('leases');
            $table->index('tenant_id');
        });
    }

    public function down(): void { Schema::dropIfExists('payments'); }
};
