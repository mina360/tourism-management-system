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
        Schema::create('private_trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('private_trips_requests')->cascadeOnDelete();

            $table->dateTime('final_date');
            $table->decimal('final_price', 8, 2)->nullable();
            $table->string('notes')->nullable();
            $table->string('status')->default('pending'); // accepted/rejected by tourist
            $table->string('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('private_trips');
    }
};
