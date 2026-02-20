<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    // 1. AGREGAR PRODUCTO (A prueba de errores de sesión antigua)
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            // Si el producto ya existe en la sesión, sumamos 1 a la cantidad
            $cart[$id]['quantity']++;
            
            // ¡EL TRUCO MÁGICO! Forzamos a que actualice los datos por si se quedaron pegados en español o vacíos
            $cart[$id]['name'] = $product->name;
            $cart[$id]['price'] = $product->price;
            $cart[$id]['image'] = $product->image;
        } else {
            // Si es un producto totalmente nuevo en el carrito, lo creamos de cero
            $cart[$id] = [
                "name" => $product->name,    // Usamos 'name'
                "quantity" => 1,
                "price" => $product->price,  // Usamos 'price'
                "image" => $product->image   // Usamos 'image'
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', '¡Agregado al carrito de Zampa! 🍔');
    }

    // 2. ACTUALIZAR CANTIDAD
    public function update(Request $request)
    {
        if($request->id && $request->quantity) {
            $cart = session()->get('cart');
            
            if($request->quantity < 1) {
                $cart[$request->id]["quantity"] = 1;
            } else {
                $cart[$request->id]["quantity"] = $request->quantity;
            }

            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Carrito actualizado');
        }
        return redirect()->back();
    }

    // 3. ELIMINAR PRODUCTO
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]); 
                session()->put('cart', $cart); 
            }
            
            return redirect()->back()->with('success', 'Producto eliminado de tu pedido');
        }
        return redirect()->back();
    }
}