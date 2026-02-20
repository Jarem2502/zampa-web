@extends('layouts.admin')

@section('content')
<div class="p-10">
    <div class="max-w-3xl mx-auto bg-white rounded-[3rem] shadow-2xl border border-gray-100 overflow-hidden">
        
        {{-- Cabecera Verde --}}
        <div class="bg-[#0D9488] p-8 text-white flex justify-between items-center">
            <h2 class="text-2xl font-black uppercase italic tracking-tighter">Nueva Categoría Zampa</h2>
            <a href="{{ route('admin.categories.index') }}" class="text-xs font-bold uppercase border-b border-white/50 hover:text-teal-200 transition-colors">Volver</a>
        </div>

        {{-- Formulario de Creación --}}
        <form action="{{ route('admin.categories.store') }}" method="POST" class="p-10 space-y-8">
            @csrf
            
            <div>
                <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Nombre de la Categoría</label>
                <input type="text" name="name" placeholder="Ej. Pizzas, Postres, Promociones..." required class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold text-gray-700 focus:ring-2 focus:ring-[#0D9488] outline-none transition-all">
                <p class="text-[10px] text-gray-400 mt-2 font-bold italic">* El sistema generará automáticamente la URL amigable (slug) basada en este nombre.</p>
            </div>

            <button type="submit" class="w-full bg-[#0D9488] text-white py-5 rounded-2xl font-black uppercase tracking-widest shadow-xl shadow-teal-100 hover:bg-[#0b7a70] transition-all active:scale-[0.98]">
                Guardar Categoría
            </button>
        </form>
    </div>
</div>
@endsection