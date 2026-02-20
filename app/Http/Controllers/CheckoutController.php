<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Table; 
use App\Models\Order; // <-- Importamos tu nuevo modelo de Pedidos
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth; // <-- Para saber qué usuario está comprando

class CheckoutController extends Controller
{
    public function index() {
        if (!session('cart') || count(session('cart')) == 0) return redirect()->route('menu');
        return view('checkout.index');
    }

    public function validarTipo(Request $request) {
        $tipo = $request->input('tipo_pedido');
        session(['tipo_pedido' => $tipo]);
        if ($tipo == 'mesa') return redirect()->route('checkout.mesas');
        return redirect()->route('checkout.pago');
    }

    public function mesas() {
        $tables = Table::orderBy('name', 'asc')->get();
        return view('checkout.mesas', compact('tables'));
    }

    public function pago(Request $request)
    {
        $tipo_pedido = session('tipo_pedido');

        if ($tipo_pedido == 'mesa' && $request->isMethod('post')) {
            
            $request->validate([
                'table_id' => 'required',
                'reservation_date' => 'required|date',
                'reservation_time' => 'required'
            ]);

            $fecha = $request->input('reservation_date'); 
            $hora_construida = $request->input('reservation_time'); 
            
            try {
                $fecha_hora_reserva = Carbon::parse("$fecha $hora_construida", 'America/Lima');
            } catch (\Exception $e) {
                return back()->withErrors(['hora_invalida' => 'Formato de hora incorrecto.'])->withInput();
            }

            $ahora = Carbon::now('America/Lima');

            if ($fecha_hora_reserva->lt($ahora->copy()->subMinutes(5))) {
                return back()
                    ->withErrors(['hora_invalida' => 'La hora seleccionada ya pasó. Por favor elige una hora futura.'])
                    ->withInput();
            }

            session([
                'mesa_id'  => $request->input('table_id'), 
                'fecha'    => $fecha,
                'hora_formateada' => date('h:i A', strtotime($hora_construida))
            ]);
        }

        return view('checkout.pago', [
            'tipo_pedido'     => $tipo_pedido,
            'mesa_id'         => session('mesa_id'),
            'fecha'           => session('fecha'),
            'hora_formateada' => session('hora_formateada')
        ]);
    }

    // 🔥 AQUÍ ESTÁ LA MAGIA DE GUARDAR EL PEDIDO 🔥
    public function process(Request $request) {
        // 1. Validamos la foto
        $request->validate([
            'metodo_pago' => 'required',
            'comprobante' => 'required|image|max:5120',
        ]);
        
        // 2. Guardamos la foto en la carpeta public/storage/comprobantes
        $ruta_foto = $request->file('comprobante')->store('comprobantes', 'public');

        // 3. Calculamos cuánto pagó en total
        $cart = session('cart');
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // 4. Creamos el registro en tu nueva tabla "orders"
        $pedido = new Order();
        $pedido->user_id = Auth::id(); // El ID del cliente logueado
        $pedido->tipo_pedido = session('tipo_pedido');
        $pedido->table_id = session('mesa_id'); // Queda nulo si eligió "recojo"
        $pedido->fecha_reserva = session('fecha');
        $pedido->hora_reserva = session('hora_formateada');
        $pedido->total = $total;
        $pedido->metodo_pago = $request->metodo_pago;
        $pedido->comprobante_path = $ruta_foto;
        $pedido->estado = 'validando'; // Empieza en validando
        $pedido->productos = json_encode($cart); // Guardamos toda la lista de hamburguesas
        $pedido->save(); // ¡Guardado en la caja fuerte!
        
        // 5. Limpiamos el carrito
        session()->forget(['cart', 'tipo_pedido', 'mesa_id', 'hora_formateada', 'fecha']);
        
        // 6. Lo mandamos al menú con el mensaje de éxito
        return redirect()->route('menu')->with('success', '¡Gracias por tu compra! Tu pedido está siendo validado. ¿Deseas agregar algo más?');
    }
}