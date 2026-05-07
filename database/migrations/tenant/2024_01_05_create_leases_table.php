<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('leases', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('tenant_id');
            $table->uuid('unit_id');
            $table->uuid('renter_profile_id');
            $table->string('status')->default('draft');
            $table->unsignedBigInteger('rent_cents');
            $table->unsignedBigInteger('deposit_cents')->default(0);
            $table->date('starts_at');
            $table->date('ends_at');
            $table->timestamp('signed_at')->nullable();
            $table->timestamp('terminated_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('unit_id')->references('id')->on('units');
            $table->foreign('renter_profile_id')->references('id')->on('renter_profiles');
            // Partial unique index: only one active lease per unit
            $table->index(['unit_id', 'status']);
        });
    }

    public function down(): void { Schema::dropIfExists('leases'); }
};
