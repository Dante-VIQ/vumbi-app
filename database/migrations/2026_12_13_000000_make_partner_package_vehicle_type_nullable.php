<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // The admin form treats vehicle type as optional; the column did not.
    public function up(): void
    {
        Schema::table('partner_packages', function (Blueprint $table) {
            $table->string('vehicle_type')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Left nullable: reverting would fail on rows saved without a vehicle.
    }
};
