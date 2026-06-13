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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained('hotels')->cascadeOnDelete()->cascadeOnUpdate(); // Links rooms to hotels
            $table->enum('type', ['Single', 'Triple', 'Suite', 'Deluxe']);
            $table->decimal('price', 8, 2); // Cost per night or per stay
            $table->integer('capacity'); // Number of guests the room can accommodate
            $table->string('image_path')->nullable();
            $table->text('description')->nullable(); // Brief details about the room
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
