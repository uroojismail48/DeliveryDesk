<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('delivery_charges', function (Blueprint $table) {
            $table->id();

            $table->string('from_city');
            $table->string('to_city');

            $table->enum('delivery_type', ['normal', 'express', 'same_day']);

            $table->decimal('base_rate', 10, 2);
            $table->decimal('per_kg_rate', 10, 2);
            $table->decimal('fragile_surcharge', 10, 2)->default(0);

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_charges');
    }
};