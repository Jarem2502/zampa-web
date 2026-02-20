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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Ej: "Hamburguesas"
            $table->string('slug')->unique(); // Ej: "hamburguesas" para URLs limpias
            
            // Agregamos una descripción opcional por si quieres mostrarla en el menú
            $table->text('description')->nullable(); 
            
            // Agregamos un campo para controlar el orden de aparición en la web
            $table->integer('order')->default(0); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};