@extends('layouts.web')

@section('content')
<div class="bg-gray-50 min-h-screen pb-20 mt-4 md:mt-6">
    
    {{-- BARRA DE CATEGORÍAS DINÁMICA --}}
    <div class="bg-white border-b border-gray-100 shadow-sm overflow-hidden sticky top-0 z-40">
        <div class="container mx-auto px-4">
            <nav class="flex items-center gap-3 py-4 overflow-x-auto md:flex-wrap md:justify-center scrollbar-hide">
                <button onclick="filtrar('todos', event)" 
                        class="filter-btn active flex-shrink-0 px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border border-transparent bg-[#0D9488] text-white transition-all shadow-sm">
                    Todos
                </button>

                {{-- Generamos los botones desde la base de datos --}}
                @foreach($categories as $category)
                    <button onclick="filtrar('{{ $category->slug }}', event)" 
                            class="filter-btn flex-shrink-0 px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border border-gray-200 text-gray-500 hover:text-[#0D9488] bg-white transition-all">
                        {{ $category->name }}
                    </button>
                @endforeach
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-10">
        <div class="flex items-center gap-3 mb-10 pl-2">
            <div class="h-8 w-1.5 bg-[#0D9488] rounded-full"></div>
            <h1 class="text-2xl md:text-3xl font-black text-gray-800 uppercase italic tracking-tight">Nuestra Carta</h1>
        </div>

        {{-- GRILLA DINÁMICA DE PRODUCTOS --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-6" id="menu-grid">
            @foreach($categories as $category)
                @foreach($category->products as $product)
                    <div class="producto-card group bg-white rounded-[2rem] p-3 shadow-sm hover:shadow-xl transition-all border border-gray-100 flex flex-col" 
                         data-categoria="{{ $category->slug }}">
                        
                        <div class="relative overflow-hidden rounded-[1.5rem] aspect-square mb-3 bg-gray-50">
                            {{-- Mostramos la imagen real del producto --}}
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                            
                            <div class="absolute bottom-2 right-2 bg-black/80 text-white px-2 py-0.5 rounded-lg text-[10px] font-black">
                                S/ {{ number_format($product->price, 2) }}
                            </div>
                        </div>

                        <h3 class="text-xs font-black text-gray-800 uppercase leading-tight mb-1 px-1">{{ $product->name }}</h3>
                        <p class="text-[9px] text-gray-400 font-bold mb-3 line-clamp-2 px-1 leading-relaxed">{{ $product->description }}</p>
                        
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-auto">
                            @csrf
                            <button class="w-full bg-gray-50 text-gray-800 py-2.5 rounded-xl font-black uppercase text-[9px] tracking-widest hover:bg-[#0D9488] hover:text-white transition-all border border-gray-100 group-hover:border-[#0D9488]">
                                Agregar +
                            </button>
                        </form>
                    </div>
                @endforeach
            @endforeach
        </div>

        {{-- MENSAJE SI NO HAY PRODUCTOS --}}
        @if($categories->every(fn($c) => $c->products->isEmpty()))
            <div class="text-center py-20">
                <p class="text-gray-400 font-bold italic">Aún no hay productos disponibles en la carta.</p>
            </div>
        @endif
    </div>
</div>

<script>
    function filtrar(categoria, event) {
        // Reset botones
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('bg-[#0D9488]', 'text-white', 'border-transparent');
            btn.classList.add('bg-white', 'text-gray-500', 'border-gray-200');
        });
        
        // Activar botón actual usando el evento
        const activeBtn = event.currentTarget; 
        activeBtn.classList.remove('bg-white', 'text-gray-500', 'border-gray-200');
        activeBtn.classList.add('bg-[#0D9488]', 'text-white', 'border-transparent');

        // Filtrar productos
        const productos = document.querySelectorAll('.producto-card');
        productos.forEach(prod => {
            if (categoria === 'todos' || prod.dataset.categoria === categoria) {
                prod.classList.remove('hidden');
                // Efecto de aparición
                prod.animate([
                    { opacity: 0, transform: 'scale(0.95)' }, 
                    { opacity: 1, transform: 'scale(1)' }
                ], { duration: 200, easing: 'ease-out' });
            } else {
                prod.classList.add('hidden');
            }
        });
    }
</script>

<style>
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection