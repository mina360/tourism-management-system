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
        Schema::create('flight_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete()->cascadeOnUpdate(); // Links to bookings
            $table->foreignId('flight_class_id')->constrained('flight_classes')->cascadeOnDelete()->cascadeOnUpdate(); // Selected flight class
            $table->integer('passenger_count')->default(1); // Number of passengers
            $table->decimal('total_flight_price', 8, 2); // Total flight cost for all passengers
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flight_bookings', function (Blueprint $table) {
            //
        });
    }
};
