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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('availability_id')->constrained('availabilities')->cascadeOnDelete()->cascadeOnUpdate();
            $table->integer('adult_num')->default(1);
            $table->integer('child_num')->default(0);
            $table->decimal('total_price', 8, 2);
            $table->string('status')->default('pending');
            $table->string('payment_status')->default('not_paid');
            $table->text('notes')->nullable();
            $table->boolean('user_is_participant')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
