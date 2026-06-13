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
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->foreignId('start_address_id')->constrained('addresses')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('end_address_id')->constrained('addresses')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('type_id')->constrained('types')->cascadeOnDelete()->cascadeOnUpdate();
            $table->integer('duration'); //in hours
            $table->decimal('adult_price', 8, 2);
            $table->decimal('child_price', 8, 2);
            $table->integer('capacity');
            $table->string('status')->default('active');
            $table->foreignId('hotel_id')->nullable()->constrained('hotels')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('guider_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('image_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
