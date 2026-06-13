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
        Schema::create('blacklist_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guider_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('tourist_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('availability_id')->constrained('availabilities')->cascadeOnDelete()->cascadeOnUpdate();
            $table->text('reason');
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'accepted', 'denied'])->default('pending');
            $table->boolean('block_globally')->default(false); // false = block from this guider's trips only
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blacklist_requests');
    }
};
