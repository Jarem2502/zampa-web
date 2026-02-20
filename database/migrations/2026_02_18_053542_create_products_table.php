<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price', 8, 2);
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_available')->default(true);
            // IMPORTANTE: Aquí NO va la columna category, solo la relación que ya creaste en el otro archivo
            $table->timestamps();
        });
    }

    public function down(): void
    {   
        Schema::dropIfExists('products');
    }
};