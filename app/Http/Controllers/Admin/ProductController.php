<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index() {
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create() {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0', 
            'category_id' => 'required', 
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // 1. Buscamos la categoría en la base de datos usando el ID que manda el formulario
        $categoriaSeleccionada = Category::findOrFail($request->category_id);

        $path = $request->file('image')->store('products', 'public');

        Product::create([
            'name'        => $request->name,
            'price'       => $request->price,
            // 2. Guardamos el NOMBRE real de la categoría (Ej: "Tés Frutados"), NO el número
            'category'    => $categoriaSeleccionada->name, 
            'image'       => $path,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.products.index')->with('success', '¡Producto de Zampa creado con éxito!');
    }

    public function edit($id) {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id) {
        $product = Product::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0', 
            'category_id' => 'required',
        ]);

        // 1. Buscamos nuevamente la categoría para tener su nombre real
        $categoriaSeleccionada = Category::findOrFail($request->category_id);

        $data = [
            'name'        => $request->name,
            'price'       => $request->price,
            // 2. Actualizamos con el nombre real de la categoría
            'category'    => $categoriaSeleccionada->name, 
            'description' => $request->description,
        ];

        if ($request->hasFile('image')) {
            if($product->image) Storage::disk('public')->delete($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', '¡Producto actualizado correctamente!');
    }

    public function destroy($id) {
        $product = Product::findOrFail($id);
        if($product->image) Storage::disk('public')->delete($product->image);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Producto eliminado de la carta.');
    }
}