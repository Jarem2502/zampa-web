@extends('layouts.web')

@section('content')
<div class="bg-white min-h-screen">
    <div class="max-w-5xl mx-auto pt-16 pb-8 px-6 border-b border-gray-100">
        <h1 class="text-5xl font-black text-gray-900 tracking-tighter italic uppercase">Ajustes de <span class="text-teal-500">Cuenta</span></h1>
        <p class="text-gray-400 mt-2 font-medium">Gestiona tu identidad en Zampa Café & Burger.</p>
    </div>

    <div class="max-w-5xl mx-auto py-12 px-6 flex flex-col md:flex-row gap-16">
        
        <div class="md:w-1/3">
            <div class="sticky top-32 space-y-8">
                <div>
                    <h3 class="text-xs font-bold text-teal-600 uppercase tracking-widest mb-4">Secciones</h3>
                    <nav class="flex flex-col gap-4">
                        <a href="#info" class="text-xl font-bold text-gray-800 hover:text-teal-500 transition">Información</a>
                        <a href="#pass" class="text-xl font-bold text-gray-400 hover:text-teal-500 transition">Seguridad</a>
                        <a href="#del" class="text-xl font-bold text-gray-400 hover:text-red-500 transition">Privacidad</a>
                    </nav>
                </div>
                <div class="p-6 bg-teal-50 rounded-3xl border border-teal-100">
                    <p class="text-teal-800 text-sm font-bold">¿Necesitas ayuda con tu cuenta? Contacta a soporte.</p>
                </div>
            </div>
        </div>

        <div class="md:w-2/3 space-y-24">
            <section id="info" class="scroll-mt-32">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </section>

            <section id="pass" class="scroll-mt-32">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </section>

            <section id="del" class="scroll-mt-32 border-t pt-12">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </section>
        </div>
    </div>
</div>
@endsection