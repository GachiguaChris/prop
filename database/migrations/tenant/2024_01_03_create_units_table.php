<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('tenant_id');
            $table->uuid('property_id');
            $table->string('unit_number');
            $table->integer('floor')->nullable();
            $table->unsignedTinyInteger('bedrooms')->default(0);
            $table->unsignedTinyInteger('bathrooms')->default(0);
            $table->unsignedBigInteger('rent_cents');
            $table->string('status')->default('vacant');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('property_id')->references('id')->on('properties')->cascadeOnDelete();
            $table->index(['tenant_id', 'property_id']);
        });
    }

    public function down(): void { Schema::dropIfExists('units'); }
};
