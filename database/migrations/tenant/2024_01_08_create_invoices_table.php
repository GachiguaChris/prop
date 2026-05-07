<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('tenant_id');
            $table->uuid('lease_id');
            $table->uuid('renter_profile_id');
            $table->unsignedBigInteger('amount_cents');
            $table->unsignedBigInteger('paid_cents')->default(0);
            $table->date('due_date');
            $table->string('billing_period'); // e.g. "2024-11"
            $table->timestamps();
            $table->foreign('lease_id')->references('id')->on('leases');
            $table->unique(['lease_id', 'billing_period']); // idempotency guard
            $table->index('tenant_id');
        });
    }

    public function down(): void { Schema::dropIfExists('invoices'); }
};
