<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Zampa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Inter', sans-serif; } 
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #0D9488; border-radius: 10px; }
    </style>
</head>
<body class="bg-[#FDFDFB] flex h-screen overflow-hidden">

    <aside class="w-64 bg-[#0D9488] text-white flex flex-col shadow-2xl z-20 hidden md:flex">
        <div class="h-16 flex items-center justify-center border-b border-white/10 bg-[#0D9488]">
            <img src="{{ asset('img/logo.png') }}" alt="Logo Zampa" class="h-10 brightness-0 invert">
            <span class="ml-2 font-black text-xs tracking-tighter uppercase">Admin Panel</span>
        </div>

        <nav class="flex-1 py-6 space-y-1 overflow-y-auto">
            <p class="px-6 text-[10px] font-black text-white/50 uppercase tracking-[0.2em] mb-4">Principal</p>
            
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center gap-3 px-6 py-3 transition {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 border-l-4 border-white text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor font-bold"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                <span class="text-xs font-black uppercase tracking-widest">Dashboard</span>
            </a>

            <a href="{{ route('admin.users.index') }}" 
               class="flex items-center gap-3 px-6 py-3 transition {{ request()->routeIs('admin.users.*') ? 'bg-white/10 border-l-4 border-white text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                <span class="text-xs font-black uppercase tracking-widest">Personal</span>
            </a>

            <p class="px-6 text-[10px] font-black text-white/50 uppercase tracking-[0.2em] mt-8 mb-4">Gestión</p>

            {{-- 🟢 BOTÓN DE PEDIDOS CORREGIDO --}}
            <a href="{{ route('admin.orders.index') }}" 
               class="flex items-center gap-3 px-6 py-3 transition {{ request()->routeIs('admin.orders.*') ? 'bg-white/10 border-l-4 border-white text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                <span class="text-xs font-black uppercase tracking-widest">Pedidos</span>
            </a>

            <a href="{{ route('admin.products.index') }}" 
               class="flex items-center gap-3 px-6 py-3 transition {{ request()->routeIs('admin.products.*') ? 'bg-white/10 border-l-4 border-white text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                <span class="text-xs font-black uppercase tracking-widest">Productos</span>
            </a>

            <a href="{{ route('admin.categories.index') }}" 
               class="flex items-center gap-3 px-6 py-3 transition {{ request()->routeIs('admin.categories.*') ? 'bg-white/10 border-l-4 border-white text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                <span class="text-xs font-black uppercase tracking-widest">Categorías</span>
            </a>

            <a href="{{ route('admin.tables.index') }}" 
               class="flex items-center gap-3 px-6 py-3 transition {{ request()->routeIs('admin.tables.*') ? 'bg-white/10 border-l-4 border-white text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                <span class="text-xs font-black uppercase tracking-widest">Mesas</span>
            </a>

        </nav>

        <div class="p-4 border-t border-white/10 bg-black/10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="flex items-center gap-2 text-white/70 hover:text-white transition text-[10px] font-black uppercase tracking-[0.2em] w-full">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <header class="h-16 bg-white shadow-sm flex items-center justify-between px-8 z-10 border-b border-gray-100">
            <div class="flex items-center bg-gray-50 rounded-xl px-4 py-2 w-96 border border-gray-100 focus-within:border-[#0D9488] focus-within:bg-white transition-all">
                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <input type="text" placeholder="Buscar en Zampa Admin..." class="bg-transparent border-none outline-none ml-2 text-xs w-full text-gray-600">
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-[10px] font-black text-gray-400 hover:text-[#0D9488] uppercase tracking-widest border border-gray-200 px-4 py-2 rounded-lg transition">Ver Tienda</a>
                
                <div class="flex items-center gap-3 pl-4 border-l border-gray-100">
                    <div class="text-right">
                        <p class="text-xs font-black text-gray-800 leading-none">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] uppercase font-black text-[#0D9488] mt-1 tracking-tighter">{{ Auth::user()->role }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl border-2 border-[#0D9488] overflow-hidden p-0.5 shadow-sm">
                        <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=0D9488&color=fff' }}" 
                             class="w-full h-full rounded-lg object-cover">
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-[#FDFDFB] p-8">
            @yield('content')
        </main>
    </div>
</body>
</html>