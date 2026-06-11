<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('parcels', function (Blueprint $table) {
        $table->unsignedBigInteger('rider_id')->nullable()->after('user_id');
        $table->foreign('rider_id')->references('id')->on('users')->nullOnDelete();
    });
}

public function down(): void
{
    Schema::table('parcels', function (Blueprint $table) {
        $table->dropForeign(['rider_id']);
        $table->dropColumn('rider_id');
    });
}
};
