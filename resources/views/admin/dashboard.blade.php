@extends('layouts.admin') {{-- OJO: Aquí usamos el nuevo layout 'admin' --}}

@section('content')

    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-3xl font-black text-gray-800">Resumen General</h2>
            <p class="text-gray-500 mt-1">Lo que está pasando hoy en Zampa.</p>
        </div>
        <button class="bg-gray-900 text-white px-5 py-2 rounded-lg font-bold text-sm hover:bg-gray-800 shadow-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            Descargar Reporte
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center text-yellow-600">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Ingresos Totales</p>
                <p class="text-2xl font-black text-gray-800">S/ 5,428.50</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-14 h-14 bg-orange-100 rounded-full flex items-center justify-center text-orange-600">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
            </div>
            <div>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Órdenes Hoy</p>
                <p class="text-2xl font-black text-gray-800">168</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-14 h-14 bg-teal-100 rounded-full flex items-center justify-center text-teal-600">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
            </div>
            <div>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Prod. Totales</p>
                <p class="text-2xl font-black text-gray-800">23</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center text-purple-600">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
            </div>
            <div>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Usuarios</p>
                <p class="text-2xl font-black text-gray-800">{{ $users->count() }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 lg:col-span-2">
            <h3 class="font-bold text-lg text-gray-800 mb-4">Reporte de Ingresos</h3>
            <div class="h-64 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 border border-dashed border-gray-300">
                Aquí irá tu Gráfico de Ventas
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-bold text-lg text-gray-800 mb-4">Usuarios Recientes</h3>
            <div class="space-y-4">
                @foreach($users->take(5) as $user)
                <div class="flex items-center gap-3">
                    <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=random&color=fff' }}" 
                         class="w-10 h-10 rounded-full border border-gray-200">
                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-800 leading-tight">{{ $user->name }}</p>
                        <p class="text-xs text-gray-500">{{ $user->email }}</p>
                    </div>
                    <span class="text-[10px] font-black px-2 py-1 rounded bg-gray-100 text-gray-600 uppercase">{{ $user->role }}</span>
                </div>
                @endforeach
            </div>
            <button class="w-full mt-4 text-teal-600 font-bold text-sm hover:underline">Ver todos los usuarios</button>
        </div>

    </div>

@endsection