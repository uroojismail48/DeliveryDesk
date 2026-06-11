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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('parcel_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // Payment details
            $table->decimal('amount', 10, 2);

            $table->enum('method', ['online', 'cod', 'wallet'])
                ->default('cod');

            $table->enum('status', ['pending', 'paid', 'failed', 'refunded'])
                ->default('pending');

            // Gateway tracking
            $table->string('transaction_id')->nullable();
            $table->string('gateway')->nullable();
            $table->json('gateway_response')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};