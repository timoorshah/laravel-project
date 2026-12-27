<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crop_farmer', function (Blueprint $table) {
            $table->id();

            $table->foreignId('crop_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('farmer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['crop_id', 'farmer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crop_farmer');
    }
};