@extends('layouts.web')

@section('content')
<div class="bg-gray-50">

    {{-- 1. HERO SECTION (PORTADA) --}}
    <div class="relative h-[40vh] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0">
            {{-- Foto de amigos comiendo o el local --}}
            <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1920&q=80" class="w-full h-full object-cover brightness-50">
        </div>
        <div class="relative z-10 text-center px-4">
            <h1 class="text-4xl md:text-6xl font-black text-white uppercase italic tracking-tighter mb-4">
                ¡Hablemos!
            </h1>
            <p class="text-white/90 text-sm md:text-lg font-bold tracking-widest uppercase">
                ¿Tienes dudas, sugerencias o mucho hambre?
            </p>
        </div>
    </div>

    <div class="container mx-auto px-4 py-16 md:py-24 max-w-6xl">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20">
            
            {{-- 2. INFORMACIÓN DE CONTACTO (IZQUIERDA) --}}
            <div class="space-y-10">
                <div>
                    <h2 class="text-3xl font-black text-gray-800 uppercase italic mb-6">Visítanos</h2>
                    <p class="text-gray-600 mb-8 leading-relaxed">
                        Estamos en el corazón de Huancayo, listos para servirte las mejores hamburguesas y cafés de la ciudad. El ambiente lo pones tú, el sabor lo ponemos nosotros.
                    </p>
                </div>

                <div class="space-y-8">
                    {{-- Dirección --}}
                    <div class="flex items-start gap-4 group">
                        <div class="w-12 h-12 bg-teal-50 rounded-2xl flex items-center justify-center text-[#0D9488] group-hover:bg-[#0D9488] group-hover:text-white transition-colors duration-300 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </div>
                        <div>
                            <h3 class="font-black text-gray-900 uppercase text-sm tracking-widest mb-1">Ubicación</h3>
                            <p class="text-gray-600 text-sm">Av. Giráldez (Referencia), Huancayo</p>
                        </div>
                    </div>

                    {{-- Horario --}}
                    <div class="flex items-start gap-4 group">
                        <div class="w-12 h-12 bg-teal-50 rounded-2xl flex items-center justify-center text-[#0D9488] group-hover:bg-[#0D9488] group-hover:text-white transition-colors duration-300 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <h3 class="font-black text-gray-900 uppercase text-sm tracking-widest mb-1">Horario de Atención</h3>
                            <p class="text-gray-600 text-sm">Lunes a Sábado: 5:00 PM - 11:00 PM</p>
                            <p class="text-gray-600 text-sm">Domingos: 4:00 PM - 10:00 PM</p>
                        </div>
                    </div>

                    {{-- WhatsApp / Teléfono --}}
                    <div class="flex items-start gap-4 group">
                        <div class="w-12 h-12 bg-teal-50 rounded-2xl flex items-center justify-center text-[#0D9488] group-hover:bg-[#0D9488] group-hover:text-white transition-colors duration-300 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                        </div>
                        <div>
                            <h3 class="font-black text-gray-900 uppercase text-sm tracking-widest mb-1">Delivery & Reservas</h3>
                            <p class="text-gray-600 text-sm mb-2">Escríbenos al WhatsApp para pedidos rápidos.</p>
                            <a href="https://wa.me/51927551347" target="_blank" class="inline-flex items-center gap-2 text-[#0D9488] font-black hover:underline">
                                <span>Chat en WhatsApp 927 551 347</span>
                                <span>→</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Redes Sociales --}}
                <div class="pt-6 border-t border-gray-100">
                    <h3 class="font-black text-gray-400 uppercase text-xs tracking-widest mb-4">Síguenos en redes</h3>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-[#0D9488] hover:text-white transition-all">
                            {{-- Facebook Icon --}}
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-[#0D9488] hover:text-white transition-all">
                            {{-- Instagram Icon --}}
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- 3. FORMULARIO DE CONTACTO (DERECHA) --}}
            <div class="bg-white p-8 md:p-10 rounded-[2.5rem] shadow-xl border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-teal-50 rounded-bl-full -mr-10 -mt-10 z-0"></div>
                
                <h2 class="text-2xl font-black text-gray-800 uppercase italic mb-6 relative z-10">Escríbenos</h2>
                
                <form action="#" class="space-y-6 relative z-10">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Nombre</label>
                            <input type="text" placeholder="Tu nombre" class="w-full bg-gray-50 border-2 border-gray-100 rounded-xl p-3 outline-none focus:border-[#0D9488] transition-colors font-bold text-gray-700">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Teléfono</label>
                            <input type="text" placeholder="999 999 999" class="w-full bg-gray-50 border-2 border-gray-100 rounded-xl p-3 outline-none focus:border-[#0D9488] transition-colors font-bold text-gray-700">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Correo Electrónico</label>
                        <input type="email" placeholder="hola@ejemplo.com" class="w-full bg-gray-50 border-2 border-gray-100 rounded-xl p-3 outline-none focus:border-[#0D9488] transition-colors font-bold text-gray-700">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Mensaje</label>
                        <textarea rows="4" placeholder="¿En qué podemos ayudarte?" class="w-full bg-gray-50 border-2 border-gray-100 rounded-xl p-3 outline-none focus:border-[#0D9488] transition-colors font-bold text-gray-700"></textarea>
                    </div>

                    <button type="button" class="w-full bg-[#0D9488] text-white py-4 rounded-xl font-black uppercase tracking-widest hover:bg-[#0b7a70] transition-all transform hover:-translate-y-1 shadow-lg">
                        Enviar Mensaje 🚀
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- 4. MAPA FULL WIDTH --}}
    <div class="w-full h-[400px] bg-gray-200">
        {{-- Iframe de Google Maps centrado en Huancayo (Genérico) --}}
        {{-- IMPORTANTE: Cambia el 'src' por el link exacto de tu local cuando lo tengas --}}
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3901.666992983226!2d-75.21312382414324!3d-12.066468742267595!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x910e9646b0451e01%3A0x633e4592476b7b32!2sHuancayo!5e0!3m2!1ses-419!2spe!4v1708451234567!5m2!1ses-419!2spe" 
            width="100%" 
            height="100%" 
            style="border:0; filter: grayscale(0.2);" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>
@endsection