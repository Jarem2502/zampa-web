@extends('layouts.admin')

@section('content')
<div class="p-10">
    <div class="max-w-4xl mx-auto bg-white rounded-[3rem] shadow-2xl border border-gray-100 overflow-hidden">
        
        {{-- Cabecera Verde --}}
        <div class="bg-[#0D9488] p-8 text-white flex justify-between items-center">
            <h2 class="text-2xl font-black uppercase italic tracking-tighter">Nuevo Producto Zampa</h2>
            <a href="{{ route('admin.products.index') }}" class="text-xs font-bold uppercase border-b border-white/50 hover:text-teal-200 transition-colors">Volver</a>
        </div>

        {{-- Formulario --}}
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Nombre</label>
                    <input type="text" name="name" required class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold text-gray-700 focus:ring-2 focus:ring-[#0D9488] outline-none transition-all">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Precio (S/)</label>
                    <input type="number" step="0.01" min="0" name="price" required class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold text-gray-700 focus:ring-2 focus:ring-[#0D9488] outline-none transition-all">
                </div>
            </div>

            <div>
                <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Categoría</label>
                {{-- AQUÍ ESTÁ LA MAGIA: Aseguramos que envíe el $cat->id al controlador --}}
                <select name="category_id" required class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold text-gray-600 appearance-none focus:ring-2 focus:ring-[#0D9488] outline-none transition-all cursor-pointer">
                    <option value="" disabled selected>Selecciona una categoría...</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Descripción</label>
                <textarea name="description" rows="3" class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold text-gray-700 focus:ring-2 focus:ring-[#0D9488] outline-none transition-all resize-none"></textarea>
            </div>

            <div>
                <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Imagen</label>
                <div class="border-2 border-dashed border-teal-100 rounded-[2rem] p-8 text-center bg-teal-50/20">
                    <input type="file" name="image" required class="w-full text-xs font-bold text-[#0D9488] file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-[#0D9488] file:text-white hover:file:bg-[#0b7a70] transition-all cursor-pointer">
                </div>
            </div>

            <button type="submit" class="w-full bg-[#0D9488] text-white py-5 rounded-2xl font-black uppercase tracking-widest shadow-xl shadow-teal-100 hover:bg-[#0b7a70] transition-all active:scale-[0.98]">
                Guardar en Zampa
            </button>
        </form>
    </div>
</div>
@endsection