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
        Schema::table('private_trips', function (Blueprint $table) {
            $table->unsignedBigInteger('final_guider_id')->nullable()->after('request_id');
            $table->foreign('final_guider_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('private_trips', function (Blueprint $table) {
            //
        });
    }
};
