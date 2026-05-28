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
        Schema::create('geotagging_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_enabled')->default(true);
            $table->decimal('latitude', 10, 8)->default(-0.50706770);
            $table->decimal('longitude', 11, 8)->default(101.44777930);
            $table->integer('radius')->default(100); // in meters
            $table->string('location_name')->nullable(); // Optional human-readable name
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('geotagging_settings');
    }
};
