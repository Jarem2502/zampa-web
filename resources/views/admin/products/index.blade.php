@extends('layouts.admin')

@section('content')
<div class="container mx-auto">
    
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-3xl font-black text-gray-800 uppercase italic tracking-tighter">Productos</h2>
            <p class="text-[#0D9488] font-bold text-[10px] uppercase tracking-[0.2em] mt-1">Administra la carta de Zampa Café & Burger</p>
        </div>
        
        <a href="{{ route('admin.products.create') }}" class="bg-[#0D9488] text-white px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-teal-100 hover:bg-[#0b7a70] transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
            Nuevo Producto
        </a>
    </div>

    <div class="bg-white rounded-[2rem] shadow-xl border border-gray-50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-400 text-[10px] font-black uppercase tracking-[0.15em] border-b border-gray-100">
                        <th class="p-5">ID</th>
                        <th class="p-5">Producto</th>
                        <th class="p-5">Categoría</th>
                        <th class="p-5">Precio</th>
                        <th class="p-5 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50/30 transition group">
                        <td class="p-5 text-xs font-bold text-gray-300">#{{ $product->id }}</td>
                        <td class="p-5">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl border-2 border-[#0D9488] p-0.5 overflow-hidden shadow-sm">
                                    <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://ui-avatars.com/api/?name='.urlencode($product->name).'&background=0D9488&color=fff' }}" class="w-full h-full object-cover rounded-lg">
                                </div>
                                <span class="font-black text-gray-700 text-sm uppercase">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="p-5">
                            {{-- AQUÍ ESTÁ LA CORRECCIÓN: Llamamos directo al texto de la categoría --}}
                            <span class="px-3 py-1.5 bg-teal-50 text-[#0D9488] rounded-lg text-[10px] font-black uppercase tracking-wider border border-teal-100">
                                {{ $product->category }}
                            </span>
                        </td>
                        <td class="p-5 font-black text-gray-800 text-sm">
                            S/ {{ number_format($product->price, 2) }}
                        </td>
                        <td class="p-5 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="w-8 h-8 rounded-lg bg-teal-50 border border-teal-100 text-[#0D9488] flex items-center justify-center hover:bg-[#0D9488] hover:text-white transition-all shadow-sm">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar este producto de la carta?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="w-8 h-8 rounded-lg bg-red-50 border border-red-100 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-16 text-center">
                            <div class="flex flex-col items-center text-gray-300">
                                <svg class="w-16 h-16 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                <p class="font-black uppercase tracking-widest text-xs">Aún no hay platos en la carta</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection