<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order; // Importamos el modelo de Pedidos
use Illuminate\Support\Facades\Auth; // Importamos Auth para manejar el ID del usuario

class PageController extends Controller
{
    public function home() {
        return view('home');
    }

    public function menu() {
        // Cargamos las categorías con sus productos (Eager Loading)
        $categories = Category::with('products')->get();
        
        // Enviamos los productos sueltos por si los necesitas
        $products = Product::all(); 

        return view('menu', compact('categories', 'products'));
    }

    public function nosotros() {
        return view('nosotros');
    }

    public function contacto() {
        return view('contacto');
    }

    /**
     * Muestra el historial de pedidos del cliente logueado
     */
    public function misPedidos()
    {
        // Obtenemos los pedidos del usuario actual ordenados por fecha de creación
        $pedidos = Order::where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();

        // Retornamos la vista que creamos anteriormente
        return view('mis-pedidos', compact('pedidos'));
    }
}