<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Zampa Café & Burger</title>
    <script src="https://cdn.tailwindcss.com"></script> 
    <style>
        .font-zampa { font-family: 'Inter', sans-serif; }
        .cart-scroll::-webkit-scrollbar { width: 4px; }
        .cart-scroll::-webkit-scrollbar-thumb { background: #0D9488; border-radius: 10px; }
        body.modal-open { overflow: hidden; }
    </style>
</head>
<body class="bg-gray-100 font-zampa min-h-screen flex flex-col overflow-x-hidden">

    <header class="bg-white shadow-md fixed top-0 w-full z-[100]">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            
            {{-- LOGO --}}
            <div class="w-16 md:w-20 shrink-0 hover:scale-105 transition-transform duration-300">
                <a href="{{ route('home') }}"><img src="{{ asset('img/logo.png') }}" alt="Zampa Logo" class="w-full"></a>
            </div>

            {{-- MENÚ DE NAVEGACIÓN INTELIGENTE --}}
            <nav class="hidden md:flex items-center space-x-8 text-[11px] font-black uppercase tracking-[0.15em] text-gray-400">
                
                @auth
                    @if(Auth::user()->role == 'cocinero')
                        {{-- MODO TRABAJO PARA COCINERO --}}
                        <div class="flex items-center gap-2 text-[#0D9488] bg-teal-50 px-4 py-2 rounded-xl border border-teal-100 italic">
                            <span class="animate-pulse">👨‍🍳</span> SISTEMA DE DESPACHO INTERNO - ZAMPA
                        </div>
                    @else
                        {{-- MODO CLIENTE --}}
                        <a href="{{ route('home') }}" class="relative py-2 transition-colors duration-300 {{ request()->routeIs('home') ? 'text-[#0D9488]' : 'hover:text-[#0D9488]' }} group">
                            Inicio
                            <span class="absolute bottom-0 left-0 w-full h-0.5 bg-[#0D9488] transform {{ request()->routeIs('home') ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }} transition-transform duration-300 origin-left"></span>
                        </a>

                        <a href="{{ route('menu') }}" class="relative py-2 transition-colors duration-300 {{ request()->routeIs('menu') ? 'text-[#0D9488]' : 'hover:text-[#0D9488]' }} group">
                            Menú
                            <span class="absolute bottom-0 left-0 w-full h-0.5 bg-[#0D9488] transform {{ request()->routeIs('menu') ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }} transition-transform duration-300 origin-left"></span>
                        </a>

                        <a href="{{ route('nosotros') }}" class="relative py-2 transition-colors duration-300 {{ request()->routeIs('nosotros') ? 'text-[#0D9488]' : 'hover:text-[#0D9488]' }} group">
                            Nosotros
                            <span class="absolute bottom-0 left-0 w-full h-0.5 bg-[#0D9488] transform {{ request()->routeIs('nosotros') ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }} transition-transform duration-300 origin-left"></span>
                        </a>

                        <a href="{{ route('contacto') }}" class="relative py-2 transition-colors duration-300 {{ request()->routeIs('contacto') ? 'text-[#0D9488]' : 'hover:text-[#0D9488]' }} group">
                            Contacto
                            <span class="absolute bottom-0 left-0 w-full h-0.5 bg-[#0D9488] transform {{ request()->routeIs('contacto') ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }} transition-transform duration-300 origin-left"></span>
                        </a>

                        <a href="{{ route('mis-pedidos') }}" class="relative py-2 transition-colors duration-300 {{ request()->routeIs('mis-pedidos') ? 'text-[#0D9488]' : 'hover:text-[#0D9488]' }} group">
                            Mis Pedidos
                            <span class="absolute bottom-0 left-0 w-full h-0.5 bg-[#0D9488] transform {{ request()->routeIs('mis-pedidos') ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }} transition-transform duration-300 origin-left"></span>
                        </a>
                    @endif

                    @if(Auth::user()->role == 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="bg-[#0D9488] text-white px-5 py-2 rounded-full hover:bg-[#0b7a70] transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5 ml-4">Admin</a>
                    @endif
                @else
                    {{-- VISITANTE SIN LOGIN --}}
                    <a href="{{ route('home') }}" class="relative py-2 transition-colors duration-300 hover:text-[#0D9488]">Inicio</a>
                    <a href="{{ route('menu') }}" class="relative py-2 transition-colors duration-300 hover:text-[#0D9488]">Menú</a>
                    <a href="{{ route('nosotros') }}" class="relative py-2 transition-colors duration-300 hover:text-[#0D9488]">Nosotros</a>
                    <a href="{{ route('contacto') }}" class="relative py-2 transition-colors duration-300 hover:text-[#0D9488]">Contacto</a>
                @endauth
            </nav>

            <div class="flex items-center gap-4">
                {{-- BOTÓN CARRITO: Oculto para Cocinero --}}
                @if(!Auth::check() || Auth::user()->role != 'cocinero')
                <button onclick="toggleCart()" class="relative p-2 text-gray-600 hover:text-[#0D9488] transition group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:scale-110 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                    <span id="cart-count" class="absolute -top-1 -right-1 bg-red-500 text-white text-[9px] font-bold h-4 w-4 flex items-center justify-center rounded-full shadow-sm {{ count((array) session('cart')) > 0 ? 'scale-100' : 'scale-0' }} transition-transform duration-300">
                        {{ count((array) session('cart')) }}
                    </span>
                </button>
                @endif

                @auth
                    <div class="hidden md:flex items-center gap-3 border-l border-gray-200 pl-4 ml-1">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 group">
                            <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=0D9488&color=fff' }}" class="w-8 h-8 rounded-full border-2 border-transparent group-hover:border-[#0D9488] transition-all">
                            <span class="text-[10px] font-black uppercase text-gray-700 group-hover:text-[#0D9488] transition-colors max-w-[80px] truncate">{{ explode(' ', Auth::user()->name)[0] }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button type="submit" class="text-gray-400 hover:text-red-500 hover:bg-red-50 p-2 rounded-full transition"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg></button>
                        </form>
                    </div>
                @else
                    <div class="hidden md:flex items-center gap-3">
                        <a href="{{ route('login') }}" class="text-gray-500 text-[10px] font-black uppercase hover:text-[#0D9488] transition px-2">Entrar</a>
                        <a href="{{ route('register') }}" class="bg-[#0D9488] text-white px-5 py-2 rounded-full text-[10px] font-black uppercase shadow-md hover:bg-[#0b7a70] transition hover:shadow-lg transform hover:-translate-y-0.5">Registro</a>
                    </div>
                @endauth

                {{-- Botón Móvil --}}
                <button onclick="toggleMobileMenu()" class="md:hidden p-2 text-gray-600 hover:text-[#0D9488] transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" /></svg>
                </button>
            </div>
        </div>
    </header>

    {{-- MENÚ MÓVIL (Diferenciado para Cocinero) --}}
    <div id="mobileMenu" class="fixed inset-0 bg-black/60 z-[150] hidden opacity-0 transition-opacity duration-300 backdrop-blur-sm" onclick="if(event.target === this) toggleMobileMenu()">
        <div class="absolute right-0 top-0 w-80 h-full bg-white p-8 shadow-2xl transform translate-x-full transition-transform duration-300 flex flex-col" id="mobileMenuDrawer">
            <div class="flex justify-between items-center mb-10 border-b border-gray-100 pb-6">
                <span class="font-black uppercase italic text-2xl text-[#0D9488]">Menú</span>
                <button onclick="toggleMobileMenu()" class="text-gray-400 hover:text-red-500 transition p-2 rounded-full hover:bg-gray-100"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></button>
            </div>
            
            <nav class="flex flex-col gap-6 font-black uppercase text-xs tracking-widest text-gray-500">
                @auth
                    @if(Auth::user()->role == 'cocinero')
                        <a href="{{ route('cocina.index') }}" class="text-[#0D9488] font-black italic">👨‍🍳 DASHBOARD COCINA</a>
                    @else
                        <a href="{{ route('home') }}" class="flex items-center gap-4 hover:text-[#0D9488] transition">Inicio</a>
                        <a href="{{ route('menu') }}" class="flex items-center gap-4 hover:text-[#0D9488] transition">Menú</a>
                        <a href="{{ route('nosotros') }}" class="flex items-center gap-4 hover:text-[#0D9488] transition">Nosotros</a>
                        <a href="{{ route('contacto') }}" class="flex items-center gap-4 hover:text-[#0D9488] transition">Contacto</a>
                        <a href="{{ route('mis-pedidos') }}" class="flex items-center gap-4 hover:text-[#0D9488] transition">Mis Pedidos</a>
                    @endif
                @else
                    <a href="{{ route('home') }}">Inicio</a>
                    <a href="{{ route('menu') }}">Menú</a>
                @endauth
                
                <hr class="border-gray-100 my-2">
                
                @auth
                    <div class="flex items-center gap-3 mb-4 mt-4">
                        <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=0D9488&color=fff' }}" class="w-10 h-10 rounded-full border border-gray-200">
                        <div>
                            <p class="text-gray-800 text-[10px] leading-tight font-black">{{ Auth::user()->name }}</p>
                            <p class="text-[9px] text-[#0D9488] uppercase">{{ Auth::user()->role }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button type="submit" class="w-full text-center border border-red-200 text-red-500 py-3 rounded-xl hover:bg-red-50 transition uppercase text-[10px] font-black">Cerrar Sesión</button>
                    </form>
                @endauth
            </nav>
        </div>
    </div>

    {{-- CARRITO: Solo se carga si no es Cocinero --}}
    @if(!Auth::check() || Auth::user()->role != 'cocinero')
    <div id="cartDrawer" class="fixed inset-y-0 right-0 w-full md:w-96 bg-white shadow-2xl z-[160] transform translate-x-full transition-transform duration-300 ease-in-out border-l border-gray-100 flex flex-col">
        <div class="p-6 border-b flex justify-between items-center bg-gray-50">
            <h2 class="text-xl font-black text-gray-800 uppercase italic tracking-tighter">Tu Pedido</h2>
            <button onclick="toggleCart()" class="text-gray-400 hover:text-red-500 transition p-2 hover:bg-white rounded-full"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></button>
        </div>

        <div class="flex-1 overflow-y-auto p-6 cart-scroll">
            @if(session('cart') && count(session('cart')) > 0)
                @foreach(session('cart') as $id => $details)
                    <div class="flex gap-4 mb-6 border-b border-gray-50 pb-6 items-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-2xl flex-shrink-0 overflow-hidden">
                            @if(isset($details['image']) && $details['image'] != '')
                                <img src="{{ asset('storage/' . $details['image']) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-2xl">🍔</div>
                            @endif
                        </div>
                        
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800 text-xs uppercase leading-tight">{{ $details['name'] ?? 'Producto' }}</h3>
                            <p class="text-[#0D9488] font-black text-sm mt-1">S/ {{ number_format($details['price'] ?? 0, 2) }}</p>
                            
                            <div class="flex items-center gap-3 mt-2">
                                <form action="{{ route('cart.update') }}" method="POST" onsubmit="sessionStorage.setItem('cartOpen', 'true')">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <input type="hidden" name="quantity" value="{{ $details['quantity'] - 1 }}">
                                    <button type="submit" class="w-6 h-6 border border-gray-200 rounded-full flex items-center justify-center text-[10px] font-bold hover:bg-gray-100 hover:border-gray-300 transition {{ $details['quantity'] <= 1 ? 'opacity-30 pointer-events-none' : '' }}">-</button>
                                </form>
                                <span class="text-xs font-black w-4 text-center">{{ $details['quantity'] }}</span>
                                <form action="{{ route('cart.update') }}" method="POST" onsubmit="sessionStorage.setItem('cartOpen', 'true')">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <input type="hidden" name="quantity" value="{{ $details['quantity'] + 1 }}">
                                    <button type="submit" class="w-6 h-6 border border-gray-200 rounded-full flex items-center justify-center text-[10px] font-bold hover:bg-gray-100 hover:border-gray-300 transition">+</button>
                                </form>
                            </div>
                        </div>
                        
                        <form action="{{ route('cart.remove') }}" method="POST" onsubmit="if(confirm('¿Borrar este producto?')) { sessionStorage.setItem('cartOpen', 'true'); return true; } return false;">
                            @csrf @method('DELETE')
                            <input type="hidden" name="id" value="{{ $id }}">
                            <button type="submit" class="text-gray-300 hover:text-red-500 transition p-2 rounded-lg hover:bg-red-50"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                        </form>
                    </div>
                @endforeach
            @else
                <div class="h-full flex flex-col items-center justify-center text-center opacity-50">
                    <span class="text-6xl mb-4 grayscale">🛒</span>
                    <p class="font-bold italic text-sm uppercase">Tu pedido está vacío</p>
                    <a href="{{ route('menu') }}" onclick="toggleCart()" class="mt-4 text-[#0D9488] text-xs font-black uppercase hover:underline">Ir al menú</a>
                </div>
            @endif
        </div>

        @if(session('cart') && count(session('cart')) > 0)
            <div class="p-6 border-t bg-gray-50">
                @php $total = 0; foreach((array) session('cart') as $details) $total += ($details['price'] ?? 0) * $details['quantity']; @endphp
                <div class="flex justify-between mb-4 items-end">
                    <span class="text-gray-400 font-black uppercase text-[10px] tracking-widest">Total a Pagar</span>
                    <span class="text-2xl font-black text-gray-900 leading-none">S/ {{ number_format($total, 2) }}</span>
                </div>
                @auth
                    <a href="{{ route('checkout.index') }}" class="block text-center w-full bg-[#0D9488] text-white py-4 rounded-2xl font-black uppercase shadow-lg hover:bg-[#0b7a70] transition-all transform hover:scale-[1.02] active:scale-95">Continuar Compra ➡️</a>
                @else
                    <a href="{{ route('login') }}" class="block text-center w-full bg-gray-800 text-white py-4 rounded-2xl font-black uppercase shadow-lg hover:bg-gray-700 transition-all active:scale-95">Iniciar Sesión para Pedir 🔐</a>
                @endauth
            </div>
        @endif
    </div>
    
    <div id="cartOverlay" onclick="toggleCart()" class="fixed inset-0 bg-black/60 z-[140] hidden opacity-0 transition-opacity duration-300 backdrop-blur-sm"></div>
    @endif

    {{-- ALERTA FLOTANTE DE ÉXITO --}}
    @if(session('success'))
        <div id="toast-success" class="fixed top-24 left-1/2 transform -translate-x-1/2 z-[200] bg-[#0D9488] text-white px-8 py-4 rounded-full shadow-2xl flex items-center gap-3 animate-bounce">
            <span class="text-2xl">🎉</span>
            <p class="font-black text-xs tracking-widest uppercase">{{ session('success') }}</p>
            <button onclick="document.getElementById('toast-success').remove()" class="ml-4 text-white hover:text-teal-200 transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
    @endif

    {{-- CONTENIDO PRINCIPAL --}}
    <main class="flex-grow pt-[72px]">
        @yield('content')
    </main>

    {{-- SCRIPTS --}}
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            const drawer = document.getElementById('mobileMenuDrawer');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                void menu.offsetWidth; 
                menu.classList.add('opacity-100');
                drawer.classList.remove('translate-x-full');
                document.body.classList.add('modal-open');
            } else {
                menu.classList.remove('opacity-100');
                drawer.classList.add('translate-x-full');
                setTimeout(() => {
                    menu.classList.add('hidden');
                    document.body.classList.remove('modal-open');
                }, 300);
            }
        }

        function toggleCart() {
            const cart = document.getElementById('cartDrawer');
            const overlay = document.getElementById('cartOverlay');
            if (!cart) return; // Si es cocinero, no existe el cartDrawer

            if (cart.classList.contains('translate-x-full')) {
                cart.classList.remove('translate-x-full');
                overlay.classList.remove('hidden');
                void overlay.offsetWidth;
                overlay.classList.add('opacity-100');
                document.body.classList.add('modal-open');
            } else {
                cart.classList.add('translate-x-full');
                overlay.classList.remove('opacity-100');
                setTimeout(() => {
                    overlay.classList.add('hidden');
                }, 300);
                document.body.classList.remove('modal-open');
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            if (sessionStorage.getItem('cartOpen') === 'true') {
                const cart = document.getElementById('cartDrawer');
                const overlay = document.getElementById('cartOverlay');
                if (cart) {
                    cart.classList.remove('translate-x-full', 'duration-300');
                    overlay.classList.remove('hidden');
                    overlay.classList.add('opacity-100');
                    setTimeout(() => cart.classList.add('duration-300'), 10);
                }
                sessionStorage.removeItem('cartOpen');
            }

            const toast = document.getElementById('toast-success');
            if (toast) {
                setTimeout(() => {
                    toast.style.transition = 'all 0.5s ease-in-out';
                    toast.style.opacity = '0';
                    toast.style.transform = 'translate(-50%, -20px)';
                    setTimeout(() => toast.remove(), 500);
                }, 3000);
            }
        });
    </script>
</body>
</html>