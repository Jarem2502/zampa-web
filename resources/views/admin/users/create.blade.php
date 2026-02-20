@extends('layouts.admin')

@section('content')
<div class="p-10">
    <div class="max-w-3xl mx-auto bg-white rounded-[3rem] shadow-2xl border border-gray-100 overflow-hidden">
        
        <div class="bg-[#0D9488] p-8 text-white flex justify-between items-center">
            <h2 class="text-2xl font-black uppercase italic tracking-tighter">Nuevo Personal</h2>
            <a href="{{ route('admin.users.index') }}" class="text-xs font-bold uppercase border-b border-white/50 hover:text-teal-200 transition-colors">Volver</a>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" class="p-10 space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Nombre Completo</label>
                    <input type="text" name="name" required class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold text-gray-700 focus:ring-2 focus:ring-[#0D9488] outline-none transition-all">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Correo Electrónico</label>
                    <input type="email" name="email" required class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold text-gray-700 focus:ring-2 focus:ring-[#0D9488] outline-none transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Contraseña Temporal</label>
                    <input type="password" name="password" required class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold text-gray-700 focus:ring-2 focus:ring-[#0D9488] outline-none transition-all">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Rol en el Sistema</label>
                    <select name="role" required class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold text-gray-600 appearance-none focus:ring-2 focus:ring-[#0D9488] outline-none transition-all cursor-pointer">
                        <option value="" disabled selected>Selecciona un rol...</option>
                        <option value="admin">Administrador</option>
                        <option value="cocinero">Cocinero</option>
                        <option value="cajero">Cajero</option>
                        <option value="mesero">Mesero</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="w-full bg-[#0D9488] text-white py-5 rounded-2xl font-black uppercase tracking-widest shadow-xl shadow-teal-100 hover:bg-[#0b7a70] transition-all active:scale-[0.98]">
                Registrar Usuario
            </button>
        </form>
    </div>
</div>
@endsection