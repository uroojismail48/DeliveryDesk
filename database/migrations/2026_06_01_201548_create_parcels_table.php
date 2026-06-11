<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parcels', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_id', 20)->unique(); // e.g. CS-20240101-XXXX
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
 
            // Sender info
            $table->string('sender_name');
            $table->string('sender_phone', 20);
            $table->text('pickup_address');
            $table->string('pickup_city');
            $table->decimal('pickup_lat', 10, 7)->nullable();
            $table->decimal('pickup_lng', 10, 7)->nullable();
 
            // Receiver info
            $table->string('receiver_name');
            $table->string('receiver_phone', 20);
            $table->text('delivery_address');
            $table->string('delivery_city');
            $table->decimal('delivery_lat', 10, 7)->nullable();
            $table->decimal('delivery_lng', 10, 7)->nullable();
 
            // Parcel details
            $table->enum('parcel_type', ['document', 'electronics', 'clothes', 'fragile'])->default('document');
            $table->decimal('weight', 8, 2); // in KG
            $table->decimal('length', 8, 2)->nullable(); // cm
            $table->decimal('width', 8, 2)->nullable();  // cm
            $table->decimal('height', 8, 2)->nullable(); // cm
            $table->text('description')->nullable();
            $table->boolean('is_fragile')->default(false);
 
            // Delivery type
            $table->enum('delivery_type', ['normal', 'express', 'same_day'])->default('normal');
 
            // Charges
            $table->decimal('base_charge', 10, 2)->default(0);
            $table->decimal('weight_charge', 10, 2)->default(0);
            $table->decimal('type_surcharge', 10, 2)->default(0);
            $table->decimal('total_charge', 10, 2)->default(0);
 
            // Payment
            $table->enum('payment_method', ['online', 'cod'])->default('cod');
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
 
            // Status
            $table->enum('status', [
                'pending',      // just booked
                'confirmed',    // admin confirmed
                'picked_up',    // rider picked up
                'in_transit',   // on the way
                'out_for_delivery',
                'delivered',
                'cancelled',
                'returned'
            ])->default('pending');
 
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('estimated_delivery')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('parcels');
    }
};
 