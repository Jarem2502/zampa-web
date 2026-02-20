@extends('layouts.web') {{-- Usamos el layout de la web para que mantenga el estilo Zampa --}}

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="mb-10 text-center">
        <h1 class="text-4xl font-black uppercase italic tracking-tighter text-gray-800">Panel de Cocina 👨‍🍳</h1>
        <p class="text-xs font-bold text-[#0D9488] uppercase tracking-[0.2em] mt-2">Pedidos por despachar</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($pedidos as $pedido)
            <div class="bg-white border-4 {{ $pedido->estado == 'preparando' ? 'border-[#0D9488]' : 'border-yellow-400 animate-pulse' }} rounded-[2.5rem] p-8 shadow-xl">
                <div class="flex justify-between items-start mb-4">
                    <span class="text-[10px] font-black uppercase text-gray-400">Orden #{{ $pedido->id }}</span>
                    <span class="bg-gray-100 px-3 py-1 rounded-full text-[10px] font-black uppercase">{{ $pedido->created_at->diffForHumans() }}</span>
                </div>

                <h3 class="text-xl font-black uppercase text-gray-800 mb-4">
                    {{ $pedido->tipo_pedido == 'mesa' ? 'Mesa ' . $pedido->table_id : 'Para Llevar' }}
                </h3>

                {{-- Lista de productos --}}
                <div class="space-y-3 mb-8 bg-gray-50 p-4 rounded-2xl">
                    @foreach($pedido->productos as $item)
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-bold text-gray-700">x{{ $item['quantity'] }} {{ $item['name'] }}</span>
                        </div>
                    @endforeach
                </div>

                @if($pedido->estado == 'preparando')
                    <form action="{{ route('admin.orders.update', $pedido->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="estado" value="listo">
                        <button type="submit" class="w-full bg-[#0D9488] text-white py-4 rounded-2xl font-black uppercase tracking-widest shadow-lg hover:scale-105 transition-all">
                            ¡PEDIDO LISTO! ✅
                        </button>
                    </form>
                @else
                    <p class="text-center text-yellow-600 font-black text-xs uppercase italic">Esperando validación de pago...</p>
                @endif
            </div>
        @empty
            <div class="col-span-full text-center py-20">
                <span class="text-6xl block mb-4">💤</span>
                <p class="font-black uppercase text-gray-400 tracking-widest">No hay pedidos pendientes en cocina</p>
            </div>
        @endforelse
    </div>
</div>
@endsection