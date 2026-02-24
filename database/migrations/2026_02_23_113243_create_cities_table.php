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
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->string('postal_code', 4)->index();
            $table->string('name')->index();
            $table->foreignId('county_id')->constrained('counties')->cascadeOnUpdate()->restrictOnDelete();
            $table->timestamps();

            $table->unique(['postal_code', 'name']);
            $table->index(['county_id', 'name']);
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};
