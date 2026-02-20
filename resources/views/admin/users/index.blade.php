@extends('layouts.admin')

@section('content')
<div class="container mx-auto">
    
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-black text-gray-800 uppercase italic tracking-tighter">Gestión de Personal</h2>
            <p class="text-gray-500 text-sm font-bold">Administra quién tiene acceso a tu sistema Zampa.</p>
        </div>
        
        {{-- AQUÍ ESTÁ LA CORRECCIÓN: Nueva ruta y sin abrir pestañas nuevas --}}
        <a href="{{ route('admin.users.create') }}" class="bg-[#0D9488] text-white px-5 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-teal-100 hover:bg-[#0b7a70] transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
            Nuevo Usuario
        </a>
    </div>

    <div class="bg-white rounded-[2rem] shadow-xl overflow-hidden border border-gray-50">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-400 text-[10px] font-black uppercase tracking-widest border-b border-gray-100">
                        <th class="p-5">Usuario</th>
                        <th class="p-5">Rol Actual</th>
                        <th class="p-5">Correo Electrónico</th>
                        <th class="p-5 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($users as $user)
                    <tr class="hover:bg-gray-50 transition group">
                        <td class="p-5 flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl overflow-hidden border-2 border-[#0D9488] p-0.5">
                                <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=0D9488&color=fff' }}" 
                                     class="w-full h-full rounded-lg object-cover">
                            </div>
                            <span class="font-bold text-gray-700">{{ $user->name }}</span>
                        </td>
                        
                        <td class="p-5">
                            @if($user->role == 'admin')
                                <span class="bg-red-50 text-red-600 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider border border-red-100">Admin</span>
                            @elseif($user->role == 'cocinero')
                                <span class="bg-orange-50 text-orange-600 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider border border-orange-100">Cocinero</span>
                            @elseif($user->role == 'cajero')
                                <span class="bg-blue-50 text-blue-600 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider border border-blue-100">Cajero</span>
                            @elseif($user->role == 'mesero')
                                <span class="bg-purple-50 text-purple-600 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider border border-purple-100">Mesero</span>
                            @else
                                <span class="bg-gray-50 text-gray-500 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider border border-gray-200">Cliente</span>
                            @endif
                        </td>

                        <td class="p-5 text-sm font-bold text-gray-500">{{ $user->email }}</td>

                        <td class="p-5 text-center">
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-400 hover:bg-teal-50 hover:text-[#0D9488] hover:border-teal-200 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition shadow-sm">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                Editar
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection