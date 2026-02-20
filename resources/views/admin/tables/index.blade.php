@extends('layouts.admin')

@section('content')
<div class="container mx-auto">
    
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-3xl font-black text-gray-800 uppercase italic tracking-tighter">Mesas</h2>
            <p class="text-[#0D9488] font-bold text-[10px] uppercase tracking-[0.2em] mt-1">Controla la disponibilidad del salón Zampa</p>
        </div>
        
        <a href="{{ route('admin.tables.create') }}" class="bg-[#0D9488] text-white px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-teal-100 hover:bg-[#0b7a70] transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
            Nueva Mesa
        </a>
    </div>

    <div class="bg-white rounded-[2rem] shadow-xl border border-gray-50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-400 text-[10px] font-black uppercase tracking-[0.15em] border-b border-gray-100">
                        <th class="p-5">Mesa</th>
                        <th class="p-5 text-center">Capacidad</th>
                        <th class="p-5 text-center">Estado (Clic para cambiar)</th>
                        <th class="p-5 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($tables as $table)
                    <tr class="hover:bg-gray-50/30 transition group">
                        <td class="p-5">
                            <span class="font-black text-gray-700 text-sm uppercase">{{ $table->name }}</span>
                        </td>
                        <td class="p-5 text-center font-bold text-gray-500 text-xs">
                            👤 {{ $table->capacity }} Personas
                        </td>
                        <td class="p-5 text-center">
                            {{-- EL BOTÓN MÁGICO --}}
                            <form action="{{ route('admin.tables.toggle', $table->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-wider transition-all shadow-sm active:scale-95 
                                    {{ $table->status == 'disponible' ? 'bg-teal-50 text-[#0D9488] border border-teal-100 hover:bg-[#0D9488] hover:text-white' : 'bg-red-50 text-red-500 border border-red-100 hover:bg-red-500 hover:text-white' }}">
                                    {{ $table->status }}
                                </button>
                            </form>
                        </td>
                        <td class="p-5 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.tables.edit', $table->id) }}" class="w-8 h-8 rounded-lg bg-teal-50 border border-teal-100 text-[#0D9488] flex items-center justify-center hover:bg-[#0D9488] hover:text-white transition-all shadow-sm">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                </a>
                                <form action="{{ route('admin.tables.destroy', $table->id) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar esta mesa?')">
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
                                <p class="font-black uppercase tracking-widest text-xs">No hay mesas registradas en el local</p>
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