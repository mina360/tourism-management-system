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
        Schema::create('private_trips_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('private_trips_id')->constrained('private_trips_requests')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('payment_status')->default('not_paid');
            $table->string('stripe_customer_id')->nullable();
            $table->string('stripe_payment_method_id')->nullable();
            $table->string('stripe_payment_intent_id')->nullable();
            $table->string('stripe_refund_id')->nullable(); // new column for idempotent refunds
            $table->string('payment_method')->nullable(); // 'stripe', 'points', or 'both'
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('private_trips_bookings');
    }
};
