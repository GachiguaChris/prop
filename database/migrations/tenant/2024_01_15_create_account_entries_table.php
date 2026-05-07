<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('account_entries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('tenant_id');
            $table->string('type');           // debit | credit
            $table->string('account_code');   // AccountCode enum
            $table->unsignedBigInteger('amount_cents');
            $table->string('description');
            $table->string('reference_type')->nullable();
            $table->string('reference_id')->nullable();
            $table->timestamp('recorded_at');
            $table->index(['tenant_id', 'account_code']);
        });
    }

    public function down(): void { Schema::dropIfExists('account_entries'); }
};
