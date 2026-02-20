<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar masivamente.
     * 'name' para el texto visible y 'slug' para las URLs amigables.
     */
    protected $fillable = [
        'name', 
        'slug'
    ];

    /**
     * Relación: Una categoría tiene muchos productos.
     * Esto te permitirá hacer: $categoria->products
     */
    public function products()
    {
        // CORRECCIÓN VITAL: Le decimos explícitamente a Laravel qué columnas conectar.
        // 1. Conecta con Product.
        // 2. Busca en la columna 'category' de la tabla products.
        // 3. Compáralo con la columna 'name' de esta tabla (categories).
        return $this->hasMany(Product::class, 'category', 'name')->orderBy('name', 'asc');
    }

    /**
     * Opcional: Esto ayuda a Laravel a usar el 'slug' en lugar del 'id' 
     * en las rutas si decides buscarlos por nombre.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
}