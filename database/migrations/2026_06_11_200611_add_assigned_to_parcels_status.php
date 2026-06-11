<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    DB::statement("ALTER TABLE parcels MODIFY COLUMN status ENUM(
        'pending', 'confirmed', 'picked_up', 'in_transit',
        'out_for_delivery', 'delivered', 'cancelled', 'returned', 'assigned'
    ) NOT NULL DEFAULT 'pending'");
}

public function down(): void
{
    DB::statement("ALTER TABLE parcels MODIFY COLUMN status ENUM(
        'pending', 'confirmed', 'picked_up', 'in_transit',
        'out_for_delivery', 'delivered', 'cancelled', 'returned'
    ) NOT NULL DEFAULT 'pending'");
}
};
