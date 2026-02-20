<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Ver todos los pedidos en el panel
    public function index()
    {
        $orders = Order::with('user')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    // Actualizar estado y poner minutos de cocina
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $order->update([
            'estado' => $request->estado,
            'tiempo_estimado' => $request->tiempo_estimado
        ]);

        return back()->with('success', '¡Pedido actualizado con éxito!');
    }
    public function cocina()
    {
    // Solo traemos pedidos que están 'preparando' o 'validando' (para que el cocinero sepa qué viene)
        $pedidos = Order::whereIn('estado', ['validando', 'preparando'])
                    ->orderBy('created_at', 'asc') // El más antiguo primero para no quemar el pedido
                    ->get();

        return view('cocina.index', compact('pedidos'));
    }
    public function marcarListo($id)
    {
        $order = Order::findOrFail($id);
        $order->update(['estado' => 'listo']);

        return back()->with('success', '¡Pedido #' . $id . ' marcado como LISTO! 🛍️');
    }
}