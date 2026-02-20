@extends('layouts.admin')

@section('content')
<div class="container mx-auto">
    
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-3xl font-black text-gray-800 uppercase italic tracking-tighter">Categorías</h2>
            <p class="text-[#0D9488] font-bold text-[10px] uppercase tracking-[0.2em] mt-1">Administra las secciones de tu carta</p>
        </div>
        
        <a href="{{ route('admin.categories.create') }}" class="bg-[#0D9488] text-white px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-teal-100 hover:bg-[#0b7a70] transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
            Nueva Categoría
        </a>
    </div>

    <div class="bg-white rounded-[2rem] shadow-xl border border-gray-50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-400 text-[10px] font-black uppercase tracking-[0.15em] border-b border-gray-100">
                        <th class="p-5 w-20">ID</th>
                        <th class="p-5">Nombre de la Categoría</th>
                        <th class="p-5">URL Amigable (Slug)</th>
                        <th class="p-5 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($categories as $category)
                    <tr class="hover:bg-gray-50/30 transition group">
                        <td class="p-5 text-xs font-bold text-gray-300">#{{ $category->id }}</td>
                        <td class="p-5">
                            <span class="font-black text-gray-700 text-sm uppercase">{{ $category->name }}</span>
                        </td>
                        <td class="p-5">
                            <span class="px-3 py-1.5 bg-gray-100 text-gray-500 rounded-lg text-[10px] font-bold tracking-wider border border-gray-200">
                                /{{ $category->slug }}
                            </span>
                        </td>
                        <td class="p-5 text-center">
                            <div class="flex justify-center gap-2">
                                {{-- BOTÓN EDITAR --}}
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="w-8 h-8 rounded-lg bg-teal-50 border border-teal-100 text-[#0D9488] flex items-center justify-center hover:bg-[#0D9488] hover:text-white transition-all shadow-sm">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                </a>
                                
                                {{-- BOTÓN ELIMINAR --}}
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar esta categoría? Si tiene productos, el sistema no te dejará borrarla por seguridad.')">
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
                        <td colspan="4" class="p-16 text-center">
                            <div class="flex flex-col items-center text-gray-300">
                                <svg class="w-16 h-16 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                                <p class="font-black uppercase tracking-widest text-xs">No hay categorías registradas</p>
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