<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product; // Importamos Product para actualizar la carta
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Para crear URLs amigables (slugs)

class CategoryController extends Controller
{
    public function index() {
        $categories = Category::orderBy('id', 'asc')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create() {
        return view('admin.categories.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name'
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) // Convierte "Tés Frutados" en "tes-frutados"
        ]);

        return redirect()->route('admin.categories.index')->with('success', '¡Categoría añadida a la carta!');
    }

    public function edit($id) {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id) {
        $category = Category::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,'.$category->id
        ]);

        $nombreAntiguo = $category->name;
        $nombreNuevo = $request->name;

        // 1. Actualizamos la categoría
        $category->update([
            'name' => $nombreNuevo,
            'slug' => Str::slug($nombreNuevo)
        ]);

        // 2. MAGIA: Si el nombre cambió, actualizamos todos los productos que tenían el nombre viejo
        if ($nombreAntiguo !== $nombreNuevo) {
            Product::where('category', $nombreAntiguo)->update([
                'category' => $nombreNuevo
            ]);
        }

        return redirect()->route('admin.categories.index')->with('success', '¡Categoría actualizada en todo el sistema!');
    }

    public function destroy($id) {
        $category = Category::findOrFail($id);
        
        // Evitamos borrar categorías que tengan productos asignados
        if (Product::where('category', $category->name)->exists()) {
            return redirect()->route('admin.categories.index')->with('error', 'No puedes borrar una categoría que tiene productos.');
        }

        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Categoría eliminada.');
    }
}