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
        Schema::table('products', function (Blueprint $table) {
            // 1. Añadimos la columna category_id
            // 'constrained' crea la relación automática con la tabla 'categories'
            // 'onDelete(cascade)' borra los productos si borras la categoría
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Para revertir, primero quitamos la relación y luego la columna
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
    }
};