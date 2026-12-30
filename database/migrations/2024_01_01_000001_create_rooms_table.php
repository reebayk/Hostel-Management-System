<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_number', 20)->unique();
            $table->string('block_name', 50);
            $table->enum('type', ['AC', 'Non-AC'])->default('Non-AC');
            $table->integer('capacity')->default(1);
            $table->integer('current_occupancy')->default(0);
            $table->enum('status', ['available', 'full'])->default('available');
            $table->decimal('price_per_month', 10, 2);
            $table->timestamps();
            
            // Add constraint to ensure price is always positive
            // $table->check('price_per_month > 0');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
