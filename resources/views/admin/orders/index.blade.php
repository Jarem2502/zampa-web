@extends('layouts.admin') {{-- Corregido para usar tu panel verde de Zampa --}}

@section('content')
<div class="container mx-auto px-4 py-8 max-w-6xl">
    {{-- Cabecera del Panel --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
        <div>
            <h1 class="text-3xl font-black uppercase italic tracking-tighter text-gray-800">Gestión de Pedidos 🍔</h1>
            <p class="text-[10px] font-bold text-[#0D9488] uppercase tracking-[0.2em] mt-1">Panel de control y despacho</p>
        </div>
        <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-gray-100">
            <span class="text-[10px] font-black uppercase text-gray-400 block">Total Pedidos hoy</span>
            <span class="text-xl font-black text-gray-800">{{ $orders->total() }}</span>
        </div>
    </div>

    {{-- Alerta de Éxito --}}
    @if(session('success'))
        <div class="bg-[#0D9488] text-white p-4 rounded-2xl mb-6 font-bold text-xs uppercase tracking-widest shadow-lg animate-bounce">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabla de Pedidos --}}
    <div class="bg-white rounded-[2.5rem] shadow-xl border border-gray-50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-gray-400">Orden / Cliente</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-gray-400">Detalles de Entrega</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-gray-400">Pago / Total</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-gray-400">Estado Actual</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-gray-400 text-center">Acciones de Cocina</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($orders as $order)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        {{-- Orden y Cliente --}}
                        <td class="px-8 py-6">
                            <span class="text-xs font-black text-gray-400 block mb-1">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</span>
                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($order->user->name) }}&background=0D9488&color=fff" class="w-8 h-8 rounded-full border border-gray-100">
                                <span class="font-bold text-gray-800 text-sm">{{ $order->user->name }}</span>
                            </div>
                        </td>

                        {{-- Detalles de Entrega --}}
                        <td class="px-8 py-6">
                            @if($order->tipo_pedido == 'mesa')
                                <span class="bg-blue-50 text-blue-600 text-[9px] font-black uppercase px-3 py-1 rounded-full border border-blue-100">Mesa {{ $order->table_id }}</span>
                                <p class="text-[10px] text-gray-400 mt-2 font-bold">{{ $order->hora_reserva }}</p>
                            @else
                                <span class="bg-purple-50 text-purple-600 text-[9px] font-black uppercase px-3 py-1 rounded-full border border-purple-100">Recojo en Tienda</span>
                            @endif
                        </td>

                        {{-- Pago y Comprobante --}}
                        <td class="px-8 py-6">
                            <div class="flex flex-col gap-2">
                                <span class="text-sm font-black text-gray-900 leading-none">S/ {{ number_format($order->total, 2) }}</span>
                                <a href="{{ asset('storage/' . $order->comprobante_path) }}" target="_blank" class="text-[9px] font-black text-[#0D9488] uppercase hover:underline flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Ver Comprobante
                                </a>
                            </div>
                        </td>

                        {{-- Estado con Colores --}}
                        <td class="px-8 py-6">
                            <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest
                                {{ $order->estado == 'validando' ? 'bg-yellow-100 text-yellow-600 border border-yellow-200' : '' }}
                                {{ $order->estado == 'preparando' ? 'bg-[#0D9488]/10 text-[#0D9488] border border-[#0D9488]/20' : '' }}
                                {{ $order->estado == 'listo' ? 'bg-teal-100 text-teal-700 border border-teal-200' : '' }}
                                {{ $order->estado == 'entregado' ? 'bg-gray-100 text-gray-500 border border-gray-200' : '' }}
                            ">
                                {{ $order->estado }}
                            </span>
                        </td>

                        {{-- Acciones (Selector de Estado) --}}
                        <td class="px-8 py-6">
                            <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="flex items-center justify-center gap-2">
                                @csrf
                                <select name="estado" class="text-[10px] font-bold uppercase border-gray-100 rounded-xl focus:ring-[#0D9488] focus:border-[#0D9488] bg-gray-50 px-3 py-2 cursor-pointer transition-all hover:bg-white">
                                    <option value="validando" {{ $order->estado == 'validando' ? 'selected' : '' }}>Validando</option>
                                    <option value="preparando" {{ $order->estado == 'preparando' ? 'selected' : '' }}>Preparando</option>
                                    <option value="listo" {{ $order->estado == 'listo' ? 'selected' : '' }}>Listo</option>
                                    <option value="entregado" {{ $order->estado == 'entregado' ? 'selected' : '' }}>Entregado</option>
                                </select>
                                
                                {{-- Input de minutos: Se muestra solo si es "preparando" --}}
                                <div id="time-input-{{ $order->id }}" class="{{ $order->estado == 'preparando' ? 'block' : 'hidden' }}">
                                    <input type="number" name="tiempo_estimado" value="{{ $order->tiempo_estimado }}" placeholder="Min" class="w-16 text-[10px] font-bold border-gray-100 rounded-xl bg-gray-50 px-2 py-2 focus:ring-[#0D9488]">
                                </div>

                                <button type="submit" class="bg-[#0D9488] text-white p-2.5 rounded-xl hover:bg-[#0b7a70] transition-all shadow-md hover:shadow-lg active:scale-90">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-8">
        {{ $orders->links() }}
    </div>
</div>

<script>
    // Lógica para mostrar/ocultar el campo de minutos en tiempo real
    document.querySelectorAll('select[name="estado"]').forEach(select => {
        select.addEventListener('change', function() {
            // Buscamos el ID de la orden desde el action del formulario
            const form = this.closest('form');
            const orderId = form.action.split('/').filter(Boolean).pop();
            const timeInput = document.getElementById('time-input-' + orderId);
            
            if (this.value === 'preparando') {
                timeInput.classList.remove('hidden');
                timeInput.classList.add('block');
            } else {
                timeInput.classList.remove('block');
                timeInput.classList.add('hidden');
            }
        });
    });
</script>
@endsection