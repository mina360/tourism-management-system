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
        Schema::create('private_trips_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('start_address_id')->constrained('addresses')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('end_address_id')->constrained('addresses')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('guider_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('tourist_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('hotel_id')->constrained('hotels')->cascadeOnDelete()->cascadeOnUpdate();
            $table->integer('adult_num')->default(1);
            $table->integer('child_num')->default(0);
            $table->decimal('duration'); //
            $table->dateTime('date');
            $table->bigInteger('phone_num');
            $table->string('approximate_budget')->nullable();
            $table->string('other_services')->nullable(); 
            $table->string('other_notes')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('private_trips_requests');
    }
};
