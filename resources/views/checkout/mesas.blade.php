@extends('layouts.web')

@section('content')
<div class="container mx-auto px-4 py-12 max-w-6xl">
    
    <div class="flex flex-col lg:flex-row gap-10">
        
        {{-- COLUMNA IZQUIERDA: Formulario de Mesas --}}
        <div class="lg:w-2/3">
            {{-- Botón Volver y Título --}}
            <div class="flex items-center gap-4 mb-8">
                <a href="{{ route('checkout.index') }}" class="w-10 h-10 bg-white border border-gray-200 rounded-full flex items-center justify-center text-gray-400 hover:text-[#0D9488] hover:border-[#0D9488] hover:bg-teal-50 transition-all shadow-sm">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                </a>
                <div>
                    <h1 class="text-3xl font-black uppercase italic tracking-tighter text-gray-800">Reserva tu Mesa 🪑</h1>
                    <p class="text-[10px] font-bold text-[#0D9488] uppercase tracking-[0.2em] mt-1">Hora Oficial Zampa: {{ now('America/Lima')->format('h:i A') }}</p>
                </div>
            </div>

            {{-- 🚨 ALERTA DE ERROR DE HORA 🚨 --}}
            @error('hora_invalida')
                <div class="bg-red-50 text-red-500 p-4 rounded-2xl text-xs font-black uppercase tracking-widest mb-6 border border-red-100 flex items-center gap-3 shadow-sm">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    {{ $message }}
                </div>
            @enderror

            {{-- FORMULARIO --}}
            <form action="{{ route('checkout.pago') }}" method="POST" class="bg-white p-8 rounded-[2rem] shadow-xl border border-gray-50">
                @csrf
                
                {{-- Selector de Mesas Dinámico --}}
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
                    @forelse($tables as $table)
                        <label class="cursor-pointer relative group">
                            <input type="radio" name="table_id" value="{{ $table->id }}" class="peer sr-only" {{ $table->status == 'ocupado' ? 'disabled' : 'required' }}>
                            <div class="p-6 rounded-2xl border-2 transition-all text-center flex flex-col items-center justify-center h-full
                                {{ $table->status == 'ocupado' ? 'bg-gray-50 border-gray-100 opacity-60 cursor-not-allowed' : 'bg-white border-gray-100 peer-checked:border-[#0D9488] peer-checked:bg-teal-50 hover:border-teal-200' }}">
                                
                                <span class="text-3xl mb-2 block {{ $table->status == 'ocupado' ? 'grayscale' : 'group-hover:scale-110 transition-transform' }}">🪑</span>
                                <h3 class="font-black text-gray-800 uppercase text-sm">{{ $table->name }}</h3>
                                <p class="text-[9px] font-bold text-[#0D9488] uppercase tracking-widest mt-1">Cap. {{ $table->capacity }} pers.</p>
                                
                                @if($table->status == 'ocupado')
                                    <span class="absolute top-2 right-2 bg-red-100 text-red-600 text-[8px] font-black px-2 py-1 rounded-full uppercase tracking-wider">Ocupada</span>
                                @endif
                                
                                <div class="absolute -top-2 -right-2 bg-[#0D9488] text-white rounded-full p-1 opacity-0 peer-checked:opacity-100 transition-opacity shadow-md">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                </div>
                            </div>
                        </label>
                    @empty
                        <div class="col-span-full py-10 text-center bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                            <p class="text-gray-400 font-bold text-xs uppercase tracking-widest">No hay mesas configuradas aún.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Fecha y Hora --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 bg-gray-50 p-6 rounded-2xl">
                    <div>
                        <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">¿Qué día vendrás?</label>
                        <input type="date" name="reservation_date" value="{{ old('reservation_date', date('Y-m-d')) }}" required min="{{ date('Y-m-d') }}" class="w-full bg-white border-none rounded-xl p-4 font-bold text-gray-700 focus:ring-2 focus:ring-[#0D9488] outline-none shadow-sm">
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Hora de Reserva</label>
                        <input type="time" name="reservation_time" value="{{ old('reservation_time') }}" required class="w-full bg-white border-none rounded-xl p-4 font-bold text-gray-700 focus:ring-2 focus:ring-[#0D9488] outline-none shadow-sm">
                    </div>
                </div>

                <button type="submit" class="w-full bg-[#0D9488] text-white py-5 rounded-2xl font-black uppercase tracking-widest shadow-xl shadow-teal-100 hover:bg-[#0b7a70] transition-all active:scale-[0.98] flex justify-center items-center gap-2">
                    Siguiente Paso ➡️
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