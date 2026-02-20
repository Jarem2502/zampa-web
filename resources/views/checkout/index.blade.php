@extends('layouts.web')

@section('content')
<div class="container mx-auto px-4 py-12 max-w-6xl">
    
    <div class="flex flex-col lg:flex-row gap-10">
        
        {{-- COLUMNA IZQUIERDA: Selección de Tipo de Pedido --}}
        <div class="lg:w-2/3">
            
            {{-- Botón Volver y Título --}}
            <div class="flex items-center gap-4 mb-8">
                <a href="{{ route('menu') }}" class="w-10 h-10 bg-white border border-gray-200 rounded-full flex items-center justify-center text-gray-400 hover:text-[#0D9488] hover:border-[#0D9488] hover:bg-teal-50 transition-all shadow-sm">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                </a>
                <h1 class="text-3xl font-black uppercase italic tracking-tighter text-gray-800">¿Cómo deseas tu pedido?</h1>
            </div>

            <form action="{{ route('checkout.validar') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @csrf
                
                {{-- Opción 1: Mesa --}}
                <button type="submit" name="tipo_pedido" value="mesa" class="bg-white p-10 rounded-[2rem] shadow-xl border border-gray-50 hover:border-[#0D9488] hover:bg-teal-50 transition-all group flex flex-col items-center justify-center text-center">
                    <span class="text-6xl mb-4 group-hover:scale-110 transition-transform">🍽️</span>
                    <h3 class="text-xl font-black uppercase text-gray-800 tracking-wider">Comer en Mesa</h3>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">Reserva tu lugar ahora</p>
                </button>

                {{-- Opción 2: Recojo --}}
                <button type="submit" name="tipo_pedido" value="recojo" class="bg-white p-10 rounded-[2rem] shadow-xl border border-gray-50 hover:border-[#0D9488] hover:bg-teal-50 transition-all group flex flex-col items-center justify-center text-center">
                    <span class="text-6xl mb-4 group-hover:scale-110 transition-transform">🛍️</span>
                    <h3 class="text-xl font-black uppercase text-gray-800 tracking-wider">Recojo en Tienda</h3>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">Pide y pasa a recoger</p>
                </button>
            </form>
        </div>

        {{-- COLUMNA DERECHA: Resumen del Pedido (Cart) --}}
        <div class="lg:w-1/3">
            <div class="bg-gray-50 p-8 rounded-[2rem] border border-gray-100 sticky top-24">
                <h3 class="text-lg font-black uppercase italic tracking-tighter text-gray-800 mb-6 border-b border-gray-200 pb-4">Resumen de tu Pedido</h3>
                
                <div class="space-y-4 mb-6 max-h-[40vh] overflow-y-auto cart-scroll pr-2">
                    @if(session('cart'))
                        @foreach(session('cart') as $details)
                            <div class="flex items-center gap-4 bg-white p-3 rounded-xl shadow-sm border border-gray-50">
                                <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                    @if(isset($details['image']) && $details['image'] != '')
                                        <img src="{{ asset('storage/' . $details['image']) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-xl">🍔</div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-800 text-[10px] uppercase leading-tight">{{ $details['name'] }}</h4>
                                    <p class="text-gray-400 text-[10px] font-bold mt-0.5">Cant: {{ $details['quantity'] }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-black text-[#0D9488] text-sm">S/ {{ number_format($details['price'] * $details['quantity'], 2) }}</p>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-center text-gray-400 text-xs font-bold py-4">Tu pedido está vacío.</p>
                    @endif
                </div>

                @php $total = 0; if(session('cart')) foreach(session('cart') as $details) $total += $details['price'] * $details['quantity']; @endphp
                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400 font-black uppercase text-[10px] tracking-widest">Total a Pagar</span>
                        <span class="text-3xl font-black text-gray-900 leading-none">S/ {{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection