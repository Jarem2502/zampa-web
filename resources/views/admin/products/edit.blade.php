@extends('layouts.admin')

@section('content')
<div class="p-10">
    <div class="max-w-4xl mx-auto bg-white rounded-[3rem] shadow-2xl border border-gray-100 overflow-hidden">
        
        <div class="bg-[#0D9488] p-8 text-white flex justify-between items-center">
            <h2 class="text-2xl font-black uppercase italic tracking-tighter">Editar: {{ $product->name }}</h2>
            <a href="{{ route('admin.products.index') }}" class="text-xs font-bold uppercase border-b border-white/50 hover:text-teal-200 transition-colors">Cancelar</a>
        </div>

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-8">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Nombre</label>
                    <input type="text" name="name" value="{{ $product->name }}" required class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold text-gray-700 focus:ring-2 focus:ring-[#0D9488] outline-none transition-all">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Precio (S/)</label>
                    <input type="number" step="0.01" min="0" name="price" value="{{ $product->price }}" required class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold text-gray-700 focus:ring-2 focus:ring-[#0D9488] outline-none transition-all">
                </div>
            </div>

            <div>
                <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Categoría</label>
                <select name="category_id" required class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold text-gray-600 appearance-none focus:ring-2 focus:ring-[#0D9488] outline-none transition-all cursor-pointer">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $product->category == $cat->name ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- NUEVO: Campo de Descripción e Ingredientes --}}
            <div>
                <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Descripción / Ingredientes</label>
                <textarea name="description" rows="3" class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold text-gray-700 focus:ring-2 focus:ring-[#0D9488] outline-none transition-all resize-none">{{ $product->description }}</textarea>
            </div>

            <div>
                <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Imagen (Opcional)</label>
                <div class="flex items-center gap-6 border-2 border-dashed border-teal-100 rounded-[2rem] p-6 bg-teal-50/20">
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-16 h-16 rounded-xl object-cover border border-gray-200">
                    <input type="file" name="image" class="w-full text-xs font-bold text-[#0D9488] file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-[#0D9488] file:text-white hover:file:bg-[#0b7a70] transition-all cursor-pointer">
                </div>
            </div>

            <button type="submit" class="w-full bg-[#0D9488] text-white py-5 rounded-2xl font-black uppercase tracking-widest shadow-xl shadow-teal-100 hover:bg-[#0b7a70] transition-all active:scale-[0.98]">
                Actualizar Producto
            </button>
        </form>
    </div>
</div>
@endsection