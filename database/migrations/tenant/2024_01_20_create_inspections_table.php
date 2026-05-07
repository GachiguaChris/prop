<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('inspections', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('tenant_id');
            $table->uuid('unit_id');
            $table->uuid('lease_id')->nullable();
            $table->string('type'); // move_in|move_out|periodic
            $table->string('conducted_by');
            $table->timestamp('conducted_at');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->foreign('unit_id')->references('id')->on('units')->cascadeOnDelete();
            $table->index('tenant_id');
        });

        Schema::create('inspection_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('tenant_id');
            $table->uuid('inspection_id');
            $table->string('area');
            $table->string('condition'); // good|fair|poor|damaged
            $table->text('notes')->nullable();
            $table->json('photo_paths')->nullable();
            $table->timestamps();
            $table->foreign('inspection_id')->references('id')->on('inspections')->cascadeOnDelete();
            $table->index('tenant_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspection_items');
        Schema::dropIfExists('inspections');
    }
};
