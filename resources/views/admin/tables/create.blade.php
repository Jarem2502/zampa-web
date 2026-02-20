@extends('layouts.admin')

@section('content')
<div class="p-10">
    <div class="max-w-3xl mx-auto bg-white rounded-[3rem] shadow-2xl border border-gray-100 overflow-hidden">
        
        <div class="bg-[#0D9488] p-8 text-white flex justify-between items-center">
            <h2 class="text-2xl font-black uppercase italic tracking-tighter">Nueva Mesa</h2>
            <a href="{{ route('admin.tables.index') }}" class="text-xs font-bold uppercase border-b border-white/50 hover:text-teal-200 transition-colors">Volver</a>
        </div>

        <form action="{{ route('admin.tables.store') }}" method="POST" class="p-10 space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Nombre de la Mesa</label>
                    <input type="text" name="name" placeholder="Ej. Mesa 1, Terraza A..." required class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold text-gray-700 focus:ring-2 focus:ring-[#0D9488] outline-none transition-all">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Capacidad (Personas)</label>
                    <input type="number" name="capacity" min="1" value="4" required class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold text-gray-700 focus:ring-2 focus:ring-[#0D9488] outline-none transition-all">
                </div>
            </div>

            <p class="text-[10px] text-gray-400 font-bold italic text-center">* Todas las mesas nuevas se registrarán automáticamente con estado "Disponible".</p>

            <button type="submit" class="w-full bg-[#0D9488] text-white py-5 rounded-2xl font-black uppercase tracking-widest shadow-xl shadow-teal-100 hover:bg-[#0b7a70] transition-all active:scale-[0.98]">
                Guardar Mesa
            </button>
        </form>
    </div>
</div>
@endsection