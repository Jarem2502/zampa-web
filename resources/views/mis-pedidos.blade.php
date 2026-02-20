@extends('layouts.web')

@section('content')
<div class="container mx-auto px-4 py-12 max-w-4xl">
    {{-- Cabecera de la sección --}}
    <div class="flex items-center gap-4 mb-8 border-b border-gray-100 pb-6">
        <a href="{{ route('menu') }}" class="w-10 h-10 bg-white border border-gray-200 rounded-full flex items-center justify-center text-gray-400 hover:text-[#0D9488] hover:border-[#0D9488] hover:bg-teal-50 transition-all shadow-sm">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </a>
        <div>
            <h1 class="text-3xl font-black uppercase italic tracking-tighter text-gray-800">Mis Pedidos 🍔</h1>
            <p class="text-[10px] font-bold text-[#0D9488] uppercase tracking-[0.2em] mt-1">Sigue tu comida en tiempo real</p>
        </div>
    </div>

    <div class="space-y-6">
        @forelse($pedidos as $pedido)
            {{-- Lógica para detectar si el pedido se hizo hace menos de 5 minutos --}}
            @php 
                $esReciente = $pedido->created_at->diffInMinutes(now()) < 5;
            @endphp

            <div class="relative bg-white p-6 md:p-8 rounded-[2rem] shadow-xl border-2 {{ $esReciente ? 'border-[#0D9488]' : 'border-gray-50' }} flex flex-col md:flex-row gap-6 items-center transition-all duration-500 hover:shadow-2xl">
                
                {{-- 🟢 Etiqueta flotante para pedidos nuevos (El detalle verdecito que pediste) --}}
                @if($esReciente)
                    <div class="absolute -top-3 left-8 bg-[#0D9488] text-white text-[8px] font-black uppercase tracking-[0.2em] px-4 py-1.5 rounded-full shadow-lg animate-pulse z-10">
                        ¡Tu pedido está aquí! ✨
                    </div>
                @endif
                
                {{-- 1. Información del Pedido --}}
                <div class="flex-1 w-full">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="text-xs font-black uppercase tracking-widest text-gray-400">Orden #{{ str_pad($pedido->id, 4, '0', STR_PAD_LEFT) }}</span>
                        {{-- Hora sincronizada con America/Lima --}}
                        <span class="text-[10px] font-bold text-gray-400">• {{ $pedido->created_at->format('h:i A') }}</span>
                    </div>
                    
                    <h3 class="text-lg font-black uppercase text-gray-800">
                        @if($pedido->tipo_pedido == 'mesa')
                            Comer en Mesa {{ \App\Models\Table::find($pedido->table_id)->name ?? $pedido->table_id }}
                        @else
                            Recojo en Tienda 🛍️
                        @endif
                    </h3>
                    
                    <p class="text-sm font-black text-[#0D9488] mt-1 italic">Total Pagado: S/ {{ number_format($pedido->total, 2) }}</p>
                </div>

                {{-- 2. Estados dinámicos --}}
                <div class="w-full md:w-auto flex flex-col items-end">
                    @if($pedido->estado == 'validando')
                        {{-- Estado: Validando (Amarillo) --}}
                        <div class="bg-yellow-50 border border-yellow-200 text-yellow-600 px-6 py-4 rounded-2xl flex items-center gap-4 shadow-sm w-full md:w-64">
                            <svg class="w-6 h-6 animate-spin flex-shrink-0" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <div>
                                <p class="text-xs font-black uppercase tracking-widest leading-none">Validando Pago</p>
                                <p class="text-[9px] font-bold uppercase mt-1 opacity-70 italic">Revisando Yape/Plin...</p>
                            </div>
                        </div>
                    @elseif($pedido->estado == 'preparando')
                        {{-- Estado: Preparando (Verde institucional Zampa) --}}
                        <div class="bg-[#0D9488]/10 border border-[#0D9488]/20 text-[#0D9488] px-6 py-4 rounded-2xl flex items-center gap-4 shadow-sm w-full md:w-64">
                            <span class="text-3xl animate-pulse flex-shrink-0">👨‍🍳</span>
                            <div>
                                <p class="text-xs font-black uppercase tracking-widest leading-none">En Preparación</p>
                                <p class="text-[9px] font-bold uppercase mt-1">Listo en: {{ $pedido->tiempo_estimado ?? '--' }} min</p>
                            </div>
                        </div>
                    @elseif($pedido->estado == 'listo')
                        {{-- Estado: Listo (Teal) --}}
                        <div class="bg-teal-50 border border-teal-200 text-[#0D9488] px-6 py-4 rounded-2xl flex items-center gap-4 shadow-sm w-full md:w-64">
                            <span class="text-3xl animate-bounce flex-shrink-0">🛍️</span>
                            <div>
                                <p class="text-xs font-black uppercase tracking-widest leading-none">¡Pedido Listo!</p>
                                <p class="text-[9px] font-bold uppercase mt-1 opacity-70">Puedes recogerlo ahora</p>
                            </div>
                        </div>
                    @else
                        {{-- Estado: Entregado (Gris) --}}
                        <div class="bg-gray-50 border border-gray-200 text-gray-500 px-6 py-4 rounded-2xl flex items-center gap-4 w-full md:w-64 opacity-60">
                            <span class="text-2xl grayscale flex-shrink-0">✅</span>
                            <div>
                                <p class="text-xs font-black uppercase tracking-widest leading-none">Entregado</p>
                                <p class="text-[9px] font-bold uppercase mt-1 opacity-70 italic">¡Vuelve pronto!</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            {{-- Caso: No hay pedidos --}}
            <div class="text-center py-20 bg-white rounded-[3rem] shadow-xl border border-gray-50">
                <span class="text-6xl grayscale opacity-50 block mb-4">🍔</span>
                <h3 class="text-xl font-black uppercase italic tracking-tighter text-gray-800">Aún no tienes pedidos</h3>
                <p class="text-sm font-bold text-gray-400 mt-2 mb-6">¡Anímate a probar algo de nuestra carta!</p>
                <a href="{{ route('menu') }}" class="inline-block bg-[#0D9488] text-white px-8 py-4 rounded-2xl font-black uppercase tracking-widest shadow-lg hover:bg-[#0b7a70] transition-all">Ir al Menú</a>
            </div>
        @endforelse
    </div>
</div>
@endsection