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
        Schema::create('private_trips_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('private_trips_requests_id')->constrained('private_trips_requests')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('name');
            $table->date('birth_date');
            $table->string('national_num')->nullable();
            $table->string('passport_num')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('private_trips_participants');
    }
};
