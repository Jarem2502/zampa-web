@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.users.index') }}" class="bg-white p-3 rounded-2xl shadow-sm border border-gray-100 hover:bg-gray-50 transition">
            <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </a>
        <div>
            <h2 class="text-3xl font-black text-gray-800 uppercase italic tracking-tighter">Editar Usuario</h2>
            <p class="text-[#0D9488] font-bold text-[10px] uppercase tracking-[0.2em] mt-1">Modifica los permisos de <b>{{ $user->name }}</b></p>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-2xl border border-gray-50 overflow-hidden">
        <div class="p-8 md:p-12">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-8">
                    <div>
                        <label class="text-[11px] font-black uppercase text-gray-400 tracking-[0.2em] ml-2 block mb-2">Nombre Completo</label>
                        <input type="text" name="name" value="{{ $user->name }}" 
                               class="w-full px-4 py-4 rounded-2xl bg-gray-50 border-none focus:ring-4 focus:ring-teal-500/10 focus:bg-white outline-none transition font-bold text-gray-700">
                    </div>

                    <div>
                        <label class="text-[11px] font-black uppercase text-gray-400 tracking-[0.2em] ml-2 block mb-2">Correo Electrónico</label>
                        <input type="email" name="email" value="{{ $user->email }}" 
                               class="w-full px-4 py-4 rounded-2xl bg-gray-50 border-none focus:ring-4 focus:ring-teal-500/10 focus:bg-white outline-none transition font-bold text-gray-700">
                    </div>

                    <div>
                        <label class="text-[11px] font-black uppercase text-gray-400 tracking-[0.2em] ml-2 block mb-2">Asignar Rol</label>
                        <select name="role" class="w-full px-4 py-4 rounded-2xl bg-gray-50 border-none focus:ring-4 focus:ring-teal-500/10 focus:bg-white outline-none transition font-bold text-gray-700 appearance-none cursor-pointer">
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>🔥 Administrador</option>
                            <option value="cocinero" {{ $user->role == 'cocinero' ? 'selected' : '' }}>👨‍🍳 Cocinero</option>
                            <option value="cajero" {{ $user->role == 'cajero' ? 'selected' : '' }}>💰 Cajero</option>
                            <option value="mesero" {{ $user->role == 'mesero' ? 'selected' : '' }}>📝 Mesero</option>
                            <option value="cliente" {{ $user->role == 'cliente' ? 'selected' : '' }}>👤 Cliente</option>
                        </select>
                    </div>
                </div>

                <div class="mt-10">
                    <button type="submit" class="w-full bg-[#0D9488] text-white py-5 rounded-[2rem] font-black uppercase tracking-[0.3em] text-xs shadow-xl shadow-teal-200 hover:bg-[#0b7a70] hover:-translate-y-1 transition-all active:scale-95">
                        Actualizar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection